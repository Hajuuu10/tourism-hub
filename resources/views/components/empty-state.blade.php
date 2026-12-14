@props(['message' => 'Data belum tersedia.', 'icon' => 'bx-info-circle'])

<div {{ $attributes->merge(['class' => 'col-12 text-center text-muted py-5']) }}>
    <i class="bx {{ $icon }} fs-1 d-block mb-2"></i>
    {{ $message }}
</div>