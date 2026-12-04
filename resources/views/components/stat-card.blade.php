@props(['label', 'value', 'icon' => 'wallet', 'tone' => 'teal', 'hint' => null, 'count' => null])

@php
    $tones = [
        'teal' => 'bg-teal-50 text-teal-600 ring-teal-100',
        'navy' => 'bg-navy-900/[0.06] text-navy-800 ring-navy-900/10',
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'rose' => 'bg-rose-50 text-rose-600 ring-rose-100',
    ];

    $glows = [
        'teal' => 'bg-teal-500/10',
        'navy' => 'bg-navy-900/10',
        'emerald' => 'bg-emerald-500/10',
        'amber' => 'bg-amber-500/10',
        'rose' => 'bg-rose-500/10',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'card card-hover group relative overflow-hidden p-5']) }}>
    <div class="pointer-events-none absolute -right-10 -top-12 h-28 w-28 rounded-full blur-2xl {{ $glows[$tone] ?? $glows['teal'] }}" aria-hidden="true"></div>

    <div class="relative flex items-start justify-between gap-3">
        <p class="text-[13px] font-medium text-slate-500">{{ $label }}</p>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl ring-1 transition duration-300 group-hover:scale-105 {{ $tones[$tone] ?? $tones['teal'] }}">
            <x-icon :name="$icon" class="h-[18px] w-[18px]" />
        </span>
    </div>

    <p class="relative mt-3 text-[22px] font-semibold tracking-tight text-navy-950 tabular-nums sm:text-2xl">
        @if ($count !== null)
            <x-count-up :value="$count" :duration="1000" />
        @else
            {{ $value }}
        @endif
    </p>

    @if ($hint)
        <p class="relative mt-1.5 truncate text-xs text-slate-400" title="{{ $hint }}">{{ $hint }}</p>
    @endif
</div>
