@props(['amount' => 0, 'free' => 'Gratis'])

<span {{ $attributes->merge(['class' => 'fw-bold']) }}>
    {{ $amount > 0 ? 'Rp '.number_format($amount, 0, ',', '.') : $free }}
</span>