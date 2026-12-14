@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
    <div class="card bg-primary text-white mb-5">
        <div class="card-body p-5">
            <h2 class="text-white mb-2">Jelajahi Wisata, Seni Budaya &amp; UMKM Daerah</h2>
            <p class="mb-4">Susun itinerary multi-hari dan pesan E-Ticket QR langsung dari satu portal Dinas Pariwisata.</p>
            <form action="{{ route('destinations.index') }}" class="d-flex gap-2" style="max-width: 520px">
                <input type="text" name="q" class="form-control" placeholder="Cari objek wisata atau lokasi...">
                <button class="btn btn-light"><i class="bx bx-search"></i></button>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Objek Wisata Terbaru</h4>
        <a href="{{ route('destinations.index') }}">Lihat semua</a>
    </div>
    <div class="row g-4 mb-5">
        @forelse ($destinations as $destination)
            <div class="col-md-6 col-lg-4">
                @include('public.partials.destination-card', ['destination' => $destination])
            </div>
        @empty
            <div class="col-12 text-muted">Belum ada objek wisata.</div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Event Mendatang</h4>
        <a href="{{ route('events.index') }}">Lihat semua</a>
    </div>
    <div class="row g-4 mb-5">
        @forelse ($events as $event)
            <div class="col-md-6 col-lg-4">
                @include('public.partials.event-card', ['event' => $event])
            </div>
        @empty
            <div class="col-12 text-muted">Belum ada event mendatang.</div>
        @endforelse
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