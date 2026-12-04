<x-app-layout title="Detail Transaksi">
    <x-page-header
        title="Detail Transaksi"
        subtitle="Rincian transaksi yang tercatat pada akun Anda."
    >
        <x-slot name="actions">
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Riwayat transaksi
            </a>
            <a href="{{ route('savings-goals.show', $goal) }}" class="btn btn-secondary btn-sm">
                <x-icon name="target" class="h-4 w-4" />
                Lihat target
            </a>
        </x-slot>
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        <section class="card overflow-hidden lg:col-span-2 animate-rise">
            <div class="relative overflow-hidden p-6 sm:p-7 {{ $transaction->type === 'deposit' ? 'bg-gradient-to-br from-emerald-700 to-teal-800' : 'bg-gradient-to-br from-amber-600 to-orange-700' }} text-white">
                <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10 blur-3xl"></div>

                <div class="relative flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20">
                            <x-icon :name="$transaction->type === 'deposit' ? 'deposit' : 'withdraw'" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-white/70">{{ $transaction->type_label }}</p>
                            <h2 class="mt-1 text-xl font-semibold">{{ $goal->name }}</h2>
                            <p class="mt-1 text-xs text-white/70">{{ $transaction->category_label }}</p>
                        </div>
                    </div>

                    <span class="badge bg-white/15 text-white ring-1 ring-inset ring-white/20">
                        {{ $transaction->type_label }}
                    </span>
                </div>

                <p class="relative mt-7 text-3xl font-semibold tracking-tight">
                    {{ $transaction->type === 'deposit' ? '+' : '−' }}<x-money :value="$transaction->amount" />
                </p>
                <p class="relative mt-1.5 text-sm text-white/75">
                    {{ $transaction->formatted_occurred_at }}
                </p>
            </div>

            <div class="p-5 sm:p-6">
                <h3 class="section-title">Informasi transaksi</h3>

                <dl class="mt-5 grid grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Target tabungan</dt>
                        <dd class="mt-1.5">
                            <a href="{{ route('savings-goals.show', $goal) }}" class="text-sm font-semibold text-navy-950 transition hover:text-teal-700">{{ $goal->name }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Jenis transaksi</dt>
                        <dd class="mt-1.5">
                            <span class="badge {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-100' : 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-100' }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $transaction->type_label }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Kategori</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $transaction->category_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Metode pencatatan</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $transaction->method_label ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Tanggal & waktu</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $transaction->formatted_occurred_at }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Dicatat pada</dt>
                        <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $transaction->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Alasan / catatan</dt>
                        <dd class="mt-1.5 text-sm leading-relaxed text-slate-600">
                            {{ $transaction->reason ?: ($transaction->description ?: 'Tidak ada catatan tambahan pada transaksi ini.') }}
                        </dd>
                        @if ($transaction->reason && $transaction->description)
                            <p class="mt-2 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-500">{{ $transaction->description }}</p>
                        @endif
                    </div>
                </dl>

                <div class="mt-6 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-3">
                    <div>
                        <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Saldo sebelum</p>
                        <p class="mt-1 text-sm font-semibold text-slate-700"><x-money :value="$transaction->balance_before" /></p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Nominal</p>
                        <p class="mt-1 text-sm font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $transaction->type === 'deposit' ? '+' : '−' }}<x-money :value="$transaction->amount" />
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Saldo sesudah</p>
                        <p class="mt-1 text-sm font-semibold text-navy-950"><x-money :value="$transaction->balance_after" /></p>
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs leading-relaxed text-slate-500">
                    <div class="flex items-start gap-2">
                        <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-teal-600" />
                        <p>Transaksi keuangan bersifat permanen untuk menjaga integritas riwayat. Saldo sebelum dan sesudah disimpan sebagai snapshot audit.</p>
                    </div>
                </div>
            </div>
        </section>

        <aside class="space-y-5">
            <div class="card card-body animate-rise stagger-1">
                <h3 class="section-title">Saldo target saat ini</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $goal->name }}</p>

                <p class="mt-4 text-2xl font-semibold text-navy-950"><x-money :value="$goal->balance" /></p>

                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="progress-fill h-full rounded-full {{ $goal->display_status === 'completed' ? 'bg-emerald-500' : ($goal->display_status === 'cancelled' ? 'bg-slate-400' : 'bg-gradient-to-r from-teal-600 to-emerald-500') }}"
                        style="width: {{ $goal->progress_percentage }}%"
                    ></div>
                </div>

                <div class="mt-2 flex justify-between text-xs text-slate-500">
                    <span>{{ number_format($goal->progress_percentage, 1, ',', '.') }}%</span>
                    <span>Target <x-money :value="$goal->target_amount" class="font-medium text-slate-700" /></span>
                </div>

                <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-100 pt-4">
                    <x-status-badge :status="$goal->display_status" />
                    <a href="{{ route('savings-goals.show', $goal) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-600 transition hover:text-teal-800">
                        Detail target
                        <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </div>

            <div class="card card-body animate-rise stagger-2">
                <h3 class="section-title">Transaksi lain</h3>
                <p class="mt-1 text-sm text-slate-500">Lihat seluruh aktivitas target ini.</p>
                <a href="{{ route('transactions.index', ['goal_id' => $goal->id]) }}" class="btn btn-secondary btn-sm mt-4 w-full">
                    <x-icon name="transactions" class="h-4 w-4" />
                    Filter riwayat target
                </a>
                @if (! $goal->is_cancelled)
                    <a href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'deposit']) }}" class="btn btn-primary btn-sm mt-2 w-full">
                        <x-icon name="plus" class="h-4 w-4" />
                        Catat setoran baru
                    </a>
                @endif
            </div>
        </aside>
    </div>

    @if (session('transaction_result'))
        <x-transaction-success :result="session('transaction_result')" />
    @endif
</x-app-layout>
