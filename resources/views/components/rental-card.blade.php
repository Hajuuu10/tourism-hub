@props(['item'])

<div class="card h-100">
    @if ($item->photo_url)
        <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="card-img-top" style="height:170px;object-fit:cover">
    @else
        <div class="thumb bg-label-primary" style="height:170px"><i class="bx {{ $item->type_icon }}"></i></div>
    @endif

    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <x-badge>{{ $item->type_label }}</x-badge>
            <x-badge color="{{ $item->stock > 0 ? 'success' : 'danger' }}">
                {{ $item->stock > 0 ? 'Tersedia '.$item->stock.' unit' : 'Stok habis' }}
            </x-badge>
        </div>
        <h5 class="card-title mb-1">{{ $item->name }}</h5>
        <p class="text-muted small mb-1"><i class="bx bx-map-alt"></i> {{ $item->place_name }}</p>
        <p class="text-muted small mb-2"><i class="bx bx-map-pin"></i> {{ $item->pickup_location }}</p>

        <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
            <div>
                <x-price :amount="$item->price" class="text-primary" />
                <span class="text-muted small">/ {{ $item->price_unit }}</span>
            </div>
            <a href="{{ route('rentals.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
        </div>
    </div>
</div>
