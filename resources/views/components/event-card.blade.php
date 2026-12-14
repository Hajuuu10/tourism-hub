@props(['event'])

@php
    $isPast = $event->event_date->isPast() && ! $event->event_date->isToday();
@endphp

<div class="card h-100 {{ $isPast ? 'opacity-75' : '' }}">
    <div class="thumb bg-label-info">
        <i class="bx bx-calendar-event"></i>
    </div>
    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <x-badge>{{ $event->category->name }}</x-badge>
            @if ($isPast)
                <x-badge color="secondary">Selesai</x-badge>
            @else
                <x-badge color="success">Mendatang</x-badge>
                @if ($event->ticket_quota <= 0)
                    <x-badge color="danger">Habis</x-badge>
                @endif
            @endif
        </div>
        <h5 class="card-title mb-1">{{ $event->title }}</h5>
        <p class="text-muted small mb-1"><i class="bx bx-calendar"></i> {{ $event->event_date->format('d M Y') }}</p>
        <p class="text-muted small mb-2"><i class="bx bx-map-pin"></i> {{ $event->venue }}</p>
        <p class="small flex-grow-1">Sisa kuota: <strong>{{ $event->ticket_quota }}</strong> kursi</p>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <x-price :amount="$event->ticket_price" class="text-primary" />
            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-primary">Detail</a>
        </div>
    </div>
</div>