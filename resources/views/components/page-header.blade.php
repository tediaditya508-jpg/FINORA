@props(['title', 'subtitle' => null, 'eyebrow' => null])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="eyebrow mb-1.5">{{ $eyebrow }}</p>
        @endif

        <h1 class="text-balance text-2xl font-semibold tracking-tight text-navy-950 sm:text-[28px]">{{ $title }}</h1>

        @if ($subtitle)
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
            {{ $actions }}
        </div>
    @endisset
</div>
