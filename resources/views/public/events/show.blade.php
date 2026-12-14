@extends('layouts.public')
@section('title', $event->title)

@section('content')
    <nav class="mb-3 small">
        <a href="{{ route('events.index') }}">Event Seni Budaya</a> / {{ $event->title }}
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="thumb bg-label-info" style="height:220px">
                    <i class="bx bx-calendar-event" style="font-size:5rem"></i>
                </div>
                <div class="card-body">
                    <span class="badge bg-label-primary mb-2">{{ $event->category->name }}</span>
                    <h3>{{ $event->title }}</h3>
                    <p class="text-muted mb-1"><i class="bx bx-calendar"></i> {{ $event->event_date->format('d M Y') }}</p>
                    <p class="text-muted"><i class="bx bx-map-pin"></i> {{ $event->venue }}</p>
                    <p>{{ $event->description }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tenant UMKM Resmi</h5>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr><th>Booth</th><th>Usaha</th><th>Kategori</th><th>Produk</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($event->eventTenants as $tenant)
                                <tr>
                                    <td><span class="badge bg-label-success">{{ $tenant->booth_no }}</span></td>
                                    <td>{{ $tenant->umkmMerchant->name }}</td>
                                    <td class="text-capitalize">{{ str_replace('_', ' ', $tenant->umkmMerchant->category) }}</td>
                                    <td>{{ $tenant->umkmMerchant->product_type }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada tenant yang disetujui.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Harga tiket</div>
                    <h3 class="text-primary mb-1">
                        {{ $event->ticket_price > 0 ? 'Rp '.number_format($event->ticket_price, 0, ',', '.') : 'Gratis' }}
                    </h3>
                    <p class="small text-muted">Sisa kuota: <strong>{{ $event->ticket_quota }}</strong> kursi</p>

                    @if ($event->ticket_quota <= 0)
                        <button class="btn btn-secondary w-100" disabled>Tiket Habis</button>
                    @else
                        @include('public.partials.buy-button')
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection