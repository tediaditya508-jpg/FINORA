@props(['value' => 0])

<span {{ $attributes->merge(['class' => 'tabular-nums whitespace-nowrap']) }}>Rp {{ number_format((float) $value, 0, ',', '.') }}</span>
