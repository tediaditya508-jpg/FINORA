@props(['result'])

@php
    $isDeposit = ($result['type'] ?? 'deposit') === 'deposit';
    $amount = (float) ($result['amount'] ?? 0);
    $balance = (float) ($result['balance'] ?? 0);
    $goalName = $result['goal'] ?? null;
    $duration = 5200;
@endphp

<div
    x-data="transactionSuccess({{ $duration }})"
    x-show="show"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-250"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[95] flex items-center justify-center overflow-y-auto bg-navy-950/70 p-4 backdrop-blur-md"
    role="dialog"
    aria-modal="true"
    aria-labelledby="transaction-success-title"
>
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-95"
        class="relative w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-card sm:p-8"
    >
        <div class="success-check mx-auto" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5"></path>
            </svg>
        </div>

        <h2 id="transaction-success-title" class="mt-5 text-lg font-semibold text-navy-950">Transaksi berhasil</h2>
        <p class="mt-1 text-sm text-slate-500">
            {{ $isDeposit ? 'Setoran' : 'Penarikan' }} telah tersimpan dengan aman.
        </p>

        <p class="mt-4 text-3xl font-semibold tracking-tight {{ $isDeposit ? 'text-emerald-600' : 'text-amber-600' }}">
            {{ $isDeposit ? '+' : '−' }}<x-money :value="$amount" />
        </p>

        @if ($goalName)
            <p class="mt-1 text-xs font-medium text-slate-500">{{ $goalName }}</p>
        @endif

        <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
            <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Saldo terbaru</p>
            <p class="mt-1 text-xl font-semibold text-navy-950"><x-money :value="$balance" /></p>
        </div>

        <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-slate-100" aria-hidden="true">
            <div class="success-countdown h-full rounded-full" style="animation-duration: {{ $duration }}ms"></div>
        </div>

        <button type="button" @click="dismiss()" class="btn btn-secondary mt-5 w-full">
            Tutup
        </button>
    </div>
</div>
