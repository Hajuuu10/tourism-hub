@extends('layouts.admin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="row g-4">
@foreach ([
            ['Kategori', $totalCategories, 'bx-category', 'primary'],
            ['Objek Wisata', $totalDestinations, 'bx-map-alt', 'success'],
            ['Event Seni Budaya', $totalEvents, 'bx-calendar-event', 'info'],
            ['Tenant Menunggu Approval', $pendingTenants, 'bx-hourglass', 'warning'],
            ['Total Booking', $totalBookings, 'bx-receipt', 'secondary'],
            ['Barang Sewa', $totalRentalItems, 'bx-cycling', 'primary'],
            ['Pesanan Sewa Aktif', $activeRentalOrders, 'bx-time-five', 'warning'],
        ] as [$label, $value, $icon, $color])
            <div class="col-sm-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="avatar flex-shrink-0 mb-3">
                            <span class="avatar-initial rounded bg-label-{{ $color }}">
                                <i class="bx {{ $icon }} fs-4"></i>
                            </span>
                        </div>
                        <span class="fw-medium d-block mb-1">{{ $label }}</span>
                        <h3 class="card-title mb-0">{{ $value }}</h3>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="col-sm-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="avatar flex-shrink-0 mb-3">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-wallet fs-4"></i>
                        </span>
                    </div>
                    <span class="fw-medium d-block mb-1">Total Pendapatan Tiket</span>
                    <h3 class="card-title mb-0">Rp {{ number_format($revenue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
@endsection