<div
    x-data="{
        open: false,
        action: '',
        method: 'POST',
        title: 'Konfirmasi tindakan',
        message: '',
        confirmLabel: 'Ya, lanjutkan',
        tone: 'danger',
        submitting: false,
        show() {
            this.open = true;
            this.submitting = false;
        },
        get confirmClass() {
            return this.tone === 'success'
                ? 'btn btn-success'
                : (this.tone === 'navy' ? 'btn btn-navy' : 'btn btn-danger');
        }
    }"
    x-on:confirm-action.window="
        action = $event.detail.action ?? '';
        method = $event.detail.method ?? 'POST';
        title = $event.detail.title ?? 'Konfirmasi tindakan';
        message = $event.detail.message ?? '';
        confirmLabel = $event.detail.confirmLabel ?? 'Ya, lanjutkan';
        tone = $event.detail.tone ?? 'danger';
        show();
    "
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[60] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-action-title"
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
        <div
            class="flex h-11 w-11 items-center justify-center rounded-xl ring-1"
            :class="tone === 'success'
                ? 'bg-emerald-50 text-emerald-600 ring-emerald-100'
                : (tone === 'navy' ? 'bg-teal-50 text-teal-600 ring-teal-100' : 'bg-rose-50 text-rose-600 ring-rose-100')"
        >
            <x-icon name="alert-circle" class="h-5 w-5" />
        </div>

        <h3 id="confirm-action-title" class="mt-4 text-lg font-semibold text-navy-950" x-text="title"></h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-500" x-text="message"></p>

        <form :action="action" method="POST" class="mt-6" @submit="submitting = true">
            @csrf
            <input type="hidden" name="_method" :value="method">

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" class="btn btn-secondary" @click="open = false" x-bind:disabled="submitting">
                    Batal
                </button>
                <button type="submit" :class="confirmClass" x-bind:disabled="submitting">
                    <svg x-show="submitting" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V1.5A10.5 10.5 0 0 0 1.5 12H4Z"></path>
                    </svg>
                    <x-icon x-show="!submitting" name="check" class="h-4 w-4" />
                    <span x-text="submitting ? 'Memproses...' : confirmLabel">Ya, lanjutkan</span>
                </button>
            </div>
        </form>
    </div>
</div>
