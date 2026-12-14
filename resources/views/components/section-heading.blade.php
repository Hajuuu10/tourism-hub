@props(['title', 'href' => null, 'linkText' => 'Lihat semua'])

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $title }}</h4>
    @if ($href)
        <a href="{{ $href }}" class="btn btn-sm btn-outline-primary">
            {{ $linkText }} <i class="bx bx-chevron-right"></i>
        </a>
    @endif
</div>