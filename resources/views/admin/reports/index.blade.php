@extends('layouts.admin')
@section('page_title', 'Laporan')

@section('content')
    <div class="mb-4">
        <h5 class="mb-1">Laporan Pariwisata</h5>
        <p class="text-muted mb-0">Ringkasan aktivitas dan pendapatan Tourism Hub tahun {{ date('Y') }}.</p>
    </div>

    <div class="row g-4 mb-4">
        @foreach ([
            ['Objek Wisata', $totalDestinations, 'bx-map', 'primary'],
            ['Kategori', $totalCategories, 'bx-category', 'info'],
            ['Event dan Kesenian', $totalEvents, 'bx-calendar-event', 'warning'],
            ['Tenant Disetujui', $totalTenants, 'bx-store', 'success'],
            ['Pemesanan Berhasil', $totalBookings, 'bx-receipt', 'info'],
            ['Tiket Terjual', number_format($totalTickets), 'bx-ticket', 'primary'],
        ] as [$label, $value, $icon, $color])
            <div class="col-sm-6 col-md-4">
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
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <p class="text-muted mb-1">Total Pendapatan Tiket</p>
                    <h2 class="mb-0 text-success">
                        <x-price :amount="$totalRevenue" free="Rp 0" />
                    </h2>
                    <small class="text-muted">Berdasarkan booking berstatus paid dan used.</small>
                </div>
                <div class="avatar avatar-lg">
                    <span class="avatar-initial rounded bg-label-success">
                        <i class="bx bx-wallet fs-2"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-1">Rekap Pendapatan Bulanan</h5>
            <p class="text-muted mb-0">Pendapatan tiket selama tahun {{ date('Y') }}.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Bulan</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($monthlyReports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $report['month'] }}</td>
                            <td class="text-end">
                                <x-price :amount="$report['revenue']" free="Rp 0" class="fw-normal" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Total Pendapatan</th>
                        <th class="text-end">
                            <x-price :amount="$totalRevenue" free="Rp 0" />
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Transaksi Terbaru</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>Tanggal Pemesanan</th>
                        <th>Total Pembayaran</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestBookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-medium">{{ $booking->booking_code }}</td>
                            <td>{{ $booking->created_at?->format('d M Y') ?? '-' }}</td>
                            <td><x-price :amount="$booking->total_amount" free="Rp 0" /></td>
                            <td>
                                @if ($booking->status === 'paid')
                                    <x-badge color="success">Dibayar</x-badge>
                                @elseif ($booking->status === 'used')
                                    <x-badge color="primary">Digunakan</x-badge>
                                @elseif ($booking->status === 'cancelled')
                                    <x-badge color="danger">Dibatalkan</x-badge>
                                @else
                                    <x-badge color="warning">Menunggu</x-badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <x-empty-state icon="bx-receipt" message="Belum ada transaksi." class="py-4" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
