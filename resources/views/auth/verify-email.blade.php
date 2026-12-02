<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">Verifikasi email</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-navy-950">Periksa kotak masuk Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Sebelum melanjutkan, verifikasi alamat email Anda melalui tautan yang baru kami kirimkan.
            Jika belum menerima email, kami dapat mengirim ulang.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">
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
