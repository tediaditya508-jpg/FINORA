@props(['icon' => 'target', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center rounded-2xl border border-dashed border-slate-300 bg-slate-50/60 px-6 py-12 text-center']) }}>
    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-blue-600 shadow-sm ring-1 ring-slate-200">
        <x-icon :name="$icon" class="h-5 w-5" />
    </span>
    <h3 class="mt-4 text-base font-semibold text-navy-950">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-sm text-sm text-slate-500">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
