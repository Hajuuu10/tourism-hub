@extends('layouts.public')
@section('title', 'Event Seni Budaya')

@section('content')
    <h3 class="mb-3">Event Seni Budaya</h3>

    <form method="GET" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-6">
                <x-form.input name="q" :value="request('q')" placeholder="Cari judul atau lokasi..." wrapper-class="mb-0" />
            </div>
            <div class="col-md-4">
                <x-form.select name="category" :options="$categories->pluck('name', 'id')"
                    :selected="request('category')" placeholder="Semua Kategori" wrapper-class="mb-0" />
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-fill">Cari</button>
                <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($events as $event)
            <div class="col-md-6 col-lg-4">
                <x-event-card :event="$event" />
            </div>
        @empty
            <x-empty-state message="Tidak ada event yang cocok." />
        @endforelse
    </div>

    <div class="mt-4">{{ $events->links('pagination::bootstrap-5') }}</div>
@endsection