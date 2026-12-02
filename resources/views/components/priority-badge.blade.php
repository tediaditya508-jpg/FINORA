@props(['priority'])

@php
    $styles = [
        'high' => ['label' => 'Prioritas tinggi', 'class' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-100'],
        'medium' => ['label' => 'Prioritas sedang', 'class' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-100'],
        'low' => ['label' => 'Prioritas rendah', 'class' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200'],
    ];

    $style = $styles[$priority] ?? $styles['medium'];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$style['class']]) }}>
    <x-icon name="sparkles" class="h-3 w-3" />
    {{ $style['label'] }}
</span>
