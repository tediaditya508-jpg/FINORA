<x-app-layout title="Target Tabungan">
    <x-page-header
        title="Tabungan"
        subtitle="Kelola seluruh target tabungan dan pantau perkembangannya."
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

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card
            label="Total Nominal Target"
            :value="\App\Support\Currency::format($totalTarget)"
            icon="target"
            tone="teal"
            :hint="$goals->count().' target ditampilkan'"
            class="animate-rise stagger-1"
        />
        <x-stat-card
            label="Dana Terkumpul"
            :value="\App\Support\Currency::format($totalBalance)"
            icon="wallet"
            tone="navy"
            hint="Total saldo dari seluruh target"
            class="animate-rise stagger-2"
        />
        <x-stat-card
            label="Target Berjalan"
            :value="$activeCount.' target'"
            icon="trending-up"
            tone="emerald"
            :hint="$completedCount.' target tercapai'"
            class="animate-rise stagger-3"
        />
        <x-stat-card
            label="Target Dibatalkan"
            :value="$cancelledCount.' target'"
            icon="close"
            tone="rose"
            hint="Riwayat tetap tersimpan"
            class="animate-rise stagger-4"
        />
    </section>

    <section class="mt-6">
        <div class="mb-4 flex flex-wrap items-center gap-2">
            @php
                $tabs = [
                    ['key' => 'all', 'label' => 'Semua', 'count' => $activeCount + $completedCount + $cancelledCount],
                    ['key' => 'active', 'label' => 'Berjalan', 'count' => $activeCount],
                    ['key' => 'completed', 'label' => 'Tercapai', 'count' => $completedCount],
                    ['key' => 'cancelled', 'label' => 'Dibatalkan', 'count' => $cancelledCount],
                ];
            @endphp

            @foreach ($tabs as $tab)
                <a
                    href="{{ route('savings-goals.index', $tab['key'] === 'all' ? [] : ['status' => $tab['key']]) }}"
                    class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $status === $tab['key'] ? 'border-navy-900 bg-navy-900 text-white shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50' }}"
                >
                    {{ $tab['label'] }}
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $status === $tab['key'] ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        @if ($goals->isEmpty())
            <x-empty-state
                icon="target"
                title="{{ $status === 'all' ? 'Belum ada target tabungan' : 'Tidak ada target pada filter ini' }}"
                description="{{ $status === 'all' ? 'Mulai dengan menentukan tujuan, nominal target, dan tanggal yang ingin Anda capai.' : 'Pilih filter lain atau buat target tabungan baru.' }}"
            >
                <x-slot name="action">
                    <a href="{{ route('savings-goals.create') }}" class="btn btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        Buat target pertama
                    </a>
                </x-slot>
            </x-empty-state>
        @else
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($goals as $goal)
                    <article class="card group flex flex-col overflow-hidden transition duration-200 hover:-translate-y-1 hover:shadow-card {{ $goal->is_cancelled ? 'opacity-80' : '' }} animate-rise" style="animation-delay: {{ min($loop->index * 55, 330) }}ms">
                        <div class="relative h-24 overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-teal-900">
                            @if ($goal->image_url)
                                <img src="{{ $goal->image_url }}" alt="Foto target {{ $goal->name }}" class="h-full w-full object-cover opacity-80 transition duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-navy-950/80 to-transparent"></div>
                            @else
                                <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-teal-400/20 blur-2xl"></div>
                            @endif

                            <div class="absolute inset-x-4 bottom-3 flex items-end justify-between gap-3">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/20 backdrop-blur-sm transition duration-300 group-hover:scale-105">
                                    <x-icon :name="$goal->icon_name" class="h-5 w-5" />
                                </span>
                                <x-status-badge :status="$goal->display_status" class="bg-white/15 text-white ring-1 ring-inset ring-white/20" />
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="min-w-0">
                                <a href="{{ route('savings-goals.show', $goal) }}" class="block truncate text-base font-semibold text-navy-950 transition hover:text-teal-700">
                                    {{ $goal->name }}
                                </a>

                                <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                    <x-priority-badge :priority="$goal->priority" />
                                    <span class="badge bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200">
                                        <x-icon name="calendar" class="h-3 w-3" />
                                        {{ $goal->start_date ? $goal->start_date->locale('id')->translatedFormat('d M Y') : 'Tanpa tanggal mulai' }}
                                    </span>
                                </div>

                                @if ($goal->target_date)
                                    <p class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
                                        <x-icon name="target" class="h-3.5 w-3.5 text-slate-400" />
                                        Target {{ $goal->target_date->locale('id')->translatedFormat('d F Y') }}
                                    </p>
                                @else
                                    <p class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
                                        <x-icon name="clock" class="h-3.5 w-3.5 text-slate-400" />
                                        Tanpa batas tanggal
                                    </p>
                                @endif

                                @if ($goal->description)
                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $goal->description }}</p>
                                @endif
                            </div>

                            <div class="mt-5">
                                <div class="flex items-end justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Terkumpul</p>
                                        <p class="mt-1 text-lg font-semibold text-navy-950"><x-money :value="$goal->balance" /></p>
                                    </div>
                                    <div class="relative h-14 w-14 shrink-0" role="progressbar" aria-valuenow="{{ $goal->progress_percentage }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres {{ $goal->name }}">
                                        <div class="absolute inset-0 rounded-full" style="background: conic-gradient(#0d9488 {{ $goal->progress_percentage }}%, #e2e8f0 0);"></div>
                                        <div class="absolute inset-[5px] flex items-center justify-center rounded-full bg-white">
                                            <span class="text-[10px] font-bold text-navy-950">{{ round($goal->progress_percentage) }}%</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2.5 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $goal->progress_percentage }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres {{ $goal->name }}">
                                    <div
                                        class="progress-fill h-full rounded-full {{ $goal->display_status === 'completed' ? 'bg-emerald-500' : ($goal->display_status === 'overdue' ? 'bg-rose-500' : ($goal->display_status === 'cancelled' ? 'bg-slate-400' : 'bg-gradient-to-r from-teal-600 to-emerald-500')) }}"
                                        style="width: {{ $goal->progress_percentage }}%"
                                    ></div>
                                </div>

                                <div class="mt-2 flex flex-wrap items-center justify-between gap-1 text-xs text-slate-500">
                                    <span>Target <x-money :value="$goal->target_amount" class="font-medium text-slate-700" /></span>
                                    @if ($goal->remaining_amount > 0)
                                        <span>Sisa <x-money :value="$goal->remaining_amount" class="font-medium text-slate-700" /></span>
                                    @else
                                        <span class="font-medium text-emerald-600">Target tercapai</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-100 pt-4">
                                <a href="{{ route('savings-goals.show', $goal) }}" class="btn btn-ghost btn-sm">
                                    <x-icon name="eye" class="h-4 w-4" />
                                    Detail
                                </a>

                                <div class="flex items-center gap-0.5">
                                    @if (! $goal->is_cancelled)
                                        <a
                                            href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'deposit']) }}"
                                            class="rounded-lg p-2 text-emerald-600 transition hover:-translate-y-0.5 hover:bg-emerald-50"
                                            title="Catat setoran"
                                            aria-label="Catat setoran untuk {{ $goal->name }}"
                                        >
                                            <x-icon name="plus" class="h-4 w-4" />
                                        </a>
                                        <a
                                            href="{{ route('transactions.create', ['goal_id' => $goal->id, 'type' => 'withdrawal']) }}"
                                            class="rounded-lg p-2 text-amber-600 transition hover:-translate-y-0.5 hover:bg-amber-50"
                                            title="Catat penarikan"
                                            aria-label="Catat penarikan untuk {{ $goal->name }}"
                                        >
                                            <x-icon name="withdraw" class="h-4 w-4" />
                                        </a>
                                    @endif
                                    <a
                                        href="{{ route('savings-goals.edit', $goal) }}"
                                        class="rounded-lg p-2 text-slate-500 transition hover:-translate-y-0.5 hover:bg-slate-100 hover:text-navy-900"
                                        title="Edit target"
                                        aria-label="Edit {{ $goal->name }}"
                                    >
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    @if ($goal->total_deposits == 0 && $goal->total_withdrawals == 0)
                                        <x-delete-button
                                            :action="route('savings-goals.destroy', $goal)"
                                            :name="$goal->name"
                                            label=""
                                            class="px-2"
                                        />
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
