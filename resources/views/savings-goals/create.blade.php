<x-app-layout title="Tambah Target">
    <x-page-header
        title="Tambah Target Tabungan"
        subtitle="Tentukan tujuan dan nominal yang ingin Anda capai."
    >
        <x-slot name="actions">
            <a href="{{ route('savings-goals.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card card-body lg:col-span-2">
            <div class="mb-6">
                <h2 class="section-title">Detail target</h2>
                <p class="section-subtitle">Isi informasi target tabungan Anda di bawah ini.</p>
            </div>

            @include('savings-goals._form', [
                'goal' => null,
                'action' => route('savings-goals.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan Target',
            ])
        </div>

        <aside class="space-y-5">
            <div class="card card-body">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-600 ring-1 ring-teal-100">
                    <x-icon name="info" class="h-5 w-5" />
                </span>
                <h3 class="mt-4 text-sm font-semibold text-navy-950">Tips menentukan target</h3>
                <ul class="mt-3 space-y-3 text-sm text-slate-600">
                    <li class="flex gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" />
                        Gunakan nominal yang realistis dan spesifik.
                    </li>
                    <li class="flex gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" />
                        Tentukan tanggal agar progres lebih terukur.
                    </li>
                    <li class="flex gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" />
                        Catat setoran secara rutin setelah target dibuat.
                    </li>
                </ul>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-navy-950 p-5 text-white">
                <div class="flex items-center gap-2 text-teal-300">
                    <x-icon name="shield" class="h-4 w-4" />
                    <p class="text-xs font-semibold uppercase tracking-wider">Privasi terjaga</p>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">
                    Target ini hanya dapat dilihat dan dikelola oleh akun Anda. Pengguna lain tidak memiliki akses ke data ini.
                </p>
            </div>
        </aside>
    </div>
</x-app-layout>
