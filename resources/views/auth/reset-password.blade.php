<x-guest-layout title="Reset Password">
    <div class="animate-rise">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30">
            <x-icon name="shield" class="h-5 w-5" />
        </span>

        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">Keamanan akun</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-navy-950">Buat password baru</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">Gunakan password yang kuat dan belum pernah digunakan sebelumnya.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password baru" />
            <div class="relative mt-1.5" x-data="{ show: false }">
                <x-text-input id="password" x-bind:type="show ? 'text' : 'password'" class="pl-10 pr-11 block w-full" name="password" required autocomplete="new-password" />
                <button type="button" x-on:click="show = ! show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-teal-600" aria-label="Tampilkan password">
                    <x-icon name="eye" x-show="!show" class="h-4 w-4" />
                    <x-icon name="eye-off" x-show="show" class="h-4 w-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi password baru" />
            <div class="relative mt-1.5" x-data="{ show: false }">
                <x-text-input id="password_confirmation" x-bind:type="show ? 'text' : 'password'" class="pl-10 pr-11 block w-full" name="password_confirmation" required autocomplete="new-password" />
                <button type="button" x-on:click="show = ! show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-teal-600" aria-label="Tampilkan password">
                    <x-icon name="eye" x-show="!show" class="h-4 w-4" />
                    <x-icon name="eye-off" x-show="show" class="h-4 w-4" />
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-submit-button label="Simpan password baru" loading="Menyimpan..." icon="lock" class="btn btn-primary w-full" />
    </form>
</x-guest-layout>
