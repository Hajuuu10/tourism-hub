@extends('layouts.public')
@section('title', 'Tenant UMKM')

@section('content')
    @php
        $labels = ['kuliner' => 'Kuliner', 'kriya' => 'Kriya', 'penginapan' => 'Penginapan', 'rest_area' => 'Rest Area', 'sewa_motor' => 'Sewa Motor'];
    @endphp

    <h3 class="mb-3">Tenant UMKM Terkurasi</h3>

    <form method="GET" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-8">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori Usaha</option>
                    @foreach ($labels as $value => $label)
                        <option value="{{ $value }}" @selected(request('category') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary flex-fill">Filter</button>
                <a href="{{ route('tenants.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    @forelse ($tenants as $group)
        <div class="mb-4">
            <h5 class="mb-3">
                <a href="{{ route('events.show', $group->first()->culturalEvent) }}">{{ $group->first()->culturalEvent->title }}</a>
                <small class="text-muted">&middot; {{ $group->first()->culturalEvent->event_date->format('d M Y') }}</small>
            </h5>
            <div class="row g-3">
                @foreach ($group as $tenant)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="badge bg-label-primary">{{ $labels[$tenant->umkmMerchant->category] ?? $tenant->umkmMerchant->category }}</span>
                                    <span class="badge bg-label-success">Booth {{ $tenant->booth_no }}</span>
                                </div>
                                <h6 class="mb-1">{{ $tenant->umkmMerchant->name }}</h6>
                                <p class="small text-muted mb-1">{{ $tenant->umkmMerchant->product_type }}</p>
                                <p class="small mb-0">{{ $tenant->umkmMerchant->price_range }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="text-center text-muted py-5">Belum ada tenant yang disetujui.</div>
    @endforelse
@endsection