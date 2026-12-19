@extends('layouts.public')
@section('title', 'Objek Wisata')

@section('content')
    <h3 class="mb-3">Objek Wisata</h3>

    <form method="GET" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <x-form.input name="q" :value="request('q')" placeholder="Cari nama atau lokasi..." wrapper-class="mb-0" />
            </div>
            <div class="col-md-3">
                <x-form.select name="category" :options="$categories->pluck('name', 'id')"
                    :selected="request('category')" placeholder="Semua Kategori" wrapper-class="mb-0" />
            </div>
            <div class="col-md-3">
                <x-form.select name="type" :options="['tempat' => 'Wisata Tempat', 'seni' => 'Kesenian']"
                    :selected="request('type')" placeholder="Semua Jenis" wrapper-class="mb-0" />
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill">Cari</button>
                <a href="{{ route('destinations.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($destinations as $destination)
            <div class="col-md-6 col-lg-4">
                <x-destination-card :destination="$destination" />
            </div>
        @empty
            <x-empty-state message="Tidak ada objek wisata yang cocok." />
        @endforelse
    </div>

    <div class="mt-4">{{ $destinations->links('pagination::bootstrap-5') }}</div>
@endsection