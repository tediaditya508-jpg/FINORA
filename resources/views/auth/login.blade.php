<x-guest-layout title="Masuk">
    <div class="animate-rise">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30">
            <x-icon name="lock" class="h-5 w-5" />
        </span>

        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">Selamat datang kembali</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-navy-950">Masuk ke akun Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Kelola tabungan dan target tujuan finansial Anda dengan aman.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat email" />
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="mail" class="h-4 w-4" />
                </span>
                <x-text-input id="email" class="pl-10 block w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-teal-600 transition hover:text-teal-800" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <div class="relative mt-1.5" x-data="{ show: false }">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="lock" class="h-4 w-4" />
                </span>
                <x-text-input id="password" x-bind:type="show ? 'text' : 'password'" class="pl-10 pr-11 block w-full" name="password" placeholder="Masukkan password" required autocomplete="current-password" />
                <button type="button" x-on:click="show = ! show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-teal-600" aria-label="Tampilkan password">
                    <x-icon name="eye" x-show="!show" class="h-4 w-4" />
                    <x-icon name="eye-off" x-show="show" class="h-4 w-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-teal-600 shadow-sm focus:ring-teal-500" name="remember">
            <span class="text-sm text-slate-600">Ingat saya di perangkat ini</span>
        </label>

        <x-submit-button label="Masuk" loading="Memproses..." icon="lock" class="btn btn-primary w-full" />

        <div class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
            <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-teal-600" />
            <p class="text-[11px] leading-relaxed text-slate-500">
                Password Anda dienkripsi dengan hashing bcrypt. Kami tidak menyimpan data transaksi Anda dalam bentuk teks.
            </p>
        </div>
    </form>

    <div class="mt-6 rounded-xl bg-slate-50 px-4 py-3 text-center text-[11px] leading-relaxed text-slate-500">
        Dengan masuk, Anda mengakses data tabungan pribadi yang terlindungi.
    </div>
</x-guest-layout>
