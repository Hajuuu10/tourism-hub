@props([
    'items',
    'type' => 'event',
    'perView' => 3,
    'interval' => 4000,
    'label' => 'Daftar kartu',
])

@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/carousel.css') }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/carousel.js') }}" defer></script>
    @endpush
@endonce

<div class="evt-carousel" data-carousel data-interval="{{ $interval }}"
     style="--per-view: {{ $perView }}"
     role="region" aria-roledescription="carousel" aria-label="{{ $label }}">

    <div class="evt-track" data-track>
        @foreach ($items as $item)
            <div class="evt-slide" data-slide>
                @if ($type === 'destination')
                    <x-destination-card :destination="$item" />
                @else
                    <x-event-card :event="$item" />
                @endif
            </div>
        @endforeach
    </div>

    <button type="button" class="evt-nav evt-prev" data-prev aria-label="Sebelumnya">
        <i class="bx bx-chevron-left"></i>
    </button>
    <button type="button" class="evt-nav evt-next" data-next aria-label="Berikutnya">
        <i class="bx bx-chevron-right"></i>
    </button>

    <div class="evt-dots" data-dots></div>
</div>