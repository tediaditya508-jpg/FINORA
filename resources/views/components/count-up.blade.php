@props(['value' => 0, 'duration' => 900, 'prefix' => 'Rp ', 'class' => ''])

<span
    x-data="countUp(@js((float) $value), @js((int) $duration), @js($prefix))"
    x-text="formatted"
    {{ $attributes->merge(['class' => $class]) }}
>{{ $prefix }}{{ number_format((float) $value, 0, ',', '.') }}</span>
