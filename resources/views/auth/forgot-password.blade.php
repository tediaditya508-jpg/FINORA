<x-guest-layout title="Lupa Password">
    <div class="animate-rise">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30">
            <x-icon name="mail" class="h-5 w-5" />
        </span>

        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">Pemulihan akun</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-navy-950">Lupa password?</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Masukkan alamat email Anda. Kami akan mengirimkan tautan untuk membuat password baru.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-submit-button label="Kirim tautan reset" loading="Mengirim..." icon="mail" class="btn btn-primary w-full" />
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        <a href="{{ route('login') }}" class="font-semibold text-teal-600 transition hover:text-teal-800">Kembali ke halaman masuk</a>
    </p>
</x-guest-layout>
