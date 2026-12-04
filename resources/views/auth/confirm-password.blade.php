<x-guest-layout title="Konfirmasi Password">
    <div class="animate-rise">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30">
            <x-icon name="shield" class="h-5 w-5" />
        </span>

        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">Area aman</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-navy-950">Konfirmasi password</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Ini adalah area terproteksi. Masukkan password Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="current-password" autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="btn btn-primary w-full">
            <x-icon name="shield" class="h-4 w-4" />
            Konfirmasi
        </x-primary-button>
    </form>
</x-guest-layout>
