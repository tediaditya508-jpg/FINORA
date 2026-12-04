<x-app-layout title="Dashboard">
    <x-page-header
        title="Dashboard"
        subtitle="Ringkasan kondisi tabungan dan aktivitas terbaru Anda."
    >
        <x-slot name="actions">
            <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-secondary">
                <x-icon name="deposit" class="h-4 w-4 text-emerald-600" />
                Catat Setoran
            </a>
            <a href="{{ route('savings-goals.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Target
            </a>
        </x-slot>
    </x-page-header>

    <div x-data="dashboardLoader">
    @php
        $currentMonth = collect($monthlyChart)->last();
    @endphp

    <!-- Greeting -->
    <section class="animate-pop relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-teal-900 p-6 text-white shadow-card sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-teal-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-emerald-300/10 blur-3xl"></div>

        <div class="relative grid gap-7 lg:grid-cols-[1.35fr_1fr] lg:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-teal-300">FINORA PERSONAL SAVINGS</p>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $greeting }}, {{ $user->name }}</h2>
                <p class="mt-2 text-sm text-slate-300">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }} &middot; Mari lanjutkan perjalanan finansial Anda hari ini.
                </p>

                <div class="mt-6 flex flex-wrap gap-2.5">
                    <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-sm bg-white/10 text-white ring-1 ring-inset ring-white/15 transition hover:-translate-y-0.5 hover:bg-white/15">
                        <x-icon name="deposit" class="h-4 w-4" />
                        Setoran baru
                    </a>
                    <a href="{{ route('transactions.create', ['type' => 'withdrawal']) }}" class="btn btn-sm bg-white/10 text-white ring-1 ring-inset ring-white/15 transition hover:-translate-y-0.5 hover:bg-white/15">
                        <x-icon name="withdraw" class="h-4 w-4" />
                        Penarikan
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-sm bg-white/10 text-white ring-1 ring-inset ring-white/15 transition hover:-translate-y-0.5 hover:bg-white/15">
                        <x-icon name="report" class="h-4 w-4" />
                        Lihat laporan
                    </a>
                </div>
            </div>

            <div class="relative rounded-2xl border border-white/10 bg-white/[0.06] p-5 backdrop-blur-sm">
                <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl border border-white/10 bg-white/[0.06] p-5" aria-hidden="true">
                    <div class="flex items-start justify-between gap-3">
                        <div class="space-y-2">
                            <div class="skeleton-on-dark h-3 w-28 rounded-full"></div>
                            <div class="skeleton-on-dark h-8 w-36 rounded-lg"></div>
                        </div>
                        <div class="skeleton-on-dark h-10 w-10 rounded-xl"></div>
                    </div>
                    <div class="mt-5 flex items-center justify-between">
                        <div class="skeleton-on-dark h-3 w-32 rounded-full"></div>
                        <div class="skeleton-on-dark h-3 w-10 rounded-full"></div>
                    </div>
                    <div class="skeleton-on-dark mt-2 h-2 w-full rounded-full"></div>
                    <div class="skeleton-on-dark mt-3 h-3 w-3/4 rounded-full"></div>
                </div>

                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-teal-200">Saldo keseluruhan</p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight">
                            <x-count-up :value="$totalSavings" :duration="1100" />
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-teal-200 ring-1 ring-white/10">
                        <x-icon name="wallet" class="h-5 w-5" />
                    </span>
                </div>

                <div class="mt-5 flex items-center justify-between text-xs text-teal-100">
                    <span>Progres terhadap total target</span>
                    <span class="font-semibold text-white">{{ number_format($overallProgress, 1, ',', '.') }}%</span>
                </div>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-valuenow="{{ $overallProgress }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-fill h-full rounded-full bg-gradient-to-r from-teal-300 to-emerald-400" style="width: {{ $overallProgress }}%"></div>
                </div>

                <p class="mt-3 text-[11px] text-slate-300">
                    {{ $completedGoals }} dari {{ $totalGoals }} target sudah tercapai.
                    @if ($cancelledGoals > 0)
                        {{ $cancelledGoals }} target dibatalkan.
                    @endif
                </p>
            </div>
        </div>
    </section>

    <!-- Quick actions -->
    <section class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
        <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="card group card-hover flex items-center gap-3.5 p-4 transition duration-200">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100 transition duration-200 group-hover:bg-emerald-500 group-hover:text-white group-hover:shadow-lg group-hover:shadow-emerald-500/30">
                <x-icon name="deposit" class="h-5 w-5" />
            </span>
            <span class="min-w-0">
                <span class="block text-sm font-semibold text-navy-950">Catat Setoran</span>
                <span class="mt-0.5 block text-[11px] text-slate-500">Tambah dana baru</span>
            </span>
            <x-icon name="chevron-right" class="ml-auto h-4 w-4 shrink-0 text-slate-300 transition duration-200 group-hover:translate-x-0.5 group-hover:text-teal-600" />
        </a>

        <a href="{{ route('transactions.create', ['type' => 'withdrawal']) }}" class="card group card-hover flex items-center gap-3.5 p-4 transition duration-200">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100 transition duration-200 group-hover:bg-amber-500 group-hover:text-white group-hover:shadow-lg group-hover:shadow-amber-500/30">
                <x-icon name="withdraw" class="h-5 w-5" />
            </span>
            <span class="min-w-0">
                <span class="block text-sm font-semibold text-navy-950">Catat Penarikan</span>
                <span class="mt-0.5 block text-[11px] text-slate-500">Kontrol saldo aman</span>
            </span>
            <x-icon name="chevron-right" class="ml-auto h-4 w-4 shrink-0 text-slate-300 transition duration-200 group-hover:translate-x-0.5 group-hover:text-amber-600" />
        </a>

        <a href="{{ route('savings-goals.create') }}" class="card group card-hover flex items-center gap-3.5 p-4 transition duration-200">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600 ring-1 ring-teal-100 transition duration-200 group-hover:bg-teal-500 group-hover:text-white group-hover:shadow-lg group-hover:shadow-teal-500/30">
                <x-icon name="plus" class="h-5 w-5" />
            </span>
            <span class="min-w-0">
                <span class="block text-sm font-semibold text-navy-950">Tambah Target</span>
                <span class="mt-0.5 block text-[11px] text-slate-500">Rencanakan tujuan</span>
            </span>
            <x-icon name="chevron-right" class="ml-auto h-4 w-4 shrink-0 text-slate-300 transition duration-200 group-hover:translate-x-0.5 group-hover:text-teal-600" />
        </a>

        <a href="{{ route('reports.index') }}" class="card group card-hover flex items-center gap-3.5 p-4 transition duration-200">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-navy-900/5 text-navy-800 ring-1 ring-navy-900/10 transition duration-200 group-hover:bg-navy-900 group-hover:text-white group-hover:shadow-lg group-hover:shadow-navy-900/30">
                <x-icon name="report" class="h-5 w-5" />
            </span>
            <span class="min-w-0">
                <span class="block text-sm font-semibold text-navy-950">Lihat Laporan</span>
                <span class="mt-0.5 block text-[11px] text-slate-500">Grafik perkembangan</span>
            </span>
            <x-icon name="chevron-right" class="ml-auto h-4 w-4 shrink-0 text-slate-300 transition duration-200 group-hover:translate-x-0.5 group-hover:text-teal-600" />
        </a>
    </section>

    <!-- Savings growth + period filter -->
    <section class="card mt-6 animate-rise stagger-1">
        <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="section-title">Perkembangan Tabungan</h3>
                    <p class="section-subtitle">Saldo berjalan pada {{ $periodLabel }}.</p>
                </div>

                <nav class="flex flex-wrap gap-1.5" aria-label="Filter periode dashboard">
                    @foreach ([
                        '7d' => '7 hari',
                        '30d' => '30 hari',
                        '3m' => '3 bulan',
                        '1y' => '1 tahun',
                    ] as $value => $label)
                        <a
                            href="{{ route('dashboard', ['period' => $value]) }}"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $period === $value ? 'bg-navy-900 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-teal-200 hover:bg-teal-50/50 hover:text-teal-700' }}"
                            @if ($period === $value) aria-current="page" @endif
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                <div class="flex items-center justify-between gap-3 rounded-xl bg-emerald-50/60 px-3.5 py-2.5">
                    <span class="flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                        <x-icon name="deposit" class="h-3.5 w-3.5" />
                        Masuk
                    </span>
                    <span class="text-xs font-semibold text-emerald-700"><x-money :value="$periodDeposits" /></span>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-xl bg-amber-50/60 px-3.5 py-2.5">
                    <span class="flex items-center gap-1.5 text-xs font-medium text-amber-700">
                        <x-icon name="withdraw" class="h-3.5 w-3.5" />
                        Keluar
                    </span>
                    <span class="text-xs font-semibold text-amber-700"><x-money :value="$periodWithdrawals" /></span>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-xl bg-teal-50/60 px-3.5 py-2.5">
                    <span class="flex items-center gap-1.5 text-xs font-medium text-teal-700">
                        <x-icon name="transactions" class="h-3.5 w-3.5" />
                        {{ $periodCount }} transaksi
                    </span>
                    <span class="text-xs font-semibold {{ $periodNet >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                        {{ $periodNet >= 0 ? '+' : '−' }}<x-money :value="abs($periodNet)" />
                    </span>
                </div>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            @if ($periodCount > 0 || $totalSavings != 0)
                @php
                    $chartWidth = 700;
                    $chartHeight = 220;
                    $paddingX = 16;
                    $paddingTop = 18;
                    $paddingBottom = 26;
                    $pointCount = count($periodChart);
                    $range = max(1, (float) $growthMax - (float) $growthMin);
                    $zeroY = $paddingTop + (($growthMax - 0) / $range) * ($chartHeight - $paddingTop - $paddingBottom);
                    $zeroY = min($chartHeight - $paddingBottom, max($paddingTop, $zeroY));
                    $points = [];
                    $dots = [];

                    foreach ($periodChart as $index => $bucket) {
                        $x = $pointCount > 1
                            ? $paddingX + ($index * (($chartWidth - ($paddingX * 2)) / ($pointCount - 1)))
                            : $chartWidth / 2;
                        $y = $paddingTop + (($growthMax - (float) $bucket['balance']) / $range) * ($chartHeight - $paddingTop - $paddingBottom);
                        $points[] = round($x, 1).','.round($y, 1);
                        $dots[] = ['x' => round($x, 1), 'y' => round($y, 1), 'data' => $bucket];

                        if ($index % ($pointCount > 7 ? (int) ceil($pointCount / 6) : 1) === 0 || $index === $pointCount - 1) {
                            $dots[array_key_last($dots)]['label'] = true;
                        }
                    }

                    $polyline = implode(' ', $points);
                    $area = $paddingX.','.$zeroY.' '.$polyline.' '.($chartWidth - $paddingX).','.$zeroY;
                @endphp

                <div class="relative">
                    <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="h-auto w-full" role="img" aria-label="Grafik perkembangan saldo tabungan {{ $periodLabel }}">
                        <defs>
                            <linearGradient id="dashboard-growth-area" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#0d9488" stop-opacity="0.22" />
                                <stop offset="100%" stop-color="#0d9488" stop-opacity="0.01" />
                            </linearGradient>
                        </defs>

                        @for ($grid = 0; $grid <= 3; $grid++)
                            @php $gridY = $paddingTop + (($chartHeight - $paddingTop - $paddingBottom) / 3) * $grid; @endphp
                            <line x1="{{ $paddingX }}" y1="{{ $gridY }}" x2="{{ $chartWidth - $paddingX }}" y2="{{ $gridY }}" stroke="#e2e8f0" stroke-width="1" stroke-dasharray="4 4" />
                        @endfor

                        <line x1="{{ $paddingX }}" y1="{{ $zeroY }}" x2="{{ $chartWidth - $paddingX }}" y2="{{ $zeroY }}" stroke="#cbd5e1" stroke-width="1" />

                        <polygon points="{{ $area }}" fill="url(#dashboard-growth-area)" />
                        <polyline
                            points="{{ $polyline }}"
                            fill="none"
                            stroke="#0d9488"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="chart-line"
                        />

                        @foreach ($dots as $dot)
                            <circle cx="{{ $dot['x'] }}" cy="{{ $dot['y'] }}" r="4" fill="#ffffff" stroke="#0d9488" stroke-width="2">
                                <title>{{ $dot['data']['full_label'] }} — Saldo: {{ \App\Support\Currency::format($dot['data']['balance']) }}</title>
                            </circle>

                            @if (! empty($dot['label']))
                                <text x="{{ $dot['x'] }}" y="{{ $chartHeight - 6 }}" text-anchor="middle" font-size="10" fill="#94a3b8">
                                    {{ $dot['data']['label'] }}
                                </text>
                            @endif
                        @endforeach
                    </svg>
                </div>

                <p class="mt-2 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[11px] text-slate-400">
                    <span>Periode {{ $periodStart->locale('id')->translatedFormat('d M Y') }} – {{ now()->locale('id')->translatedFormat('d M Y') }}</span>
                    <span>Saldo saat ini <span class="font-semibold text-slate-600"><x-money :value="$totalSavings" /></span></span>
                </p>
            @else
                <x-empty-state
                    icon="trending-up"
                    title="Belum ada perkembangan tabungan"
                    description="Catat setoran pertama Anda untuk mulai melihat grafik saldo berjalan."
                >
                    <x-slot name="action">
                        <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-primary btn-sm">
                            <x-icon name="plus" class="h-4 w-4" />
                            Catat setoran
                        </a>
                    </x-slot>
                </x-empty-state>
            @endif
        </div>
    </section>

    <!-- Statistics -->
    <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="relative">
            <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm" aria-hidden="true">
                <div class="flex items-start justify-between gap-3">
                    <div class="skeleton h-3.5 w-28 rounded-full"></div>
                    <div class="skeleton h-9 w-9 rounded-xl"></div>
                </div>
                <div class="skeleton mt-4 h-6 w-32 rounded-lg"></div>
                <div class="skeleton mt-3 h-2.5 w-40 rounded-full"></div>
            </div>
            <x-stat-card
                label="Total Saldo Tabungan"
                :value="\App\Support\Currency::format($totalSavings)"
                :count="$totalSavings"
                icon="wallet"
                tone="navy"
                hint="Setoran dikurangi penarikan"
                class="animate-rise stagger-1"
            />
        </div>
        <div class="relative">
            <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm" aria-hidden="true">
                <div class="flex items-start justify-between gap-3">
                    <div class="skeleton h-3.5 w-24 rounded-full"></div>
                    <div class="skeleton h-9 w-9 rounded-xl"></div>
                </div>
                <div class="skeleton mt-4 h-6 w-24 rounded-lg"></div>
                <div class="skeleton mt-3 h-2.5 w-36 rounded-full"></div>
            </div>
            <x-stat-card
                label="Target Aktif"
                :value="$activeGoals.' target'"
                icon="target"
                tone="teal"
                :hint="$completedGoals.' tercapai · '.$cancelledGoals.' dibatalkan'"
                class="animate-rise stagger-2"
            />
        </div>
        <div class="relative">
            <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm" aria-hidden="true">
                <div class="flex items-start justify-between gap-3">
                    <div class="skeleton h-3.5 w-32 rounded-full"></div>
                    <div class="skeleton h-9 w-9 rounded-xl"></div>
                </div>
                <div class="skeleton mt-4 h-6 w-36 rounded-lg"></div>
                <div class="skeleton mt-3 h-2.5 w-32 rounded-full"></div>
            </div>
            <x-stat-card
                label="Total Uang Masuk"
                :value="\App\Support\Currency::format($totalDeposits)"
                :count="$totalDeposits"
                icon="deposit"
                tone="emerald"
                hint="Akumulasi seluruh setoran"
                class="animate-rise stagger-3"
            />
        </div>
        <div class="relative">
            <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm" aria-hidden="true">
                <div class="flex items-start justify-between gap-3">
                    <div class="skeleton h-3.5 w-32 rounded-full"></div>
                    <div class="skeleton h-9 w-9 rounded-xl"></div>
                </div>
                <div class="skeleton mt-4 h-6 w-36 rounded-lg"></div>
                <div class="skeleton mt-3 h-2.5 w-32 rounded-full"></div>
            </div>
            <x-stat-card
                label="Total Uang Keluar"
                :value="\App\Support\Currency::format($totalWithdrawals)"
                :count="$totalWithdrawals"
                icon="withdraw"
                tone="amber"
                hint="Akumulasi seluruh penarikan"
                class="animate-rise stagger-4"
            />
        </div>
    </section>

    <!-- Income / expense chart -->
    <section class="card relative mt-6 animate-rise stagger-2">
        <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl bg-white p-5 sm:p-6" aria-hidden="true">
            <div class="flex flex-col gap-3 border-b border-slate-100 pb-5 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-2">
                    <div class="skeleton h-4 w-56 rounded-full"></div>
                    <div class="skeleton h-3 w-72 max-w-full rounded-full"></div>
                </div>
                <div class="flex gap-4">
                    <div class="skeleton h-3 w-20 rounded-full"></div>
                    <div class="skeleton h-3 w-20 rounded-full"></div>
                </div>
            </div>
            <div class="flex h-52 items-end gap-3 pt-6 sm:gap-5">
                <div class="skeleton flex-1 rounded-t-lg" style="height: 34%"></div>
                <div class="skeleton flex-1 rounded-t-lg" style="height: 62%"></div>
                <div class="skeleton flex-1 rounded-t-lg" style="height: 46%"></div>
                <div class="skeleton flex-1 rounded-t-lg" style="height: 78%"></div>
                <div class="skeleton flex-1 rounded-t-lg" style="height: 56%"></div>
                <div class="skeleton flex-1 rounded-t-lg" style="height: 88%"></div>
            </div>
            <div class="mt-4 flex justify-between border-t border-slate-100 pt-4">
                <div class="skeleton h-3 w-32 rounded-full"></div>
                <div class="skeleton h-3 w-32 rounded-full"></div>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
            <div>
                <h3 class="section-title">Grafik Pemasukan &amp; Pengeluaran</h3>
                <p class="section-subtitle">Enam bulan terakhir, dihitung langsung dari riwayat transaksi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Uang masuk</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span> Uang keluar</span>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            @if (collect($monthlyChart)->sum('deposit') > 0 || collect($monthlyChart)->sum('withdrawal') > 0)
                <div class="overflow-x-auto pb-2">
                    <div class="flex min-w-[430px] items-end gap-2 sm:gap-4">
                        @foreach ($monthlyChart as $month)
                            @php
                                $depositHeight = $month['deposit'] > 0 ? max(3, ($month['deposit'] / $chartMax) * 100) : 0;
                                $withdrawalHeight = $month['withdrawal'] > 0 ? max(3, ($month['withdrawal'] / $chartMax) * 100) : 0;
                            @endphp
                            <div class="flex min-w-[42px] flex-1 flex-col items-center gap-2">
                                <div class="flex h-44 w-full items-end justify-center gap-1.5" title="{{ $month['full_label'] }}">
                                    <div
                                        class="chart-bar w-[38%] rounded-t-md bg-gradient-to-t from-emerald-600 to-teal-500 transition hover:from-emerald-700 hover:to-teal-600"
                                        style="height: {{ $depositHeight }}%; animation-delay: {{ $loop->index * 50 }}ms"
                                        title="{{ $month['full_label'] }} — Uang masuk: {{ \App\Support\Currency::format($month['deposit']) }}"
                                    ></div>
                                    <div
                                        class="chart-bar w-[38%] rounded-t-md bg-gradient-to-t from-amber-500 to-amber-300 transition hover:from-amber-600 hover:to-amber-400"
                                        style="height: {{ $withdrawalHeight }}%; animation-delay: {{ $loop->index * 50 + 30 }}ms"
                                        title="{{ $month['full_label'] }} — Uang keluar: {{ \App\Support\Currency::format($month['withdrawal']) }}"
                                    ></div>
                                </div>
                                <span class="whitespace-nowrap text-[10px] font-medium {{ $loop->last ? 'text-teal-700' : 'text-slate-400' }}">{{ $month['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($currentMonth)
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500">
                        <span>Bulan ini: masuk <span class="font-semibold text-emerald-600"><x-money :value="$currentMonth['deposit']" /></span></span>
                        <span>keluar <span class="font-semibold text-amber-600"><x-money :value="$currentMonth['withdrawal']" /></span></span>
                    </div>
                @endif
            @else
                <x-empty-state
                    icon="report"
                    title="Grafik belum tersedia"
                    description="Catat setoran atau penarikan pertama Anda untuk melihat grafik pemasukan dan pengeluaran."
                >
                    <x-slot name="action">
                        <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-primary btn-sm">
                            <x-icon name="plus" class="h-4 w-4" />
                            Catat transaksi
                        </a>
                    </x-slot>
                </x-empty-state>
            @endif
        </div>
    </section>

    <!-- Goals and recent transactions -->
    <section class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="card relative xl:col-span-2 animate-rise stagger-3">
            <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl bg-white p-5 sm:p-6" aria-hidden="true">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-2">
                        <div class="skeleton h-4 w-44 rounded-full"></div>
                        <div class="skeleton h-3 w-56 max-w-full rounded-full"></div>
                    </div>
                    <div class="skeleton h-3.5 w-16 rounded-full"></div>
                </div>
                <div class="mt-6 space-y-3">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="rounded-xl border border-slate-200/80 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex min-w-0 flex-1 items-start gap-3">
                                    <div class="skeleton h-10 w-10 shrink-0 rounded-xl"></div>
                                    <div class="min-w-0 flex-1 space-y-2">
                                        <div class="skeleton h-3.5 w-32 max-w-full rounded-full"></div>
                                        <div class="skeleton h-2.5 w-24 rounded-full"></div>
                                    </div>
                                </div>
                                <div class="skeleton h-3.5 w-10 rounded-full"></div>
                            </div>
                            <div class="skeleton mt-3 h-2 w-full rounded-full"></div>
                            <div class="mt-3 flex justify-between">
                                <div class="skeleton h-2.5 w-24 rounded-full"></div>
                                <div class="skeleton h-2.5 w-24 rounded-full"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6">
                <div>
                    <h3 class="section-title">Target Tabungan Terbaru</h3>
                    <p class="section-subtitle">Pantau kemajuan tujuan finansial Anda.</p>
                </div>
                <a href="{{ route('savings-goals.index') }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-teal-600 transition hover:text-teal-800">
                    Lihat semua
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="p-5 sm:p-6">
                @forelse ($recentGoals as $goal)
                    <a
                        href="{{ route('savings-goals.show', $goal) }}"
                        class="group block rounded-xl border border-slate-200/80 p-4 transition duration-150 hover:-translate-y-0.5 hover:border-teal-200 hover:bg-teal-50/30 hover:shadow-sm {{ $loop->last ? '' : 'mb-3' }}"
                    >
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-teal-50 text-teal-600 ring-1 ring-teal-100">
                                    @if ($goal->image_url)
                                        <img src="{{ $goal->image_url }}" alt="" class="h-full w-full object-cover">
                                    @else
                                        <x-icon :name="$goal->icon_name" class="h-5 w-5" />
                                    @endif
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h4 class="truncate text-sm font-semibold text-navy-950 group-hover:text-teal-700">{{ $goal->name }}</h4>
                                        <x-status-badge :status="$goal->display_status" />
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500">
                                        @if ($goal->target_date)
                                            Target {{ $goal->target_date->locale('id')->translatedFormat('d M Y') }}
                                        @else
                                            Tanpa batas tanggal
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <p class="shrink-0 text-sm font-semibold text-navy-950">{{ number_format($goal->progress_percentage, 1, ',', '.') }}%</p>
                        </div>

                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="progress-fill h-full rounded-full {{ $goal->display_status === 'completed' ? 'bg-emerald-500' : ($goal->display_status === 'overdue' ? 'bg-rose-500' : 'bg-gradient-to-r from-teal-600 to-emerald-500') }}"
                                style="width: {{ $goal->progress_percentage }}%"
                            ></div>
                        </div>

                        <div class="mt-2 flex flex-col gap-1 text-xs text-slate-500 sm:flex-row sm:justify-between">
                            <span>Terkumpul <span class="font-medium text-slate-700"><x-money :value="$goal->balance" /></span></span>
                            <span>Target <span class="font-medium text-slate-700"><x-money :value="$goal->target_amount" /></span></span>
                        </div>
                    </a>
                @empty
                    <x-empty-state
                        icon="target"
                        title="Belum ada target tabungan"
                        description="Buat target pertama Anda untuk mulai merencanakan masa depan finansial."
                    >
                        <x-slot name="action">
                            <a href="{{ route('savings-goals.create') }}" class="btn btn-primary btn-sm">
                                <x-icon name="plus" class="h-4 w-4" />
                                Buat target pertama
                            </a>
                        </x-slot>
                    </x-empty-state>
                @endforelse
            </div>
        </div>

        <div class="card relative animate-rise stagger-4">
            <div x-show="!ready" x-cloak class="absolute inset-0 z-10 rounded-2xl bg-white p-5" aria-hidden="true">
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-2">
                        <div class="skeleton h-4 w-36 rounded-full"></div>
                        <div class="skeleton h-3 w-28 rounded-full"></div>
                    </div>
                    <div class="skeleton h-3.5 w-12 rounded-full"></div>
                </div>
                <div class="mt-5 space-y-4">
                    @for ($i = 0; $i < 5; $i++)
                        <div class="flex items-center gap-3">
                            <div class="skeleton h-9 w-9 shrink-0 rounded-xl"></div>
                            <div class="min-w-0 flex-1 space-y-2">
                                <div class="skeleton h-3.5 w-32 max-w-full rounded-full"></div>
                                <div class="skeleton h-2.5 w-24 rounded-full"></div>
                            </div>
                            <div class="skeleton h-3.5 w-16 shrink-0 rounded-full"></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-5">
                <div>
                    <h3 class="section-title">Transaksi Terbaru</h3>
                    <p class="section-subtitle">5 aktivitas terakhir.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-teal-600 transition hover:text-teal-800">
                    Semua
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="p-5">
                @forelse ($recentTransactions as $transaction)
                    <a
                        href="{{ route('transactions.show', $transaction) }}"
                        class="group flex items-center gap-3 rounded-xl px-2 py-3 transition hover:bg-slate-50 {{ $loop->last ? '' : 'border-b border-slate-100' }}"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                            <x-icon :name="$transaction->type === 'deposit' ? 'deposit' : 'withdraw'" class="h-4 w-4" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-navy-950 group-hover:text-teal-700">
                                {{ $transaction->savingsGoal?->name ?? 'Target tidak tersedia' }}
                            </p>
                            <p class="mt-0.5 truncate text-[11px] text-slate-500">
                                {{ $transaction->type_label }} · {{ $transaction->category_label }} · {{ $transaction->occurred_at->format('H:i') }}
                            </p>
                        </div>

                        <span class="shrink-0 text-sm font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $transaction->type === 'deposit' ? '+' : '−' }}<x-money :value="$transaction->amount" />
                        </span>
                    </a>
                @empty
                    <div class="py-8 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                            <x-icon name="transactions" class="h-5 w-5" />
                        </span>
                        <p class="mt-3 text-sm font-medium text-slate-700">Belum ada transaksi</p>
                        <p class="mt-1 text-xs text-slate-500">Setoran dan penarikan akan muncul di sini.</p>
                        <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-secondary btn-sm mt-4">
                            <x-icon name="plus" class="h-4 w-4" />
                            Catat transaksi
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @if ($totalGoals === 0)
        <section class="mt-5 animate-rise rounded-2xl border border-teal-100 bg-teal-50/60 p-5 sm:flex sm:items-center sm:justify-between sm:gap-6">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-teal-600 shadow-sm ring-1 ring-teal-100">
                    <x-icon name="sparkles" class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-sm font-semibold text-navy-950">Mulai dari satu target kecil</p>
                    <p class="mt-1 text-sm text-slate-600">Tentukan nominal dan tanggal target, lalu catat setoran secara berkala.</p>
                </div>
            </div>
            <a href="{{ route('savings-goals.create') }}" class="btn btn-primary btn-sm mt-4 sm:mt-0">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah target
            </a>
        </section>
    @endif
    </div>
</x-app-layout>
