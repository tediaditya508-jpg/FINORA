@if ($paginator->hasPages())
    <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-xs text-slate-500">
            Menampilkan
            <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-semibold text-slate-700">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span>
            data
        </p>

        <nav class="flex items-center gap-2" role="navigation" aria-label="Navigasi halaman">
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary btn-sm pointer-events-none opacity-50" aria-disabled="true">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-secondary btn-sm">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    Sebelumnya
                </a>
            @endif

            <span class="text-xs font-medium text-slate-500">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-secondary btn-sm">
                    Berikutnya
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span class="btn btn-secondary btn-sm pointer-events-none opacity-50" aria-disabled="true">
                    Berikutnya
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </span>
            @endif
        </nav>
    </div>
@endif
