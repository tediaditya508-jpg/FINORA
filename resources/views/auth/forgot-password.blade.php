<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">Pemulihan akun</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-navy-950">Lupa password?</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Masukkan alamat email Anda. Kami akan mengirimkan tautan untuk membuat password baru.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full">
            <x-icon name="mail" class="h-4 w-4" />
            Kirim tautan reset
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        <a href="{{ route('login') }}" class="font-semibold text-blue-600 transition hover:text-blue-800">Kembali ke halaman masuk</a>
    </p>
</x-guest-layout>
