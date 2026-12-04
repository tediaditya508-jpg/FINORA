<x-guest-layout title="Daftar">
    <div class="animate-rise">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30">
            <x-icon name="user" class="h-5 w-5" />
        </span>

        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">Mulai perjalanan Anda</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-navy-950">Buat akun FINORA</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Akun baru Anda dimulai dengan satu tujuan kecil. Semakin kecil langkah awal, semakin mudah tercapai.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" class="mt-1.5 block w-full" type="text" name="name" :value="old('name')" placeholder="Nama Anda" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <div class="relative mt-1.5" x-data="{ show: false }">
                <x-text-input id="password" x-bind:type="show ? 'text' : 'password'" class="pl-10 pr-11 block w-full" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password" />
                <button type="button" x-on:click="show = ! show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-teal-600" aria-label="Tampilkan password">
                    <x-icon name="eye" x-show="!show" class="h-4 w-4" />
                    <x-icon name="eye-off" x-show="show" class="h-4 w-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi password" />
            <div class="relative mt-1.5" x-data="{ show: false }">
                <x-text-input id="password_confirmation" x-bind:type="show ? 'text' : 'password'" class="pl-10 pr-11 block w-full" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password" />
                <button type="button" x-on:click="show = ! show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-teal-600" aria-label="Tampilkan password">
                    <x-icon name="eye" x-show="!show" class="h-4 w-4" />
                    <x-icon name="eye-off" x-show="show" class="h-4 w-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-submit-button label="Daftar akun" loading="Membuat akun..." icon="user" class="btn btn-primary w-full" />

        <p class="text-center text-[11px] leading-relaxed text-slate-400">
            Dengan mendaftar, Anda menyetujui ketentuan penggunaan FINORA. Data tabungan Anda bersifat pribadi dan tidak dapat diakses oleh pengguna lain.
        </p>
    </form>
</x-guest-layout>
