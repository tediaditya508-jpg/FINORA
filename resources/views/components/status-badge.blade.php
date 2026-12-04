@props(['status'])

@php
    $styles = [
        'active' => ['label' => 'Berjalan', 'class' => 'bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-100'],
        'completed' => ['label' => 'Tercapai', 'class' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-100'],
        'overdue' => ['label' => 'Terlambat', 'class' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-100'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200'],
    ];

    $style = $styles[$status] ?? $styles['active'];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$style['class']]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $style['label'] }}
</span>
