@props(['label', 'value', 'icon' => 'wallet', 'tone' => 'blue', 'hint' => null, 'count' => null])

@php
    $tones = [
        'blue' => 'bg-blue-50 text-blue-600 ring-blue-100',
        'navy' => 'bg-navy-900/[0.06] text-navy-800 ring-navy-900/10',
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'rose' => 'bg-rose-50 text-rose-600 ring-rose-100',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'card group p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-card']) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl ring-1 transition duration-300 group-hover:scale-105 {{ $tones[$tone] ?? $tones['blue'] }}">
            <x-icon :name="$icon" class="h-[18px] w-[18px]" />
        </span>
    </div>

    <p class="mt-3 text-[22px] font-semibold tracking-tight text-navy-950 sm:text-2xl">
        @if ($count !== null)
            <x-count-up :value="$count" :duration="1000" />
        @else
            {{ $value }}
        @endif
    </p>

    @if ($hint)
        <p class="mt-1.5 text-xs text-slate-400">{{ $hint }}</p>
    @endif
</div>
