<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalOrderController extends Controller
{
    /** Alur status yang diizinkan */
    private const TRANSITIONS = [
        'booked' => ['picked_up', 'cancelled'],
        'picked_up' => ['returned'],
    ];

    public function index(Request $request)
    {
        $orders = RentalOrder::with(['tourist', 'rentalItem.destination', 'rentalItem.culturalEvent'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->payment, fn ($q, $v) => $q->where('payment_status', $v))
            ->when($request->q, fn ($q, $v) => $q->where('rental_code', 'like', "%{$v}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.rental-orders.index', ['orders' => $orders, 'statuses' => RentalOrder::STATUSES, 'paymentStatuses' => RentalOrder::PAYMENT_STATUSES]);
    }

    public function confirmPayment(RentalOrder $order)
    {
        if ($order->status === 'cancelled' || $order->payment_status === 'paid') {
            return back()->with('error', 'Pembayaran tidak dapat dikonfirmasi.');
        }

        $order->update(['payment_status' => 'paid', 'paid_at' => now()]);

        return back()->with('success', 'Pembayaran '.$order->rental_code.' dikonfirmasi lunas.');
    }

    public function updateStatus(Request $request, RentalOrder $order)
    {
        $request->validate(['status' => ['required', 'in:picked_up,returned,cancelled']]);
        $new = $request->status;

        if (! in_array($new, self::TRANSITIONS[$order->status] ?? [], true)) {
            return back()->with('error', 'Perubahan status tidak diizinkan.');
        }

        // Barang non-tunai baru boleh diserahkan setelah pembayaran lunas
        if ($new === 'picked_up' && $order->payment_method !== 'cash' && $order->payment_status !== 'paid') {
            return back()->with('error', 'Pembayaran '.$order->rental_code.' belum dikonfirmasi lunas.');
        }

        DB::transaction(function () use ($order, $new) {
            // Bayar di tempat: dianggap lunas saat barang diserahkan
            if ($new === 'picked_up' && $order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
            }

            // Stok kembali saat barang dikembalikan atau pesanan dibatalkan
            if (in_array($new, ['returned', 'cancelled'], true)) {
                $order->rentalItem()->increment('stock', $order->qty);
            }
            $order->update(['status' => $new]);
        });

        return back()->with('success', 'Status pesanan '.$order->rental_code.' diperbarui.');
    }
}
