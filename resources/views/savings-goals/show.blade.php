<x-app-layout :title="$goal->name">
    <x-page-header
        :title="$goal->name"
        subtitle="Detail target tabungan dan seluruh riwayat transaksinya."
    >
        <x-slot name="actions">
            <a href="{{ route('savings-goals.index') }}" class="btn btn-secondary btn-sm">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
            <a href="{{ route('savings-goals.edit', $goal) }}" class="btn btn-secondary btn-sm">
                <x-icon name="edit" class="h-4 w-4" />
                Edit
            </a>
            @if (! $goal->is_cancelled)
                <a href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'deposit']) }}" class="btn btn-primary btn-sm">
                    <x-icon name="deposit" class="h-4 w-4" />
                    Setoran
                </a>
                <a href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'withdrawal']) }}" class="btn btn-secondary btn-sm">
                    <x-icon name="withdraw" class="h-4 w-4" />
                    Penarikan
                </a>
            @endif
        </x-slot>
    </x-page-header>

    @if ($goal->is_cancelled)
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-100/80 px-4 py-3.5 text-sm text-slate-700">
            <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-slate-500" />
            <div class="flex-1">
                <p class="font-semibold">Target ini telah dibatalkan.</p>
                <p class="mt-0.5 text-xs text-slate-500">Riwayat transaksi tetap tersimpan. Aktifkan kembali jika Anda ingin melanjutkan target ini.</p>
            </div>
        </div>
    @endif

    <div class="grid gap-5 lg:grid-cols-3">
        <section class="card overflow-hidden lg:col-span-2 animate-rise">
            <div class="relative overflow-hidden p-6 text-white sm:p-7">
                @if ($goal->image_url)
                    <img src="{{ $goal->image_url }}" alt="Foto target {{ $goal->name }}" class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-br from-navy-950/95 via-navy-950/85 to-teal-900/80"></div>
                @else
                    <div class="absolute inset-0 bg-gradient-to-br from-navy-950 via-navy-900 to-teal-900"></div>
                @endif
                <div class="pointer-events-none absolute -right-12 -top-16 h-48 w-48 rounded-full bg-teal-400/20 blur-3xl"></div>

                <div class="relative flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-3">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/10 text-teal-200 ring-1 ring-white/10">
                            <x-icon :name="$goal->icon_name" class="h-6 w-6" />
                        </span>
                        <div>
                            <h2 class="text-xl font-semibold tracking-tight">{{ $goal->name }}</h2>
                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                <x-status-badge :status="$goal->display_status" class="bg-white/10 text-white ring-1 ring-inset ring-white/15" />
                                <x-priority-badge :priority="$goal->priority" class="bg-white/10 text-white ring-1 ring-inset ring-white/15" />
                            </div>
                            <p class="mt-2 flex items-center gap-1.5 text-xs text-teal-200">
                                <x-icon name="calendar" class="h-3.5 w-3.5" />
                                @if ($goal->target_date)
                                    Target {{ $goal->target_date->locale('id')->translatedFormat('d F Y') }}
                                @else
                                    Tanpa batas tanggal
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if ($goal->description)
                    <p class="relative mt-5 max-w-2xl text-sm leading-relaxed text-slate-300">{{ $goal->description }}</p>
                @endif

                <div class="relative mt-6">
                    <p class="text-xs font-medium uppercase tracking-wider text-teal-200">Dana terkumpul</p>
                    <div class="mt-1 flex flex-wrap items-end justify-between gap-3">
                        <p class="text-3xl font-semibold tracking-tight"><x-count-up :value="$goal->balance" /></p>
                        <p class="text-sm font-semibold text-teal-200">{{ number_format($goal->progress_percentage, 1, ',', '.') }}%</p>
                    </div>

                    <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-valuenow="{{ $goal->progress_percentage }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres {{ $goal->name }}">
                        <div class="progress-fill h-full rounded-full bg-gradient-to-r from-teal-300 to-emerald-400" style="width: {{ $goal->progress_percentage }}%"></div>
                    </div>

                    <div class="mt-2.5 flex flex-col justify-between gap-1 text-xs text-slate-300 sm:flex-row">
                        <span>Target <x-money :value="$goal->target_amount" class="font-semibold text-white" /></span>
                        @if ($goal->remaining_amount > 0)
                            <span>Kurang <x-money :value="$goal->remaining_amount" class="font-semibold text-white" /></span>
                        @else
                            <span class="font-semibold text-emerald-300">Target telah tercapai</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 divide-x divide-y divide-slate-100 sm:grid-cols-4 sm:divide-y-0">
                <div class="p-5">
                    <p class="text-xs font-medium text-slate-500">Total setoran</p>
                    <p class="mt-1.5 text-base font-semibold text-emerald-600"><x-money :value="$goal->total_deposits" /></p>
                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $depositCount }} transaksi</p>
                </div>
                <div class="p-5">
                    <p class="text-xs font-medium text-slate-500">Total penarikan</p>
                    <p class="mt-1.5 text-base font-semibold text-amber-600"><x-money :value="$goal->total_withdrawals" /></p>
                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $withdrawalCount }} transaksi</p>
                </div>
                <div class="p-5">
                    <p class="text-xs font-medium text-slate-500">Rata-rata setoran</p>
                    <p class="mt-1.5 text-base font-semibold text-navy-950"><x-money :value="$averageDeposit" /></p>
                    <p class="mt-0.5 text-[11px] text-slate-400">Per transaksi setoran</p>
                </div>
                <div class="p-5">
                    <p class="text-xs font-medium text-slate-500">Perkiraan tercapai</p>
                    <p class="mt-1.5 text-base font-semibold text-teal-700">
                        {{ $estimatedDate ? $estimatedDate->locale('id')->translatedFormat('d M Y') : 'Belum tersedia' }}
                    </p>
                    <p class="mt-0.5 text-[11px] text-slate-400">
                        @if ($estimatedDays !== null)
                            ± {{ max(0, $estimatedDays) }} hari lagi
                        @else
                            Berdasarkan riwayat setoran
                        @endif
                    </p>
                </div>
            </div>
        </section>

        <aside class="space-y-5">
            <div class="card card-body animate-rise stagger-1">
                <h3 class="section-title">Informasi target</h3>

                <dl class="mt-4 space-y-3.5 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Status</dt>
                        <dd><x-status-badge :status="$goal->display_status" /></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Prioritas</dt>
                        <dd><x-priority-badge :priority="$goal->priority" /></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Mulai menabung</dt>
                        <dd class="text-right font-medium text-slate-700">
                            {{ $goal->start_date ? $goal->start_date->locale('id')->translatedFormat('d M Y') : '—' }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Tanggal target</dt>
                        <dd class="text-right font-medium text-slate-700">
                            {{ $goal->target_date ? $goal->target_date->locale('id')->translatedFormat('d M Y') : '—' }}
                        </dd>
                    </div>
                    @if ($goal->days_remaining !== null)
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500">Sisa waktu</dt>
                            <dd class="text-right font-medium {{ $goal->days_remaining < 0 ? 'text-rose-600' : 'text-slate-700' }}">
                                {{ $goal->days_remaining < 0 ? 'Lewat '.abs($goal->days_remaining).' hari' : $goal->days_remaining.' hari lagi' }}
                            </dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Dibuat pada</dt>
                        <dd class="text-right font-medium text-slate-700">{{ $goal->created_at->locale('id')->translatedFormat('d M Y') }}</dd>
                    </div>
                </dl>

                @if (! $goal->is_cancelled)
                    <div class="mt-5 grid grid-cols-1 gap-2 border-t border-slate-100 pt-5">
                        <a href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'deposit']) }}" class="btn btn-success btn-sm w-full">
                            <x-icon name="deposit" class="h-4 w-4" />
                            Catat setoran
                        </a>
                        <a href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'withdrawal']) }}" class="btn btn-secondary btn-sm w-full">
                            <x-icon name="withdraw" class="h-4 w-4" />
                            Catat penarikan
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('savings-goals.reactivate', $goal) }}" class="mt-5 border-t border-slate-100 pt-5" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        <x-submit-button label="Aktifkan kembali" loading="Mengaktifkan..." icon="check" class="btn btn-success btn-sm w-full" />
                    </form>
                @endif
            </div>

            <div class="card card-body animate-rise stagger-2">
                <div class="flex items-center gap-2 text-slate-700">
                    <x-icon name="shield" class="h-4 w-4 text-teal-600" />
                    <h3 class="text-sm font-semibold">Keamanan data</h3>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Target dan transaksi ini terikat pada akun Anda. Penarikan tidak dapat melebihi saldo target.
                </p>

                <div class="mt-4 border-t border-slate-100 pt-4">
                    @if ($goal->is_cancelled)
                        <p class="rounded-lg bg-slate-50 px-3 py-2 text-[11px] text-slate-500">
                            Target dibatalkan. Riwayat transaksi tetap disimpan permanen.
                        </p>
                    @else
                        <button
                            type="button"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50/70 px-2.5 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100"
                            @click="$dispatch('confirm-action', {
                                action: @js(route('savings-goals.cancel', $goal)),
                                method: 'POST',
                                title: 'Batalkan target tabungan?',
                                message: @js('Target '.$goal->name.' akan ditandai sebagai dibatalkan. Riwayat transaksi tetap tersimpan dan target bisa diaktifkan kembali.'),
                                confirmLabel: 'Ya, batalkan',
                                tone: 'danger'
                            })"
                        >
                            <x-icon name="close" class="h-4 w-4" />
                            Batalkan target
                        </button>
                    @endif

                    @if ($transactions->total() === 0)
                        <div class="mt-2">
                            <x-delete-button
                                :action="route('savings-goals.destroy', $goal)"
                                :name="$goal->name"
                                label="Hapus target"
                                class="w-full justify-center border border-rose-100 bg-rose-50/60"
                            />
                            <p class="mt-2 text-[11px] text-slate-400">Target tanpa riwayat transaksi dapat dihapus permanen.</p>
                        </div>
                    @else
                        <p class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-[11px] text-slate-500">
                            Target dengan riwayat transaksi tidak dapat dihapus agar catatan keuangan tetap utuh.
                        </p>
                    @endif
                </div>
            </div>
        </aside>
    </div>

    <section class="card mt-5 animate-rise stagger-3">
        <div class="flex flex-col gap-2 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <h3 class="section-title">Riwayat transaksi target</h3>
                <p class="section-subtitle">Setoran dan penarikan pada target ini, termasuk saldo sebelum dan sesudah transaksi.</p>
            </div>
            <a href="{{ route('transactions.index', ['goal_id' => $goal->id]) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-teal-600 transition hover:text-teal-800">
                Filter di halaman transaksi
                <x-icon name="chevron-right" class="h-4 w-4" />
            </a>
        </div>

        <div class="p-5 sm:p-6">
            @forelse ($transactions as $transaction)
                <a
                    href="{{ route('transactions.show', $transaction) }}"
                    class="group flex flex-col gap-3 rounded-xl border border-transparent px-3 py-3.5 transition hover:border-slate-200 hover:bg-slate-50 sm:flex-row sm:items-center"
                >
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $transaction->type === 'deposit' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                        <x-icon :name="$transaction->type === 'deposit' ? 'deposit' : 'withdraw'" class="h-4 w-4" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-semibold text-navy-950 group-hover:text-teal-700">{{ $transaction->type_label }}</p>
                            @if ($transaction->type === 'withdrawal')
                                <span class="badge bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-100">{{ $transaction->category_label }}</span>
                            @elseif ($transaction->method_label)
                                <span class="badge bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200">{{ $transaction->method_label }}</span>
                            @endif
                            <span class="text-[11px] text-slate-400">{{ $transaction->formatted_occurred_at }}</span>
                        </div>
                        <p class="mt-0.5 truncate text-xs text-slate-500">
                            {{ $transaction->reason ?: ($transaction->description ?: 'Tanpa catatan tambahan') }}
                        </p>
                        <p class="mt-1 text-[11px] text-slate-400">
                            Saldo: <span class="font-medium text-slate-500"><x-money :value="$transaction->balance_before" /></span>
                            <span class="mx-0.5">→</span>
                            <span class="font-medium text-slate-600"><x-money :value="$transaction->balance_after" /></span>
                        </p>
                    </div>

                    <div class="flex items-center justify-between gap-3 sm:justify-end">
                        <span class="text-sm font-semibold {{ $transaction->type === 'deposit' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $transaction->type === 'deposit' ? '+' : '−' }}<x-money :value="$transaction->amount" />
                        </span>
                        <x-icon name="chevron-right" class="h-4 w-4 text-slate-300 transition group-hover:text-slate-500" />
                    </div>
                </a>
            @empty
                <x-empty-state
                    icon="transactions"
                    title="Belum ada transaksi pada target ini"
                    description="Catat setoran pertama Anda untuk mulai mengumpulkan dana."
                >
                    <x-slot name="action">
                        @if (! $goal->is_cancelled)
                            <a href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'deposit']) }}" class="btn btn-primary btn-sm">
                                <x-icon name="plus" class="h-4 w-4" />
                                Catat setoran
                            </a>
                        @endif
                    </x-slot>
                </x-empty-state>
            @endforelse

            @if ($transactions->hasPages())
                <div class="mt-5 border-t border-slate-100 pt-5">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
