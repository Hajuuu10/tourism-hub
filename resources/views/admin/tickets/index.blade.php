@extends('layouts.admin')
@section('page_title', 'Validasi E-Ticket')

@section('content')
    <div class="row g-4 mb-4">
        @foreach ([
            ['Total Tiket', $totalTickets, 'bx-ticket', 'primary'],
            ['Tiket Belum Digunakan', $availableTickets, 'bx-check-circle', 'success'],
            ['Tiket Sudah Digunakan', $usedTickets, 'bx-check-double', 'warning'],
        ] as [$label, $value, $icon, $color])
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">{{ $label }}</p>
                                <h3 class="mb-0">{{ $value }}</h3>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-{{ $color }}">
                                    <i class="bx {{ $icon }} fs-3"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-1">Validasi E-Ticket QR</h5>
            <p class="text-muted mb-0">Masukkan kode tiket untuk memeriksa keabsahan tiket wisatawan.</p>
        </div>

        <div class="card-body">
            @if (session('ticket_error'))
                <x-alert type="danger">
                    <i class="bx bx-error-circle me-1"></i> {{ session('ticket_error') }}
                </x-alert>
            @endif

            @if (session('ticket_success'))
                <x-alert type="success" :dismissible="false">
                    <h5 class="alert-heading mb-2">
                        <i class="bx bx-check-circle me-1"></i> Tiket Berhasil Divalidasi!
                    </h5>
                    <hr>
                    <p class="mb-1"><strong>Kode Tiket:</strong> {{ session('ticket_success.booking_code') }}</p>
                    <p class="mb-1"><strong>Wisatawan:</strong> {{ session('ticket_success.name') }}</p>
                    <p class="mb-1"><strong>Wisata:</strong> {{ session('ticket_success.title') }}</p>
                    <p class="mb-1"><strong>Tanggal:</strong> {{ session('ticket_success.date') }}</p>
                    <p class="mb-0">
                        <strong>Total Pembayaran:</strong>
                        <x-price :amount="session('ticket_success.amount')" free="Rp 0" />
                    </p>
                </x-alert>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <div class="mb-3 text-primary">
                            <i class="bx bx-qr-scan" style="font-size: 72px;"></i>
                        </div>
                        <h5>Periksa Kode E-Ticket</h5>
                        <p class="text-muted mb-0">Masukkan kode booking yang tertera pada tiket wisatawan.</p>
                    </div>

                    <form method="POST" action="{{ route('admin.tickets.validate') }}">
                        @csrf

                        <x-form.input name="booking_code" label="Kode Booking"
                            placeholder="Contoh: TH-2026-0001"
                            class="form-control-lg text-center"
                            required autofocus />

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bx bx-check-circle me-1"></i> Validasi Tiket
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Riwayat Pemesanan Tiket</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>Wisatawan</th>
                        <th>Nama Wisata</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestBookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->tourist->user->name ?? '-' }}</td>
                            <td>{{ $booking->title }}</td>
                            <td>{{ $booking->date?->format('d M Y') ?? '-' }}</td>
                            <td><x-price :amount="$booking->total_amount" free="Rp 0" /></td>
                            <td>
                                @if ($booking->status === 'paid')
                                    <x-badge color="success">Belum Digunakan</x-badge>
                                @elseif ($booking->status === 'used')
                                    <x-badge color="primary">Sudah Digunakan</x-badge>
                                @elseif ($booking->status === 'cancelled')
                                    <x-badge color="danger">Dibatalkan</x-badge>
                                @else
                                    <x-badge color="warning">Menunggu Pembayaran</x-badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-empty-state icon="bx-receipt" message="Belum ada data pemesanan tiket." class="py-4" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
