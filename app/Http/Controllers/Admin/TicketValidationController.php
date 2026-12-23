<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class TicketValidationController extends Controller
{
    public function index()
    {
        $totalTickets = Booking::whereIn('status', ['paid', 'used'])
            ->count();

        $usedTickets = Booking::where('status', 'used')->count();

        $availableTickets = Booking::where('status', 'paid')->count();

        $latestBookings = Booking::with('tourist.user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.tickets.index', compact(
            'totalTickets',
            'usedTickets',
            'availableTickets',
            'latestBookings'
        ));
    }

    public function validateTicket(Request $request)
    {
        $request->validate([
            'booking_code' => ['required', 'string'],
        ], [
            'booking_code.required' => 'Masukkan kode tiket terlebih dahulu.',
        ]);

        $booking = Booking::with('tourist.user')
            ->where('booking_code', trim($request->booking_code))
            ->first();

        if (!$booking) {
            return back()
                ->withInput()
                ->with('ticket_error', 'Kode tiket tidak ditemukan.');
        }

        if ($booking->status === 'used') {
            return back()
                ->withInput()
                ->with('ticket_error', 'Tiket ini sudah pernah digunakan.');
        }

        if ($booking->status !== 'paid') {
            return back()
                ->withInput()
                ->with('ticket_error', 'Tiket belum dibayar atau sudah dibatalkan.');
        }

        $booking->update([
            'status' => 'used',
        ]);

        return back()->with('ticket_success', [
            'message' => 'Tiket berhasil divalidasi. Pengunjung diperbolehkan masuk.',
            'booking_code' => $booking->booking_code,
            'title' => $booking->title,
            'name' => $booking->tourist->user->name ?? 'Wisatawan',
            'date' => $booking->date?->format('d M Y'),
            'amount' => $booking->total_amount,
        ]);
    }
}
