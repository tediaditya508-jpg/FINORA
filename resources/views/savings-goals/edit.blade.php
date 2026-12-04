<x-app-layout title="Edit Target">
    <x-page-header
        title="Edit Target Tabungan"
        subtitle="Perbarui detail target sesuai kebutuhan Anda."
    >
        <x-slot name="actions">
            <a href="{{ route('savings-goals.show', $goal) }}" class="btn btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke detail
            </a>
        </x-slot>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card card-body lg:col-span-2">
            <div class="mb-6">
                <h2 class="section-title">Detail target</h2>
                <p class="section-subtitle">Perubahan nominal akan menyesuaikan status target secara otomatis.</p>
            </div>

            @include('savings-goals._form', [
                'goal' => $goal,
                'action' => route('savings-goals.update', $goal),
                'method' => 'PATCH',
                'submitLabel' => 'Simpan Perubahan',
            ])
        </div>

        <aside class="space-y-5">
            <div class="card card-body">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ringkasan saat ini</p>
                <h3 class="mt-2 truncate text-base font-semibold text-navy-950">{{ $goal->name }}</h3>

                <div class="mt-5">
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <p class="text-xs text-slate-500">Terkumpul</p>
                            <p class="mt-1 text-xl font-semibold text-navy-950"><x-money :value="$goal->balance" /></p>
                        </div>
                        <x-status-badge :status="$goal->display_status" />
                    </div>

                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div
                            class="h-full rounded-full {{ $goal->display_status === 'completed' ? 'bg-emerald-500' : 'bg-teal-600' }}"
                            style="width: {{ $goal->progress_percentage }}%"
                        ></div>
                    </div>

                    <div class="mt-2 flex justify-between text-xs text-slate-500">
                        <span>{{ number_format($goal->progress_percentage, 1, ',', '.') }}%</span>
                        <span>Target <x-money :value="$goal->target_amount" class="font-medium text-slate-700" /></span>
                    </div>
                </div>
            </div>

            <div class="card card-body">
                <div class="flex items-center gap-2 text-slate-700">
                    <x-icon name="alert-circle" class="h-4 w-4 text-amber-500" />
                    <p class="text-sm font-semibold">Catatan</p>
                </div>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    Menurunkan nominal target di bawah dana terkumpul akan menandai target sebagai tercapai.
                    Riwayat transaksi tidak akan berubah.
                </p>
            </div>
        </aside>
    </div>
</x-app-layout>
