<x-app-layout title="Laporan">
    <x-page-header
        title="Laporan"
        subtitle="Analisis setoran, penarikan, dan perkembangan tabungan Anda."
    >
        <x-slot name="actions">
            <a
                href="{{ route('reports.export', request()->query()) }}"
                class="btn btn-secondary"
                data-no-progress
                download
            >
                <x-icon name="download" class="h-4 w-4 text-emerald-600" />
                Ekspor CSV
            </a>
            <a
                href="{{ route('reports.print', request()->query()) }}"
                class="btn btn-secondary"
                target="_blank"
                rel="noopener"
            >
                <x-icon name="printer" class="h-4 w-4 text-teal-600" />
                Cetak / PDF
            </a>
            <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-primary">
                <x-icon name="deposit" class="h-4 w-4" />
                Catat Setoran
            </a>
        </x-slot>
    </x-page-header>

    <section class="card card-body" x-data="{ period: @js($period) }">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 class="section-title">Filter periode</h2>
                <p class="section-subtitle">Pilih rentang waktu laporan yang ingin ditampilkan.</p>
            </div>

            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                <div class="min-w-[180px]">
                    <label for="period" class="label">Periode</label>
                    <select id="period" name="period" class="input" x-model="period">
                        <option value="1m">Bulan ini</option>
                        <option value="3m">3 bulan terakhir</option>
                        <option value="6m">6 bulan terakhir</option>
                        <option value="12m">12 bulan terakhir</option>
                        <option value="year">Tahun ini</option>
                        <option value="all">Semua waktu</option>
                        <option value="custom">Rentang khusus</option>
                    </select>
                </div>

                <div class="min-w-[150px]" x-show="period === 'custom'" x-cloak>
                    <label for="start_date" class="label">Dari tanggal</label>
                    <input id="start_date" name="start_date" type="date" value="{{ request('start_date', $start->format('Y-m-d')) }}" class="input">
                </div>

                <div class="min-w-[150px]" x-show="period === 'custom'" x-cloak>
                    <label for="end_date" class="label">Sampai tanggal</label>
                    <input id="end_date" name="end_date" type="date" value="{{ request('end_date', $end->format('Y-m-d')) }}" class="input">
                </div>

                <button type="submit" class="btn btn-navy">
                    <x-icon name="filter" class="h-4 w-4" />
                    Tampilkan
                </button>
            </form>
        </div>

        <p class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500">
            <x-icon name="calendar" class="h-3.5 w-3.5" />
            Periode laporan: <span class="font-semibold text-slate-700">{{ $periodLabel }}</span>
        </p>
    </section>

    <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card
            label="Total Setoran"
            :value="\App\Support\Currency::format($totalDeposits)"
            icon="deposit"
            tone="emerald"
            hint="Pada periode yang dipilih"
            class="animate-rise stagger-1"
        />
        <x-stat-card
            label="Total Penarikan"
            :value="\App\Support\Currency::format($totalWithdrawals)"
            icon="withdraw"
            tone="amber"
            hint="Pada periode yang dipilih"
            class="animate-rise stagger-2"
        />
        <x-stat-card
            label="Saldo Keseluruhan"
            :value="\App\Support\Currency::format($overallBalance)"
            icon="wallet"
            tone="navy"
            hint="Seluruh setoran dikurangi penarikan"
            class="animate-rise stagger-3"
        />
        <x-stat-card
            label="Arus Bersih Periode"
            :value="\App\Support\Currency::format($netPeriod)"
            icon="trending-up"
            tone="teal"
            :hint="$periodTransactions->count().' transaksi pada periode ini'"
            class="animate-rise stagger-4"
        />
    </section>

    <section class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-start sm:justify-between sm:px-6">
                <div>
                    <h3 class="section-title">Grafik Transaksi</h3>
                    <p class="section-subtitle">Setoran dan penarikan per bulan.</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span> Setoran</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span> Penarikan</span>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                @if (collect($monthly)->sum('deposit') > 0 || collect($monthly)->sum('withdrawal') > 0)
                    <div class="overflow-x-auto pb-2">
                        <div class="flex min-w-[460px] items-end gap-2 sm:gap-3">
                            @foreach ($monthly as $month)
                                @php
                                    $depositHeight = max(2, ($month['deposit'] / $maxMonthly) * 100);
                                    $withdrawalHeight = max(2, ($month['withdrawal'] / $maxMonthly) * 100);
                                @endphp
                                <div class="flex min-w-[32px] flex-1 flex-col items-center gap-2" title="{{ $month['full_label'] }}">
                                    <div class="flex h-44 w-full items-end justify-center gap-1">
                                        <div
                                            class="chart-bar w-[38%] rounded-t-md bg-teal-600/90 transition-all duration-300 hover:bg-teal-700"
                                            style="height: {{ $depositHeight }}%; animation-delay: {{ $loop->index * 50 }}ms"
                                            title="{{ $month['full_label'] }} — Setoran: {{ \App\Support\Currency::format($month['deposit']) }}"
                                        ></div>
                                        <div
                                            class="chart-bar w-[38%] rounded-t-md bg-amber-400/90 transition-all duration-300 hover:bg-amber-500"
                                            style="height: {{ $withdrawalHeight }}%; animation-delay: {{ $loop->index * 50 + 30 }}ms"
                                            title="{{ $month['full_label'] }} — Penarikan: {{ \App\Support\Currency::format($month['withdrawal']) }}"
                                        ></div>
                                    </div>
                                    <span class="whitespace-nowrap text-[10px] font-medium text-slate-400">{{ $month['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if ($chartLimited)
                        <p class="mt-2 text-[11px] text-slate-400">Grafik menampilkan maksimal 12 bulan terakhir dari periode yang dipilih.</p>
                    @endif
                @else
                    <x-empty-state
                        icon="report"
                        title="Belum ada transaksi pada periode ini"
                        description="Pilih periode lain atau catat transaksi baru untuk melihat grafik."
                    />
                @endif
            </div>
        </div>

        <div class="card">
            <div class="border-b border-slate-100 px-5 py-5">
                <h3 class="section-title">Ringkasan Periode</h3>
                <p class="section-subtitle">Angka kumulatif pada rentang terpilih.</p>
            </div>

            <div class="space-y-4 p-5">
                <div class="flex items-center justify-between gap-3 rounded-xl bg-emerald-50/60 px-4 py-3">
                    <div class="flex items-center gap-2 text-emerald-700">
                        <x-icon name="deposit" class="h-4 w-4" />
                        <span class="text-xs font-medium">Setoran</span>
                    </div>
                    <span class="text-sm font-semibold text-emerald-700"><x-money :value="$totalDeposits" /></span>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-xl bg-amber-50/60 px-4 py-3">
                    <div class="flex items-center gap-2 text-amber-700">
                        <x-icon name="withdraw" class="h-4 w-4" />
                        <span class="text-xs font-medium">Penarikan</span>
                    </div>
                    <span class="text-sm font-semibold text-amber-700"><x-money :value="$totalWithdrawals" /></span>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-xl bg-teal-50/60 px-4 py-3">
                    <div class="flex items-center gap-2 text-teal-700">
                        <x-icon name="transactions" class="h-4 w-4" />
                        <span class="text-xs font-medium">Jumlah transaksi</span>
                    </div>
                    <span class="text-sm font-semibold text-teal-700">{{ $periodTransactions->count() }}</span>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>Saldo keseluruhan saat ini</span>
                    </div>
                    <p class="mt-1.5 text-2xl font-semibold text-navy-950"><x-money :value="$overallBalance" /></p>
                    <p class="mt-1 text-[11px] text-slate-400">Tidak terpengaruh filter periode.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="card mt-6">
        <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
            <h3 class="section-title">Pengeluaran per Kategori</h3>
            <p class="section-subtitle">Rincian penarikan pada periode yang dipilih berdasarkan kategori.</p>
        </div>

        <div class="p-5 sm:p-6">
            @if ($categoryTotals->isEmpty())
                <p class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">
                    Belum ada penarikan pada periode ini.
                </p>
            @else
                @php $categoryMax = max(1, (float) $categoryTotals->max('total')); @endphp

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($categoryTotals as $category)
                        <div class="rounded-xl border border-slate-200/80 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="truncate text-sm font-medium text-navy-950">{{ $category['label'] }}</p>
                                <p class="shrink-0 text-sm font-semibold text-amber-600"><x-money :value="$category['total']" /></p>
                            </div>

                            <div class="mt-2.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div
                                    class="progress-fill h-full rounded-full bg-gradient-to-r from-amber-500 to-orange-400"
                                    style="width: {{ round(($category['total'] / $categoryMax) * 100, 1) }}%"
                                ></div>
                            </div>

                            <p class="mt-1.5 text-[11px] text-slate-400">
                                {{ number_format(($category['total'] / max(1, $totalWithdrawals)) * 100, 1, ',', '.') }}% dari total penarikan periode
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mt-6 grid grid-cols-1 gap-5 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h3 class="section-title">Perkembangan Tabungan</h3>
                <p class="section-subtitle">Akumulasi saldo dari waktu ke waktu.</p>
            </div>

            <div class="p-5 sm:p-6">
                @if (collect($monthly)->sum('deposit') > 0 || collect($monthly)->sum('withdrawal') > 0)
                    @php
                        $chartWidth = 600;
                        $chartHeight = 190;
                        $paddingX = 18;
                        $paddingTop = 18;
                        $paddingBottom = 24;
                        $count = count($monthly);
                        $range = max(1, $maxBalance - $minBalance);
                        $points = [];
                        $pointLabels = [];

                        foreach ($monthly as $index => $month) {
                            $x = $count > 1
                                ? $paddingX + ($index * (($chartWidth - ($paddingX * 2)) / ($count - 1)))
                                : $chartWidth / 2;
                            $y = $paddingTop + (($maxBalance - $month['balance']) / $range) * ($chartHeight - $paddingTop - $paddingBottom);
                            $points[] = round($x, 1).','.round($y, 1);
                            $pointLabels[] = ['x' => round($x, 1), 'y' => round($y, 1), 'month' => $month];
                        }

                        $polyline = implode(' ', $points);
                        $area = $paddingX.','.($chartHeight - $paddingBottom).' '.$polyline.' '.($chartWidth - $paddingX).','.($chartHeight - $paddingBottom);
                    @endphp

                    <div class="relative">
                        <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" class="h-auto w-full" role="img" aria-label="Grafik perkembangan saldo tabungan">
                            <defs>
                                <linearGradient id="balance-area" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#0d9488" stop-opacity="0.22" />
                                    <stop offset="100%" stop-color="#0d9488" stop-opacity="0.01" />
                                </linearGradient>
                            </defs>

                            @for ($grid = 0; $grid <= 3; $grid++)
                                @php $gridY = $paddingTop + (($chartHeight - $paddingTop - $paddingBottom) / 3) * $grid; @endphp
                                <line x1="{{ $paddingX }}" y1="{{ $gridY }}" x2="{{ $chartWidth - $paddingX }}" y2="{{ $gridY }}" stroke="#e2e8f0" stroke-width="1" stroke-dasharray="4 4" />
                            @endfor

                            <polygon points="{{ $area }}" fill="url(#balance-area)" />
                            <polyline points="{{ $polyline }}" fill="none" stroke="#0d9488" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />

                            @foreach ($pointLabels as $point)
                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="4" fill="#ffffff" stroke="#0d9488" stroke-width="2">
                                    <title>{{ $point['month']['full_label'] }} — Saldo: {{ \App\Support\Currency::format($point['month']['balance']) }}</title>
                                </circle>
                            @endforeach
                        </svg>

                        <div class="mt-1 flex justify-between gap-1 text-[10px] text-slate-400">
                            @foreach ($monthly as $month)
                                <span class="flex-1 truncate text-center">{{ $month['label'] }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500">
                        <span>Saldo terendah periode: <span class="font-semibold text-slate-700"><x-money :value="$minBalance" /></span></span>
                        <span>Saldo tertinggi periode: <span class="font-semibold text-slate-700"><x-money :value="$maxBalance" /></span></span>
                    </div>
                @else
                    <x-empty-state
                        icon="trending-up"
                        title="Perkembangan belum tersedia"
                        description="Setoran pertama Anda akan mulai membentuk grafik perkembangan tabungan."
                    />
                @endif
            </div>
        </div>

        <div class="card">
            <div class="border-b border-slate-100 px-5 py-5">
                <h3 class="section-title">Progres Target</h3>
                <p class="section-subtitle">Kondisi setiap target saat ini.</p>
            </div>

            <div class="p-5">
                @forelse ($goals as $goal)
                    <a href="{{ route('savings-goals.show', $goal) }}" class="block rounded-xl px-2 py-3 transition hover:bg-slate-50 {{ $loop->last ? '' : 'border-b border-slate-100' }}">
                        <div class="flex items-start justify-between gap-3">
                            <p class="min-w-0 truncate text-sm font-medium text-navy-950">{{ $goal->name }}</p>
                            <span class="shrink-0 text-xs font-semibold text-teal-600">{{ number_format($goal->progress_percentage, 1, ',', '.') }}%</span>
                        </div>

                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full {{ $goal->display_status === 'completed' ? 'bg-emerald-500' : 'bg-teal-600' }}"
                                style="width: {{ $goal->progress_percentage }}%"
                            ></div>
                        </div>

                        <div class="mt-1.5 flex justify-between text-[11px] text-slate-500">
                            <span><x-money :value="$goal->balance" /></span>
                            <span><x-money :value="$goal->target_amount" /></span>
                        </div>
                    </a>
                @empty
                    <div class="py-6 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                            <x-icon name="target" class="h-5 w-5" />
                        </span>
                        <p class="mt-3 text-sm font-medium text-slate-700">Belum ada target</p>
                        <a href="{{ route('savings-goals.create') }}" class="btn btn-secondary btn-sm mt-4">Buat target</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-app-layout>
