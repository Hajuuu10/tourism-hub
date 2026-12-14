@props(['color' => 'primary'])

<span {{ $attributes->merge(['class' => 'badge bg-label-'.$color]) }}>{{ $slot }}</span>