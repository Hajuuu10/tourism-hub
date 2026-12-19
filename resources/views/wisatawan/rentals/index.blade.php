@extends('layouts.public')
@section('title', 'Sewa Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Sewa Saya</h3>
        <a href="{{ route('rentals.index') }}" class="btn btn-outline-primary btn-sm"><i class="bx bx-plus me-1"></i> Sewa Lagi</a>
    </div>

    <div class="card table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Kode</th><th>Barang</th><th>Lokasi Ambil</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php $item = $order->rentalItem; @endphp
                    <tr>
                        <td class="fw-medium">{{ $order->rental_code }}</td>
                        <td>
                            <a href="{{ route('rentals.show', $item) }}">{{ $item->name }}</a>
                            <div class="small text-muted">{{ $order->qty }} unit &middot; {{ $order->duration }} {{ $item->price_unit }}</div>
                        </td>
                        <td>
                            {{ $item->pickup_location }}
                            <div><a href="{{ $item->map_url }}" target="_blank" rel="noopener" class="small">Petunjuk arah</a></div>
                        </td>
                        <td>{{ $order->rental_date->format('d M Y') }}</td>
                        <td><x-price :amount="$order->total_amount" /></td>
                        <td>
                            <div class="small">{{ $order->payment_method_label }}</div>
                            <x-badge color="{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</x-badge>
                        </td>
                        <td><x-badge color="{{ $order->status_color }}">{{ $order->status_label }}</x-badge></td>
                        <td class="text-end text-nowrap">
                            @if ($order->payment_method !== 'cash' && $order->payment_status === 'unpaid' && $order->status !== 'cancelled')
                                <a href="{{ route('rentals.payment', $order) }}" class="btn btn-sm btn-primary">Bayar</a>
                            @endif
                            @if ($order->status === 'booked' && $order->payment_status !== 'paid')
                                <form method="POST" action="{{ route('rentals.cancel', $order) }}" class="d-inline"
                                      onsubmit="return confirm('Batalkan pesanan ini?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Batal</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Anda belum pernah menyewa barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection