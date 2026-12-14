<div class="card h-100">
    <div class="thumb bg-label-info">
        <i class="bx bx-calendar-event"></i>
    </div>
    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <span class="badge bg-label-primary">{{ $event->category->name }}</span>
            @if ($event->event_date->isPast() && ! $event->event_date->isToday())
                <span class="badge bg-label-secondary">Selesai</span>
            @elseif ($event->ticket_quota <= 0)
                <span class="badge bg-label-danger">Habis</span>
            @endif
        </div>
        <h5 class="card-title mb-1">{{ $event->title }}</h5>
        <p class="text-muted small mb-1"><i class="bx bx-calendar"></i> {{ $event->event_date->format('d M Y') }}</p>
        <p class="text-muted small mb-2"><i class="bx bx-map-pin"></i> {{ $event->venue }}</p>
        <p class="small flex-grow-1">Sisa kuota: <strong>{{ $event->ticket_quota }}</strong> kursi</p>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <strong class="text-primary">
                {{ $event->ticket_price > 0 ? 'Rp '.number_format($event->ticket_price, 0, ',', '.') : 'Gratis' }}
            </strong>
            <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-primary">Detail</a>
        </div>
    </div>
</div>