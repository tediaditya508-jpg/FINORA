<x-app-layout title="Profil">
    <x-page-header
        title="Profil & Pengaturan"
        subtitle="Kelola identitas akun, keamanan, dan preferensi Anda."
    >
        <x-slot name="actions">
            <a href="{{ route('settings.edit') }}" class="btn btn-secondary">
                <x-icon name="settings" class="h-4 w-4 text-teal-600" />
                Buka Pengaturan
            </a>
        </x-slot>
    </x-page-header>

    @php
        $initials = $user->initials;
    @endphp

    <div class="grid gap-5 lg:grid-cols-3">
        <aside class="space-y-5">
            <div class="card overflow-hidden">
                <div class="h-24 bg-gradient-to-br from-navy-950 via-navy-900 to-teal-900"></div>
                <div class="px-5 pb-5">
                    <div class="-mt-9 flex h-[72px] w-[72px] items-center justify-center overflow-hidden rounded-2xl border-4 border-white bg-gradient-to-br from-teal-500 to-emerald-400 text-xl font-bold text-white shadow-md">
                        @if ($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            {{ $initials }}
                        @endif
                    </div>

                    <h2 class="mt-3 truncate text-lg font-semibold text-navy-950">{{ $user->name }}</h2>
                    <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>

                    <p class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600">
                        <x-icon name="calendar" class="h-3 w-3" />
                        Bergabung {{ $user->created_at->locale('id')->translatedFormat('F Y') }}
                    </p>
                </div>

                <div class="grid grid-cols-3 divide-x divide-slate-100 border-t border-slate-100">
                    <div class="px-3 py-4 text-center">
                        <p class="text-sm font-semibold text-navy-950">{{ $totalGoals }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-400">Target</p>
                    </div>
                    <div class="px-3 py-4 text-center">
                        <p class="text-sm font-semibold text-navy-950">{{ $totalTransactions }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-400">Transaksi</p>
                    </div>
                    <div class="px-3 py-4 text-center">
                        <p class="truncate text-sm font-semibold text-navy-950"><x-money :value="$totalBalance" /></p>
                        <p class="mt-0.5 text-[10px] text-slate-400">Saldo</p>
                    </div>
                </div>
            </div>

            <div class="card card-body">
                <div class="flex items-center gap-2 text-slate-700">
                    <x-icon name="shield" class="h-4 w-4 text-teal-600" />
                    <h3 class="text-sm font-semibold">Keamanan akun</h3>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Gunakan password yang kuat dan unik. Perubahan email akan memerlukan verifikasi ulang.
                </p>
                <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-xs">
                    <p class="flex items-center gap-2 text-slate-600">
                        <x-icon name="check-circle" class="h-3.5 w-3.5 text-emerald-500" />
                        Sesi dilindungi CSRF
                    </p>
                    <p class="flex items-center gap-2 text-slate-600">
                        <x-icon name="check-circle" class="h-3.5 w-3.5 text-emerald-500" />
                        Password terenkripsi
                    </p>
                    <p class="flex items-center gap-2 text-slate-600">
                        <x-icon name="check-circle" class="h-3.5 w-3.5 text-emerald-500" />
                        Data terisolasi per akun
                    </p>
                </div>
            </div>
        </aside>

        <div class="space-y-5 lg:col-span-2">
            <div class="card card-body">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="card card-body">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-2xl border border-rose-200/70 bg-white p-5 shadow-soft sm:p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
