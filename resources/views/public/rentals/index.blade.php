@extends('layouts.public')
@section('title', 'Sewa Alat & Kendaraan')

@section('content')
    <h3 class="mb-1">Sewa Alat & Kendaraan</h3>
    <p class="text-muted mb-3">Motor, sepeda, kamera, dan perlengkapan lain di objek wisata dan event.</p>

    <form method="GET" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <x-form.input name="q" :value="request('q')" placeholder="Cari barang atau lokasi..." wrapper-class="mb-0" />
            </div>
            <div class="col-md-3">
                <x-form.select name="type" :options="$types" :selected="request('type')"
                    placeholder="Semua Jenis" wrapper-class="mb-0" onchange="this.form.submit()" />
            </div>
            <div class="col-md-3">
                <select name="place" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Wisata & Event</option>
                    <optgroup label="Objek Wisata">
                        @foreach ($destinations as $id => $name)
                            <option value="d-{{ $id }}" @selected(request('place') === "d-$id")>{{ $name }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Event">
                        @foreach ($events as $id => $name)
                            <option value="e-{{ $id }}" @selected(request('place') === "e-$id")>{{ $name }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill">Cari</button>
                <a href="{{ route('rentals.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($items as $item)
            <div class="col-md-6 col-lg-4"><x-rental-card :item="$item" /></div>
        @empty
            <x-empty-state message="Belum ada barang sewa yang cocok." />
        @endforelse
    </div>

    <div class="mt-4">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection