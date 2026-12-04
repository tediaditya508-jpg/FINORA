@props(['light' => false])

<a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="inline-flex items-center gap-3">
    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 via-teal-600 to-emerald-500 text-white shadow-lg shadow-teal-900/20 ring-1 ring-white/20 transition-transform duration-300 group-hover:scale-105">
        <x-icon name="wallet" class="h-5 w-5" />
    </span>
    <span class="leading-tight">
        <span class="block text-[17px] font-bold tracking-[0.22em] {{ $light ? 'text-white' : 'text-navy-950' }}">FINORA</span>
        <span class="block text-[9px] font-semibold uppercase tracking-[0.24em] {{ $light ? 'text-slate-400' : 'text-slate-500' }}">Personal Savings</span>
    </span>
</a>
