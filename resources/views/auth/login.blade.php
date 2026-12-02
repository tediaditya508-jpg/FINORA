<x-guest-layout>
    <div class="mb-7">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">Selamat datang kembali</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-navy-950">Masuk ke akun Anda</h1>
        <p class="mt-2 text-sm text-slate-500">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 transition hover:text-blue-800">Daftar sekarang</a>
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-blue-600 transition hover:text-blue-800" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" placeholder="Masukkan password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
            <span class="text-sm text-slate-600">Ingat saya di perangkat ini</span>
        </label>

        <x-primary-button class="w-full">
            <x-icon name="lock" class="h-4 w-4" />
            Masuk
        </x-primary-button>
    </form>

    <div class="mt-6 rounded-xl bg-slate-50 px-4 py-3 text-center text-[11px] leading-relaxed text-slate-500">
        Dengan masuk, Anda mengakses data tabungan pribadi yang terlindungi.
    </div>
</x-guest-layout>
