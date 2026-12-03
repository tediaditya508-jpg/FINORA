@php
    $user = auth()->user();
    $initials = $user->initials;
    $avatarUrl = $user->avatar_url;
    $unreadCount = $user->unreadNotifications()->count();

    $primaryNav = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard', 'patterns' => ['dashboard']],
        ['label' => 'Target Tabungan', 'icon' => 'target', 'route' => 'savings-goals.index', 'patterns' => ['savings-goals.*']],
        ['label' => 'Transaksi', 'icon' => 'plus', 'route' => 'transactions.create', 'patterns' => ['transactions.create']],
        ['label' => 'Riwayat Transaksi', 'icon' => 'transactions', 'route' => 'transactions.index', 'patterns' => ['transactions.index', 'transactions.show']],
        ['label' => 'Laporan', 'icon' => 'report', 'route' => 'reports.index', 'patterns' => ['reports.*']],
    ];

    $accountNav = [
        ['label' => 'Profil', 'icon' => 'user', 'route' => 'profile.edit', 'patterns' => ['profile.*'], 'badge' => null],
        ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'settings.edit', 'patterns' => ['settings.*'], 'badge' => null],
        ['label' => 'Notifikasi', 'icon' => 'bell', 'route' => 'notifications.index', 'patterns' => ['notifications.*'], 'badge' => $unreadCount],
    ];
@endphp

<div class="flex h-full flex-col bg-gradient-to-b from-navy-950 via-navy-950 to-[#081322] text-slate-200">
    <div class="flex h-20 shrink-0 items-center gap-2 px-4">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center gap-3" title="FINORA">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 via-blue-600 to-cyan-500 text-white shadow-lg shadow-blue-900/20 ring-1 ring-white/20">
                <x-icon name="wallet" class="h-5 w-5" />
            </span>
            <span class="sidebar-brand-text min-w-0 leading-tight">
                <span class="block text-[17px] font-bold tracking-[0.22em] text-white">FINORA</span>
                <span class="block text-[9px] font-semibold uppercase tracking-[0.24em] text-slate-400">Personal Savings</span>
            </span>
        </a>

        <button
            type="button"
            class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden"
            @click="sidebarOpen = false"
            aria-label="Tutup menu"
        >
            <x-icon name="close" class="h-5 w-5" />
        </button>

        <button
            type="button"
            data-sidebar-toggle
            class="hidden shrink-0 rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white lg:inline-flex"
            title="Ciutkan atau lebarkan sidebar"
            aria-label="Ciutkan atau lebarkan sidebar"
            aria-pressed="false"
        >
            <x-icon name="panel-left" class="h-[18px] w-[18px]" />
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 pb-6" aria-label="Navigasi utama">
        <p class="sidebar-section-title px-3 pb-2 pt-4 text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Menu Utama</p>

        <div class="space-y-1">
            @foreach ($primaryNav as $item)
                @php $active = request()->routeIs(...$item['patterns']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-item group {{ $active ? 'nav-item-active' : '' }}"
                    title="{{ $item['label'] }}"
                    @if ($active) aria-current="page" @endif
                >
                    <x-icon
                        :name="$item['icon']"
                        class="h-[18px] w-[18px] shrink-0 {{ $active ? 'text-blue-400' : 'text-slate-400 transition group-hover:text-slate-200' }}"
                    />
                    <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                    @if ($active)
                        <span class="sidebar-label ml-auto h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                    @endif
                </a>
            @endforeach
        </div>

        <p class="sidebar-section-title px-3 pb-2 pt-7 text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-500">Akun</p>

        <div class="space-y-1">
            @foreach ($accountNav as $item)
                @php $active = request()->routeIs(...$item['patterns']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-item group {{ $active ? 'nav-item-active' : '' }}"
                    title="{{ $item['label'] }}"
                    @if ($active) aria-current="page" @endif
                >
                    <span class="relative shrink-0">
                        <x-icon
                            :name="$item['icon']"
                            class="h-[18px] w-[18px] {{ $active ? 'text-blue-400' : 'text-slate-400 transition group-hover:text-slate-200' }}"
                        />
                        @if (($item['badge'] ?? 0) > 0)
                            <span class="absolute -right-2 -top-2 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[9px] font-bold text-white">
                                {{ $item['badge'] > 9 ? '9+' : $item['badge'] }}
                            </span>
                        @endif
                    </span>
                    <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                    @if (($item['badge'] ?? 0) > 0)
                        <span class="sidebar-label ml-auto rounded-full bg-rose-500/20 px-2 py-0.5 text-[10px] font-semibold text-rose-300">
                            {{ $item['badge'] > 9 ? '9+' : $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="sidebar-collapse-text mt-8 rounded-2xl border border-white/[0.07] bg-white/[0.03] p-4">
            <div class="flex items-center gap-2 text-blue-300">
                <x-icon name="shield" class="h-4 w-4" />
                <p class="text-xs font-semibold">Data Anda aman</p>
            </div>
            <p class="mt-2 text-[11px] leading-relaxed text-slate-400">
                Setiap target dan transaksi hanya dapat diakses oleh akun Anda.
            </p>
        </div>
    </nav>

    <div class="shrink-0 border-t border-white/[0.08] p-3">
        <div class="rounded-2xl bg-white/[0.04] p-2.5 ring-1 ring-white/[0.06]">
            <div class="sidebar-footer-row flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-blue-500 to-cyan-400 text-sm font-bold text-white shadow-sm">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="" class="h-full w-full object-cover">
                    @else
                        {{ $initials }}
                    @endif
                </span>

                <div class="sidebar-footer-details min-w-0 flex-1">
                    <a href="{{ route('profile.edit') }}" class="block">
                        <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                        <p class="truncate text-[11px] text-slate-400">{{ $user->email }}</p>
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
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

        <p class="sidebar-footer-details mt-3 px-2 text-center text-[10px] tracking-wide text-slate-500">
            FINORA &middot; Your Savings, Your Future
        </p>
    </div>
</div>
