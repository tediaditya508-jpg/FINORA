@php
    $user = auth()->user();
    $initials = \Illuminate\Support\Str::of($user->name ?? 'FINORA')
        ->explode(' ')
        ->filter()
        ->take(2)
        ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
        ->implode('') ?: 'F';

    $primaryNav = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard', 'pattern' => 'dashboard'],
        ['label' => 'Tabungan', 'icon' => 'wallet', 'route' => 'savings-goals.index', 'pattern' => 'savings-goals.*'],
        ['label' => 'Transaksi', 'icon' => 'transactions', 'route' => 'transactions.index', 'pattern' => 'transactions.*'],
        ['label' => 'Laporan', 'icon' => 'report', 'route' => 'reports.index', 'pattern' => 'reports.*'],
    ];

    $accountNav = [
        ['label' => 'Profil & Pengaturan', 'icon' => 'user', 'route' => 'profile.edit', 'pattern' => 'profile.*'],
    ];
@endphp

<div class="flex h-full flex-col bg-gradient-to-b from-navy-950 via-navy-950 to-[#081322] text-slate-200">
    <div class="flex h-20 shrink-0 items-center justify-between px-5">
        <x-brand light />

        <button
            type="button"
            class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden"
            @click="sidebarOpen = false"
            aria-label="Tutup menu"
        >
            <x-icon name="close" class="h-5 w-5" />
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 pb-6" aria-label="Navigasi utama">
        <p class="px-3 pb-2 pt-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Menu Utama</p>

        <div class="space-y-1">
            @foreach ($primaryNav as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-item group {{ $active ? 'nav-item-active' : '' }}"
                    @if ($active) aria-current="page" @endif
                >
                    <x-icon
                        :name="$item['icon']"
                        class="h-[18px] w-[18px] {{ $active ? 'text-blue-400' : 'text-slate-400 transition group-hover:text-slate-200' }}"
                    />
                    <span>{{ $item['label'] }}</span>
                    @if ($active)
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                    @endif
                </a>
            @endforeach
        </div>

        <p class="px-3 pb-2 pt-7 text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Akun</p>

        <div class="space-y-1">
            @foreach ($accountNav as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-item group {{ $active ? 'nav-item-active' : '' }}"
                    @if ($active) aria-current="page" @endif
                >
                    <x-icon
                        :name="$item['icon']"
                        class="h-[18px] w-[18px] {{ $active ? 'text-blue-400' : 'text-slate-400 transition group-hover:text-slate-200' }}"
                    />
                    <span>{{ $item['label'] }}</span>
                    @if ($active)
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="mt-8 rounded-2xl border border-white/[0.07] bg-white/[0.03] p-4">
            <div class="flex items-center gap-2 text-blue-300">
                <x-icon name="shield" class="h-4 w-4" />
                <p class="text-xs font-semibold">Data Anda aman</p>
            </div>
            <p class="mt-2 text-[11px] leading-relaxed text-slate-400">
                Setiap target dan transaksi hanya dapat diakses oleh akun Anda.
            </p>
        </div>
    </nav>

    <div class="shrink-0 border-t border-white/[0.08] p-4">
        <div class="rounded-2xl bg-white/[0.04] p-3 ring-1 ring-white/[0.06]">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-cyan-400 text-sm font-bold text-white shadow-sm">
                    {{ $initials }}
                </span>

                <a href="{{ route('profile.edit') }}" class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ $user->email }}</p>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg p-2 text-slate-400 transition hover:bg-rose-500/15 hover:text-rose-300"
                        title="Keluar dari akun"
                        aria-label="Logout"
                    >
                        <x-icon name="logout" class="h-[18px] w-[18px]" />
                    </button>
                </form>
            </div>
        </div>

        <p class="mt-3 px-2 text-center text-[10px] tracking-wide text-slate-500">
            FINORA &middot; Your Savings, Your Future
        </p>
    </div>
</div>
