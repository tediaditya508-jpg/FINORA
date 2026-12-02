<div
    x-data="{ open: false, action: '', name: '' }"
    x-on:confirm-delete.window="open = true; action = $event.detail.action ?? ''; name = $event.detail.name ?? 'item'"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[60] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-delete-title"
>
    <div
        x-show="open"
        x-transition.opacity
        class="absolute inset-0 bg-navy-950/60 backdrop-blur-sm"
        @click="open = false"
    ></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-95"
        class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-card"
    >
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-rose-100">
            <x-icon name="trash" class="h-5 w-5" />
        </div>

        <h3 id="confirm-delete-title" class="mt-4 text-lg font-semibold text-navy-950">Hapus target tabungan?</h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Target <span class="font-semibold text-slate-700" x-text="name"></span> akan dihapus permanen.
            Tindakan ini tidak dapat dibatalkan.
        </p>

        <form :action="action" method="POST" class="mt-6">
            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-2">
                <button type="button" class="btn btn-secondary" @click="open = false">Batal</button>
                <button type="submit" class="btn btn-danger">
                    <x-icon name="trash" class="h-4 w-4" />
                    Ya, hapus
                </button>
            </div>
        </form>
    </div>
</div>
