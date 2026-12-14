<div class="card h-100">
    <div class="thumb bg-label-{{ $destination->type === 'seni' ? 'warning' : 'success' }}">
        <i class="bx {{ $destination->type === 'seni' ? 'bx-music' : 'bx-landscape' }}"></i>
    </div>
    <div class="card-body d-flex flex-column">
        <div class="mb-2">
            <span class="badge bg-label-primary">{{ $destination->category->name }}</span>
            <span class="badge bg-label-secondary">{{ $destination->type === 'seni' ? 'Kesenian' : 'Wisata Tempat' }}</span>
        </div>
        <h5 class="card-title mb-1">{{ $destination->name }}</h5>
        <p class="text-muted small mb-2"><i class="bx bx-map-pin"></i> {{ $destination->location }}</p>
        <p class="small flex-grow-1">{{ \Illuminate\Support\Str::limit($destination->description, 90) }}</p>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <strong class="text-primary">
                {{ $destination->ticket_price > 0 ? 'Rp '.number_format($destination->ticket_price, 0, ',', '.') : 'Gratis' }}
            </strong>
            <a href="{{ route('destinations.show', $destination) }}" class="btn btn-sm btn-outline-primary">Detail</a>
        </div>
    </div>
</div>