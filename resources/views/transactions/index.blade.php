<x-app-layout title="Riwayat Transaksi">
    <x-page-header
        title="Transaksi"
        subtitle="Seluruh riwayat setoran dan penarikan dari target tabungan Anda."
    >
        <x-slot name="actions">
            <a href="{{ route('transactions.create', ['type' => 'withdrawal']) }}" class="btn btn-secondary">
                <x-icon name="withdraw" class="h-4 w-4 text-amber-600" />
                Penarikan
            </a>
            <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-primary">
                <x-icon name="deposit" class="h-4 w-4" />
                Catat Setoran
            </a>
        </x-slot>
    </x-page-header>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <x-stat-card
            label="Uang Masuk (hasil filter)"
            :value="\App\Support\Currency::format($filteredDeposits)"
            icon="deposit"
            tone="emerald"
            :hint="$transactions->total().' transaksi ditemukan'"
            class="animate-rise stagger-1"
        />
        <x-stat-card
            label="Uang Keluar (hasil filter)"
            :value="\App\Support\Currency::format($filteredWithdrawals)"
            icon="withdraw"
            tone="amber"
            hint="Akumulasi penarikan sesuai filter"
            class="animate-rise stagger-2"
        />
        <x-stat-card
            label="Selisih Bersih"
            :value="\App\Support\Currency::format($filteredDeposits - $filteredWithdrawals)"
            icon="trending-up"
            tone="teal"
            hint="Uang masuk dikurangi uang keluar"
            class="animate-rise stagger-3"
        />
    </section>

    <section class="card mt-6 animate-rise stagger-2">
        <div class="border-b border-slate-100 p-5 sm:p-6">
            <div class="flex items-center gap-2">
                <x-icon name="filter" class="h-4 w-4 text-slate-400" />
                <h2 class="text-sm font-semibold text-navy-950">Filter transaksi</h2>
            </div>

            <form
                method="GET"
                action="{{ route('transactions.index') }}"
                class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12"
                x-data="{ loading: false }"
                @submit="loading = true"
            >
                <div class="lg:col-span-4">
                    <label for="search" class="label">Pencarian</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input
                            id="search"
                            name="search"
                            type="text"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Cari target, catatan, atau alasan..."
                            class="input pl-9"
                        >
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <label for="type" class="label">Jenis</label>
                    <select id="type" name="type" class="input">
                        <option value="">Semua jenis</option>
                        <option value="deposit" @selected(($filters['type'] ?? '') === 'deposit')>Setoran</option>
                        <option value="withdrawal" @selected(($filters['type'] ?? '') === 'withdrawal')>Penarikan</option>
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="goal_id" class="label">Target tabungan</label>
                    <select id="goal_id" name="goal_id" class="input">
                        <option value="">Semua target</option>
                        @foreach ($goals as $goal)
                            <option value="{{ $goal->id }}" @selected((string) ($filters['goal_id'] ?? '') === (string) $goal->id)>
                                {{ $goal->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="category" class="label">Kategori pengeluaran</label>
                    <select id="category" name="category" class="input">
                        <option value="">Semua kategori</option>
                        @foreach (\App\Models\SavingsTransaction::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-3">
                    <label for="date_from" class="label">Dari tanggal</label>
                    <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="input">
                </div>

                <div class="lg:col-span-3">
                    <label for="date_to" class="label">Sampai tanggal</label>
                    <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="input">
                </div>

                <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6">
                    <button type="submit" class="btn btn-navy btn-sm" x-bind:disabled="loading">
                        <svg x-show="loading" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V1.5A10.5 10.5 0 0 0 1.5 12H4Z"></path>
                        </svg>
                        <x-icon x-show="!loading" name="search" class="h-4 w-4" />
                        <span x-text="loading ? 'Memuat...' : 'Terapkan filter'">Terapkan filter</span>
                    </button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="text-sm text-slate-500">
                Menampilkan
                <span class="font-semibold text-navy-950">{{ $transactions->firstItem() ?? 0 }}–{{ $transactions->lastItem() ?? 0 }}</span>
                dari <span class="font-semibold text-navy-950">{{ $transactions->total() }}</span> transaksi
            </p>

            @if (array_filter($filters))
                <p class="text-xs text-slate-400">Filter aktif digunakan pada daftar dan ringkasan di atas.</p>
            @endif
        </div>

        @if ($transactions->isEmpty())
            <div class="p-5 sm:p-6">
                <x-empty-state
                    icon="transactions"
                    title="Tidak ada transaksi ditemukan"
                    description="Ubah filter atau catat transaksi baru untuk melihat riwayat di sini."
                >
                    <x-slot name="action">
                        <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
                            <x-icon name="plus" class="h-4 w-4" />
                            Catat transaksi
                        </a>
                    </x-slot>
                </x-empty-state>
            </div>
        @else
            <!-- Desktop table -->
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th class="table-th">Tanggal & waktu</th>
                            <th class="table-th">Target</th>
                            <th class="table-th">Jenis / kategori</th>
                            <th class="table-th text-right">Nominal</th>
                            <th class="table-th text-right">Saldo akhir</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($transactions as $transaction)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="table-td whitespace-nowrap">
                                    <span class="block font-medium text-slate-700">{{ $transaction->transaction_date->locale('id')->translatedFormat('d M Y') }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $transaction->occurred_at->format('H:i') }} WIB</span>
                                </td>
                                <td class="table-td">
                                    <a href="{{ route('savings-goals.show', $transaction->savingsGoal) }}" class="font-medium text-navy-950 transition hover:text-teal-700">
                                        {{ $transaction->savingsGoal?->name ?? 'Target tidak tersedia' }}
                                    </a>
                                    <span class="mt-0.5 block max-w-[220px] truncate text-[11px] text-slate-400">{{ $transaction->reason ?: ($transaction->description ?: '—') }}</span>
                                </td>
                                <td class="table-td">
                                    <span class="badge {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-100' : 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-100' }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        {{ $transaction->type_label }}
                                    </span>
                                    <span class="mt-1 block text-[11px] text-slate-500">{{ $transaction->category_label }}</span>
                                </td>
                                <td class="table-td whitespace-nowrap text-right font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $transaction->type === 'deposit' ? '+' : '−' }}<x-money :value="$transaction->amount" />
                                </td>
                                <td class="table-td whitespace-nowrap text-right font-medium text-slate-700">
                                    <x-money :value="$transaction->balance_after" />
                                </td>
                                <td class="table-td text-right">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-teal-600 transition hover:bg-teal-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile cards -->
            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($transactions as $transaction)
                    <a href="{{ route('transactions.show', $transaction) }}" class="flex items-start gap-3 p-4 transition hover:bg-slate-50">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                            <x-icon :name="$transaction->type === 'deposit' ? 'deposit' : 'withdraw'" class="h-4 w-4" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <p class="truncate text-sm font-semibold text-navy-950">{{ $transaction->savingsGoal?->name ?? 'Target tidak tersedia' }}</p>
                                <span class="shrink-0 text-sm font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $transaction->type === 'deposit' ? '+' : '−' }}<x-money :value="$transaction->amount" />
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $transaction->type_label }} · {{ $transaction->category_label }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-400">
                                {{ $transaction->formatted_occurred_at }} · Saldo <x-money :value="$transaction->balance_after" />
                            </p>
                            @if ($transaction->reason || $transaction->description)
                                <p class="mt-1 truncate text-xs text-slate-400">{{ $transaction->reason ?: $transaction->description }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($transactions->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $transactions->links() }}
                </div>
            @endif
        @endif
    </section>
</x-app-layout>
