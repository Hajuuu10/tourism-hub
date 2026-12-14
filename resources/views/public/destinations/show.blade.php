@extends('layouts.public')
@section('title', $destination->name)

@section('content')
    <nav class="mb-3 small">
        <a href="{{ route('destinations.index') }}">Objek Wisata</a> / {{ $destination->name }}
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="thumb bg-label-{{ $destination->type === 'seni' ? 'warning' : 'success' }}" style="height:220px">
                    <i class="bx {{ $destination->type === 'seni' ? 'bx-music' : 'bx-landscape' }}" style="font-size:5rem"></i>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge bg-label-primary">{{ $destination->category->name }}</span>
                        <span class="badge bg-label-secondary">{{ $destination->type === 'seni' ? 'Kesenian' : 'Wisata Tempat' }}</span>
                    </div>
                    <h3>{{ $destination->name }}</h3>
                    <p class="text-muted"><i class="bx bx-map-pin"></i> {{ $destination->location }}</p>
                    <p>{{ $destination->description }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Harga tiket</div>
                    <h3 class="text-primary mb-3">
                        {{ $destination->ticket_price > 0 ? 'Rp '.number_format($destination->ticket_price, 0, ',', '.') : 'Gratis' }}
                    </h3>
                    @include('public.partials.buy-button')
                </div>
            </div>
        </div>
    </div>
@endsection