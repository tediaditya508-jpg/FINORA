@php
    $user = auth()->user();
    $initials = $user->initials;
    $avatarUrl = $user->avatar_url;
    $unreadCount = $unreadCount ?? $user->unreadNotifications()->count();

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

<div class="flex h-full flex-col bg-gradient-to-b from-navy-950 via-navy-950 to-[#081322] text-slate-200 shadow-2xl">
    <div class="bg-mesh-dark absolute inset-0 -z-10"></div>

    <!-- Header Sidebar dengan Animasi Logo & Tombol -->
    <div class="sidebar-header flex h-20 shrink-0 items-center justify-between px-4">
        <a href="{{ route('dashboard') }}" class="sidebar-brand flex shrink-0 items-center gap-3 group" title="FINORA">
            <span class="sidebar-brand-mark flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-teal-400 via-teal-600 to-emerald-500 text-white shadow-lg shadow-teal-900/40 ring-1 ring-white/20 transition-transform duration-300 group-hover:scale-105">
                <x-icon name="wallet" class="h-5 w-5 transition-transform duration-300 group-hover:rotate-12" />
            </span>
            <span class="sidebar-brand-text min-w-0 leading-tight transition-all duration-300">
                <span class="block text-[17px] font-bold tracking-[0.22em] text-white">FINORA</span>
                <span class="block text-[9px] font-semibold uppercase tracking-[0.24em] text-slate-400">Personal Savings</span>
            </span>
        </a>

        <div class="flex items-center gap-1">
            <!-- Tombol Close (Mobile) -->
            <button
                type="button"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl p-2 text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden"
                @click="sidebarOpen = false"
                aria-label="Tutup menu"
            >
                <x-icon name="close" class="h-5 w-5" />
            </button>

            <!-- Tombol Toggle Collapse (Desktop dengan efek hover memutar) -->
            <button
                type="button"
                data-sidebar-toggle
                class="sidebar-header-toggle hidden shrink-0 rounded-xl p-2 text-slate-400 transition-all duration-200 hover:scale-105 hover:bg-white/10 hover:text-white active:scale-95 lg:inline-flex lg:h-9 lg:w-9 lg:items-center lg:justify-center"
                title="Ciutkan atau lebarkan sidebar"
                aria-label="Ciutkan atau lebarkan sidebar"
                aria-pressed="false"
            >
                <x-icon name="panel-left" class="h-[18px] w-[18px] transition-transform duration-300" />
            </button>
        </div>
    </div>

    <!-- Navigasi Utama -->
    <nav class="flex-1 overflow-y-auto px-3 pb-6" aria-label="Navigasi utama">
        <p class="sidebar-label px-3 pt-2 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400 transition-opacity duration-200">Menu Utama</p>
        <div class="space-y-1">
            @foreach ($primaryNav as $item)
                @php
                    $isActive = request()->routeIs($item['patterns']);
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-item group relative {{ $isActive ? 'nav-item-active' : '' }}"
                    title="{{ $item['label'] }}"
                    @click="sidebarOpen = false"
                    @if ($isActive) aria-current="page" @endif
                >
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition-colors duration-200 {{ $isActive ? 'bg-teal-400/15 text-teal-300' : 'text-slate-400 group-hover:bg-white/10 group-hover:text-teal-200' }}">
                        <x-icon name="{{ $item['icon'] }}" class="h-5 w-5" />
                    </span>
                    <span class="sidebar-label truncate transition-all duration-200">{{ $item['label'] }}</span>
                    @if ($isActive)
                        <span class="sidebar-label absolute right-2 h-1.5 w-1.5 rounded-full bg-teal-300 shadow-[0_0_8px_rgba(45,212,191,0.8)]" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </div>

        <p class="sidebar-label mt-6 px-3 pt-2 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400 transition-opacity duration-200">Akun</p>
        <div class="space-y-1">
            @foreach ($accountNav as $item)
                @php
                    $isActive = request()->routeIs($item['patterns']);
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-item group relative {{ $isActive ? 'nav-item-active' : '' }}"
                    title="{{ $item['label'] }}"
                    @click="sidebarOpen = false"
                    @if ($isActive) aria-current="page" @endif
                >
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition-colors duration-200 {{ $isActive ? 'bg-teal-400/15 text-teal-300' : 'text-slate-400 group-hover:bg-white/10 group-hover:text-teal-200' }}">
                        <x-icon name="{{ $item['icon'] }}" class="h-5 w-5" />
                    </span>
                    <span class="sidebar-label truncate transition-all duration-200">{{ $item['label'] }}</span>
                    @if (isset($item['badge']) && $item['badge'] > 0)
                        <span class="sidebar-label ml-auto flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 text-[10px] font-bold text-white shadow-sm shadow-rose-500/50">
                            {{ $item['badge'] > 9 ? '9+' : $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        <!-- Kotak Informasi Keamanan -->
        <div class="sidebar-label mt-6 rounded-2xl border border-teal-400/15 bg-teal-400/10 p-3.5 text-xs text-teal-100 shadow-sm transition-all duration-300">
            <div class="flex items-start gap-3">
                <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-teal-300" />
                <div>
                    <p class="font-semibold text-white">Data Anda aman</p>
                    <p class="mt-1 text-[11px] leading-relaxed text-teal-100/80">Setiap target dan transaksi hanya dapat diakses oleh akun Anda.</p>
                </div>
            </div>
        </div>
    </nav>

    <!-- Footer Profil Pengguna -->
    <div class="shrink-0 border-t border-white/10 p-3 bg-navy-950/40 backdrop-blur-md">
        <div class="sidebar-footer-row flex items-center gap-3 rounded-2xl bg-white/[0.04] p-3 border border-white/5 transition-all duration-300">
            <a href="{{ route('profile.edit') }}" class="flex min-w-0 flex-1 items-center gap-3 group" title="Buka profil">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-teal-400 to-emerald-500 text-xs font-bold text-white ring-1 ring-white/20 transition-transform duration-300 group-hover:scale-105">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="" class="h-full w-full object-cover">
                    @else
                        {{ $initials }}
                    @endif
                </div>
                <div class="sidebar-footer-details min-w-0 flex-1 leading-snug transition-all duration-200">
                    <p class="truncate text-sm font-semibold text-white group-hover:text-teal-200 transition-colors">{{ $user->name }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-300 transition-all duration-200 hover:bg-rose-500/20 hover:border-rose-500/30 hover:text-rose-400 hover:scale-105"
                    title="Keluar"
                    aria-label="Keluar"
                >
                    <x-icon name="logout" class="h-4 w-4" />
                </button>
            </form>
        </div>

        <div class="sidebar-footer-details mt-3 text-center text-[10px] tracking-wide text-slate-500 transition-opacity duration-200">
            FINORA &middot; Your Savings, Your Future
        </div>
    </div>
</div>
