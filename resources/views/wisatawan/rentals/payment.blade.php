@extends('layouts.public')
@section('title', 'Pembayaran Sewa')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted small">Total pembayaran &middot; {{ $order->rental_code }}</div>
                    <h2 class="text-primary"><x-price :amount="$order->total_amount" /></h2>
                    <x-badge color="{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</x-badge>
                    <p class="mt-3 mb-1 small text-muted">{{ $order->rentalItem->name }} &middot; {{ $order->payment_method_label }}</p>

                    <div class="border rounded p-3 my-3">
                        @if ($order->payment_method === 'qris')
                            <div class="small text-muted mb-2">Scan QRIS dengan aplikasi bank atau e-wallet apa pun</div>
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate('QRIS|'.config('rental.qris_merchant').'|'.$order->rental_code.'|'.$order->total_amount) !!}
                            <div class="small mt-2">{{ config('rental.qris_merchant') }}</div>
                        @else
                            <div class="small text-muted">Transfer ke {{ $order->payment_channel }}</div>
                            <div class="fs-3 fw-bold">{{ $account }}</div>
                            <div class="small">a.n. {{ config('rental.account_name') }}</div>
                        @endif
                    </div>

                    <p class="small text-muted">Cantumkan kode <strong>{{ $order->rental_code }}</strong> pada catatan pembayaran.</p>

                    @if ($order->payment_status === 'unpaid')
                        <form method="POST" action="{{ route('rentals.payment.confirm', $order) }}">
                            @csrf
                            <button class="btn btn-primary w-100">Saya Sudah Membayar</button>
                        </form>
                    @else
                        <div class="alert alert-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }} mb-0">
                            {{ $order->payment_status === 'paid' ? 'Lunas. Silakan ambil barang di lokasi.' : 'Menunggu verifikasi admin.' }}
                        </div>
                    @endif
                    <a href="{{ route('rentals.mine') }}" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection