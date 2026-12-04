<x-guest-layout title="Verifikasi Email">
    <div class="animate-rise">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30">
            <x-icon name="mail" class="h-5 w-5" />
        </span>

        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-teal-600">Verifikasi email</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-navy-950">Periksa kotak masuk Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Sebelum melanjutkan, verifikasi alamat email Anda melalui tautan yang baru kami kirimkan.
            Jika belum menerima email, kami dapat mengirim ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-6 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="btn btn-primary w-full">
                <x-icon name="mail" class="h-4 w-4" />
                Kirim ulang email verifikasi
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary w-full">
                <x-icon name="logout" class="h-4 w-4" />
                Keluar dari akun
            </button>
        </form>
    </div>
</x-guest-layout>
