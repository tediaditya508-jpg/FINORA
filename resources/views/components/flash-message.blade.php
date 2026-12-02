@if (session('success') && ! session('transaction_result'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 7000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="toast-in mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 shadow-sm"
        role="status"
    >
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
            <x-icon name="check-circle" class="h-5 w-5" />
        </span>
        <p class="flex-1 pt-1">{{ session('success') }}</p>
        <button type="button" class="rounded-md p-1 text-emerald-600 transition hover:bg-emerald-100" @click="show = false" aria-label="Tutup">
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="toast-in mb-5 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800 shadow-sm"
        role="alert"
    >
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-100 text-rose-600">
            <x-icon name="alert-circle" class="h-5 w-5" />
        </span>
        <p class="flex-1 pt-1">{{ session('error') }}</p>
        <button type="button" class="rounded-md p-1 text-rose-600 transition hover:bg-rose-100" @click="show = false" aria-label="Tutup">
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endif
