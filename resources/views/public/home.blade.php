@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
    <div class="card bg-primary text-white mb-5">
        <div class="card-body p-5">
            <h2 class="text-white mb-2">Jelajahi Wisata, Seni Budaya &amp; UMKM Daerah</h2>
            <p class="mb-4">Susun itinerary multi-hari dan pesan E-Ticket QR langsung dari satu portal Dinas Pariwisata.</p>
            <form action="{{ route('destinations.index') }}" class="d-flex gap-2" style="max-width: 520px">
                <x-form.input name="q" placeholder="Cari objek wisata atau lokasi..." wrapper-class="flex-grow-1 mb-0" />
                <button class="btn btn-light"><i class="bx bx-search"></i></button>
            </form>
        </div>
    </div>

    {{-- ===== Objek Wisata ===== --}}
    <x-section-heading title="Objek Wisata" link-text="Lihat semua objek wisata" :href="route('destinations.index')" />
    <div class="mb-5">
        @if ($destinations->isNotEmpty())
            <x-carousel :items="$destinations" type="destination" :per-view="3" :interval="5000"
                        label="Objek wisata" />
        @else
            <div class="row"><x-empty-state message="Belum ada objek wisata." /></div>
        @endif
    </div>

    {{-- ===== Event Seni Budaya ===== --}}
    <x-section-heading title="Event Seni Budaya" link-text="Lihat semua event" :href="route('events.index')" />
    <p class="text-muted small mb-2">Event mendatang tampil lebih dulu, diikuti event yang sudah selesai.</p>
    <div class="mb-5">
        @if ($events->isNotEmpty())
            <x-carousel :items="$events" type="event" :per-view="3" :interval="4000"
                        label="Event seni budaya" />
        @else
            <div class="row"><x-empty-state message="Belum ada event." /></div>
        @endif
    </div>

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Tenant UMKM Terkurasi</h5>
                <p class="text-muted mb-0">{{ $tenantCount }} tenant resmi tampil di event Dinas.</p>
            </div>
            <a href="{{ route('tenants.index') }}" class="btn btn-outline-primary">Lihat Tenant</a>
        </div>
    </div>
@endsection