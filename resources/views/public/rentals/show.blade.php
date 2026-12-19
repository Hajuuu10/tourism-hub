@extends('layouts.public')
@section('title', $rental->name)

@section('content')
    <nav class="mb-3 small"><a href="{{ route('rentals.index') }}">Sewa</a> / {{ $rental->name }}</nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                @if ($rental->photo_url)
                    <img src="{{ $rental->photo_url }}" alt="{{ $rental->name }}" class="card-img-top" style="max-height:380px;object-fit:cover">
                @else
                    <div class="thumb bg-label-primary" style="height:240px"><i class="bx {{ $rental->type_icon }}" style="font-size:5rem"></i></div>
                @endif
                <div class="card-body">
                    <x-badge>{{ $rental->type_label }}</x-badge>
                    <h3 class="mt-2">{{ $rental->name }}</h3>
                    <p class="text-muted mb-1"><i class="bx bx-map-alt"></i> {{ $rental->place_kind }}:
                        @if ($rental->destination)
                            <a href="{{ route('destinations.show', $rental->destination) }}">{{ $rental->place_name }}</a>
                        @else
                            <a href="{{ route('events.show', $rental->culturalEvent) }}">{{ $rental->place_name }}</a>
                        @endif
                    </p>
                    <p class="text-muted"><i class="bx bx-map-pin"></i> {{ $rental->pickup_location }}
                        &middot; <a href="{{ $rental->map_url }}" target="_blank" rel="noopener">Buka di Google Maps</a></p>
                    @if ($rental->description)
                        <p class="mb-0">{!! nl2br(e($rental->description)) !!}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h3 class="mb-1">
                        <x-price :amount="$rental->price" class="text-primary" />
                        <small class="text-muted fs-6">/ {{ $rental->price_unit }}</small>
                    </h3>
                    <p class="small text-muted">Stok tersedia: <strong>{{ $rental->stock }}</strong> unit</p>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">
                            <i class="bx bx-log-in me-1"></i> Masuk untuk Menyewa
                        </a>
                    @elseif (auth()->user()->role !== 'wisatawan')
                        <div class="alert alert-info mb-0 small">Penyewaan khusus akun wisatawan.</div>
                    @elseif ($rental->stock <= 0)
                        <button class="btn btn-secondary w-100" disabled>Stok Habis</button>
                    @else
                        <form method="POST" action="{{ route('rentals.order', $rental) }}">
                            @csrf
                            <x-form.input name="rental_date" type="date" label="Tanggal Sewa" required
                                          :value="now()->toDateString()" min="{{ now()->toDateString() }}" />
                            <div class="row">
                                <div class="col-6">
                                    <x-form.input name="duration" type="number" min="1" max="30"
                                                  :label="'Durasi ('.$rental->price_unit.')'" value="1" required />
                                </div>
                                <div class="col-6">
                                    <x-form.input name="qty" type="number" min="1" max="{{ $rental->stock }}"
                                                  label="Jumlah Unit" value="1" required />
                                </div>
                            </div>
                            <x-form.select name="payment" label="Metode Pembayaran" required
                                           :options="\App\Models\RentalOrder::paymentOptions()" selected="cash|" />
                            <button class="btn btn-primary w-100"><i class="bx bx-cycling me-1"></i> Pesan Sewa</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </div>
@endsection