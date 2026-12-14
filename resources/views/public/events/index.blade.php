@extends('layouts.public')
@section('title', 'Event Seni Budaya')

@section('content')
    <h3 class="mb-3">Event Seni Budaya</h3>

    <form method="GET" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau lokasi...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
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
                @include('public.partials.event-card', ['event' => $event])
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">Tidak ada event yang cocok.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $events->links('pagination::bootstrap-5') }}</div>
@endsection