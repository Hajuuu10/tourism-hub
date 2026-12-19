<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\RentalItem;
use App\Models\RentalOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Sewa milik wisatawan yang sedang login */
class RentalOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->tourist->rentalOrders()
            ->with(['rentalItem.destination', 'rentalItem.culturalEvent'])
            ->latest()->paginate(10);

        return view('wisatawan.rentals.index', compact('orders'));
    }

    /** Pesan sewa: stok berkurang otomatis */
    public function store(Request $request, RentalItem $rental)
    {
        abort_unless($rental->is_active, 404);

        $data = $request->validate([
            'rental_date' => ['required', 'date', 'after_or_equal:today'],
            'duration' => ['required', 'integer', 'between:1,30'],
            'qty' => ['required', 'integer', 'min:1'],
            'payment' => ['required', Rule::in(array_keys(RentalOrder::paymentOptions()))],
        ]);

        [$method, $channel] = explode('|', $data['payment']);

        $order = DB::transaction(function () use ($request, $rental, $data, $method, $channel) {
            $item = RentalItem::lockForUpdate()->findOrFail($rental->id);

            if ($data['qty'] > $item->stock) {
                throw ValidationException::withMessages(['qty' => "Stok tersedia hanya {$item->stock} unit."]);
            }

            $item->decrement('stock', $data['qty']);

            return $request->user()->tourist->rentalOrders()->create([
                'rental_item_id' => $item->id,
                'rental_code' => 'RNT-'.strtoupper(Str::random(8)),
                'rental_date' => $data['rental_date'],
                'duration' => $data['duration'],
                'qty' => $data['qty'],
                'total_amount' => $item->price * $data['duration'] * $data['qty'],
                'payment_method' => $method,
                'payment_channel' => $channel ?: null,
            ]);
        });

        return $method === 'cash'
            ? redirect()->route('rentals.mine')->with('success', "Sewa dipesan. Kode: {$order->rental_code}. Bayar di lokasi saat mengambil barang.")
            : redirect()->route('rentals.payment', $order)->with('success', 'Pesanan dibuat. Silakan selesaikan pembayaran.');
    }

    public function payment(Request $request, RentalOrder $order)
    {
        $this->own($request, $order);
        abort_if($order->payment_method === 'cash' || $order->status === 'cancelled', 404);

        return view('wisatawan.rentals.payment', [
            'order' => $order->load('rentalItem'),
            'account' => config("rental.channels.{$order->payment_method}.{$order->payment_channel}"),
        ]);
    }

    /** "Saya sudah membayar" -> menunggu verifikasi admin */
    public function confirmPayment(Request $request, RentalOrder $order)
    {
        $this->own($request, $order);

        if ($order->payment_status !== 'unpaid' || $order->payment_method === 'cash' || $order->status === 'cancelled') {
            return redirect()->route('rentals.mine')->with('error', 'Pembayaran tidak dapat dikonfirmasi.');
        }

        $order->update(['payment_status' => 'waiting']);

        return redirect()->route('rentals.mine')->with('success', 'Pembayaran menunggu verifikasi admin.');
    }

    /** Batal: stok kembali (hanya jika belum lunas) */
    public function cancel(Request $request, RentalOrder $order)
    {
        $this->own($request, $order);

        if ($order->status !== 'booked' || $order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $order->rentalItem()->increment('stock', $order->qty);
            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', "Pesanan {$order->rental_code} dibatalkan.");
    }

    private function own(Request $request, RentalOrder $order): void
    {
        abort_unless($order->tourist_id === $request->user()->tourist->id, 403);
    }
}