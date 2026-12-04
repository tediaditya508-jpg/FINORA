@props(['icon' => 'target', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'relative flex flex-col items-center overflow-hidden rounded-2xl border border-dashed border-slate-300 bg-gradient-to-b from-slate-50/80 to-white px-6 py-12 text-center']) }}>
    <div class="pointer-events-none absolute -top-16 left-1/2 h-32 w-32 -translate-x-1/2 rounded-full bg-teal-100/50 blur-2xl" aria-hidden="true"></div>

    <span class="relative flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-teal-600 shadow-sm ring-1 ring-slate-200">
        <span class="absolute inset-0 rounded-2xl bg-gradient-to-br from-teal-500/5 to-emerald-400/10" aria-hidden="true"></span>
        <x-icon :name="$icon" class="relative h-5 w-5" />
    </span>

    <h3 class="relative mt-4 text-base font-semibold text-navy-950">{{ $title }}</h3>

    @if ($description)
        <p class="relative mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">{{ $description }}</p>
    @endif

    @isset($action)
        <div class="relative mt-5">{{ $action }}</div>
    @endisset
</div>
