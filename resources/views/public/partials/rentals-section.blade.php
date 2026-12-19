@if ($items->isNotEmpty())
    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bx bx-cycling me-1"></i> Sewa Alat & Kendaraan</h5>
            <a href="{{ route('rentals.index') }}" class="small">Lihat semua</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach ($items as $item)
                    <div class="col-md-6"><x-rental-card :item="$item" /></div>
                @endforeach
            </div>
        </div>
    </div>
@endif
