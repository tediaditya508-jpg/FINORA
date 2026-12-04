<x-app-layout title="Pengaturan">
    <x-page-header
        title="Pengaturan"
        subtitle="Sesuaikan tampilan dashboard dan notifikasi sesuai kebutuhan Anda."
    >
        <x-slot name="actions">
            <a href="{{ route('profile.edit') }}" class="btn btn-secondary">
                <x-icon name="user" class="h-4 w-4" />
                Buka Profil
            </a>
        </x-slot>
    </x-page-header>

    <div class="grid gap-5 lg:grid-cols-3">
        <aside class="space-y-5">
            <div class="card card-body">
                <div class="flex items-center gap-2 text-slate-700">
                    <x-icon name="settings" class="h-4 w-4 text-teal-600" />
                    <h3 class="text-sm font-semibold">Preferensi akun</h3>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Pengaturan di halaman ini tersimpan pada akun Anda dan langsung dipakai saat membuka dashboard.
                </p>

                <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-xs">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-lg px-2 py-2 text-slate-600 transition hover:bg-slate-50 hover:text-navy-900">
                        <x-icon name="user" class="h-3.5 w-3.5 text-slate-400" />
                        Identitas dan foto profil
                    </a>
                    <a href="{{ route('notifications.index') }}" class="flex items-center gap-2 rounded-lg px-2 py-2 text-slate-600 transition hover:bg-slate-50 hover:text-navy-900">
                        <x-icon name="bell" class="h-3.5 w-3.5 text-slate-400" />
                        Notifikasi
                        @if ($unreadNotifications > 0)
                            <span class="ml-auto rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-600">
                                {{ $unreadNotifications }} baru
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-2 rounded-lg px-2 py-2 text-slate-600 transition hover:bg-slate-50 hover:text-navy-900">
                        <x-icon name="report" class="h-3.5 w-3.5 text-slate-400" />
                        Laporan dan ekspor
                    </a>
                </div>
            </div>
        </aside>

        <form
            method="POST"
            action="{{ route('settings.update') }}"
            class="space-y-5 lg:col-span-2"
            x-data="{ submitting: false }"
            @submit="submitting = true"
        >
            @csrf
            @method('PATCH')

            <section class="card card-body">
                <header>
                    <h2 class="text-base font-semibold text-navy-950">Periode dashboard</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Rentang waktu yang dipakai sebagai tampilan awal grafik di dashboard.
                    </p>
                </header>

                @php $selectedPeriod = old('dashboard_period', $user->dashboard_period); @endphp

                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    @foreach ([
                        '7d' => ['label' => '7 hari', 'hint' => 'Mingguan'],
                        '30d' => ['label' => '30 hari', 'hint' => 'Bulanan'],
                        '3m' => ['label' => '3 bulan', 'hint' => 'Triwulan'],
                        '1y' => ['label' => '1 tahun', 'hint' => 'Tahunan'],
                    ] as $value => $option)
                        @php $isSelectedPeriod = $selectedPeriod === $value; @endphp
                        <label
                            class="cursor-pointer rounded-xl border p-3.5 text-center transition duration-150 hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-sm {{ $isSelectedPeriod ? 'border-teal-500 bg-teal-50/70 ring-2 ring-teal-500/10' : 'border-slate-200 bg-white' }}"
                        >
                            <input
                                type="radio"
                                name="dashboard_period"
                                value="{{ $value }}"
                                class="sr-only"
                                @checked($isSelectedPeriod)
                            >
                            <span class="block text-sm font-semibold text-navy-950">{{ $option['label'] }}</span>
                            <span class="mt-0.5 block text-[11px] text-slate-500">{{ $option['hint'] }}</span>
                        </label>
                    @endforeach
                </div>

                @error('dashboard_period')
                    <p class="mt-2 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </section>

            <section class="card card-body">
                <header>
                    <h2 class="text-base font-semibold text-navy-950">Notifikasi</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pilih aktivitas yang ingin Anda terima di pusat notifikasi FINORA.
                    </p>
                </header>

                <div class="mt-5 space-y-3">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:border-teal-200 hover:bg-teal-50/30">
                        <input
                            type="checkbox"
                            name="notify_transactions"
                            value="1"
                            class="peer sr-only"
                            @checked((bool) old('notify_transactions', $user->notify_transactions))
                        >
                        <span class="mt-0.5 flex h-5 w-9 shrink-0 items-center rounded-full bg-slate-300 p-0.5 transition peer-checked:bg-emerald-500 peer-checked:[&>span]:translate-x-4 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-400 peer-focus-visible:ring-offset-2">
                            <span class="h-4 w-4 rounded-full bg-white shadow-sm transition"></span>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-navy-950">Transaksi baru</span>
                            <span class="mt-0.5 block text-xs text-slate-500">
                                Dapatkan pemberitahuan setiap kali setoran atau penarikan berhasil dicatat.
                            </span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:border-teal-200 hover:bg-teal-50/30">
                        <input
                            type="checkbox"
                            name="notify_goal_completed"
                            value="1"
                            class="peer sr-only"
                            @checked((bool) old('notify_goal_completed', $user->notify_goal_completed))
                        >
                        <span class="mt-0.5 flex h-5 w-9 shrink-0 items-center rounded-full bg-slate-300 p-0.5 transition peer-checked:bg-emerald-500 peer-checked:[&>span]:translate-x-4 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-400 peer-focus-visible:ring-offset-2">
                            <span class="h-4 w-4 rounded-full bg-white shadow-sm transition"></span>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-navy-950">Target tercapai</span>
                            <span class="mt-0.5 block text-xs text-slate-500">
                                Dapatkan ucapan ketika saldo sebuah target tabungan mencapai nominal target.
                            </span>
                        </span>
                    </label>
                </div>
            </section>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                <x-submit-button label="Simpan Pengaturan" loading="Menyimpan..." icon="check" />
            </div>
        </form>
    </div>
</x-app-layout>
