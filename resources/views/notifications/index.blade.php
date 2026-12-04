<x-app-layout title="Notifikasi">
    <x-page-header
        title="Notifikasi"
        subtitle="Aktivitas transaksi dan pencapaian target tabungan Anda."
    >
        <x-slot name="actions">
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">
                        <x-icon name="check-circle" class="h-4 w-4 text-emerald-600" />
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </x-slot>
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        <aside class="space-y-5">
            <div class="card card-body">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-slate-700">
                        <x-icon name="bell" class="h-4 w-4 text-teal-600" />
                        <h2 class="text-sm font-semibold">Ringkasan</h2>
                    </div>
                    @if ($unreadCount > 0)
                        <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-600">
                            {{ $unreadCount }} belum dibaca
                        </span>
                    @else
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-600">
                            Semua terbaca
                        </span>
                    @endif
                </div>

                <dl class="mt-4 space-y-3 border-t border-slate-100 pt-4 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Total notifikasi</dt>
                        <dd class="font-semibold text-navy-950">{{ $notifications->total() }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Belum dibaca</dt>
                        <dd class="font-semibold {{ $unreadCount > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $unreadCount }}</dd>
                    </div>
                </dl>

                <p class="mt-4 rounded-xl border border-teal-100 bg-teal-50/60 px-3.5 py-3 text-[11px] leading-relaxed text-teal-700">
                    Notifikasi hanya dibuat setelah transaksi berhasil disimpan, sehingga riwayat dan saldo tetap konsisten.
                </p>
            </div>

            <div class="card card-body">
                <div class="flex items-center gap-2 text-slate-700">
                    <x-icon name="settings" class="h-4 w-4 text-teal-600" />
                    <h3 class="text-sm font-semibold">Preferensi notifikasi</h3>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Atur jenis notifikasi yang ingin diterima kapan saja.
                </p>
                <a href="{{ route('settings.edit') }}" class="btn btn-secondary btn-sm mt-4 w-full">
                    Buka pengaturan
                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        </aside>

        <section class="card lg:col-span-2" aria-label="Daftar notifikasi">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">
                <div>
                    <h2 class="section-title">Aktivitas terbaru</h2>
                    <p class="section-subtitle">Diurutkan dari notifikasi terbaru.</p>
                </div>
                <span class="hidden text-xs text-slate-400 sm:inline">{{ $notifications->firstItem() ?? 0 }}–{{ $notifications->lastItem() ?? 0 }} dari {{ $notifications->total() }}</span>
            </div>

            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isUnread = $notification->read_at === null;
                    $type = $data['type'] ?? 'transaction';
                    $isGoal = $type === 'goal_completed';
                    $isDeposit = $type === 'deposit';
                    $url = $data['url'] ?? null;
                @endphp

                <article class="border-b border-slate-100 px-5 py-4 transition last:border-b-0 hover:bg-slate-50/70 sm:px-6 {{ $isUnread ? 'bg-teal-50/30' : '' }}">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isGoal ? 'bg-teal-50 text-teal-600' : ($isDeposit ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600') }}">
                            <x-icon :name="$isGoal ? 'target' : ($isDeposit ? 'deposit' : 'withdraw')" class="h-5 w-5" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-semibold text-navy-950">{{ $data['title'] ?? 'Notifikasi FINORA' }}</h3>
                                @if ($isUnread)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                        Baru
                                    </span>
                                @endif
                            </div>

                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $data['message'] ?? 'Ada aktivitas baru pada akun Anda.' }}</p>

                            <p class="mt-2 flex flex-wrap items-center gap-2 text-[11px] text-slate-400">
                                <x-icon name="clock" class="h-3.5 w-3.5" />
                                <span>{{ $notification->created_at->locale('id')->diffForHumans() }}</span>
                                <span aria-hidden="true">&middot;</span>
                                <span>{{ $notification->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                @if ($url)
                                    <a href="{{ $url }}" class="btn btn-secondary btn-sm">
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat detail
                                    </a>
                                @endif

                                @if ($isUnread)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-ghost btn-sm">
                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                            Tandai dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="p-5 sm:p-6">
                    <x-empty-state
                        icon="bell"
                        title="Belum ada notifikasi"
                        description="Notifikasi akan muncul setelah Anda mencatat transaksi atau mencapai target tabungan."
                    >
                        <x-slot name="action">
                            <a href="{{ route('transactions.create', ['type' => 'deposit']) }}" class="btn btn-primary btn-sm">
                                <x-icon name="plus" class="h-4 w-4" />
                                Catat transaksi
                            </a>
                        </x-slot>
                    </x-empty-state>
                </div>
            @endforelse

            @if ($notifications->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $notifications->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
