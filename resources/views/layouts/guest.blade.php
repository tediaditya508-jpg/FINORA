<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0b1729">

        <x-splash-boot />

        <title>{{ isset($title) ? $title.' · FINORA' : 'FINORA · Personal Savings' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&family=plus+jakarta+sans:500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-slate-50 font-sans antialiased">
        <x-app-splash />
        <x-route-loader />

        <div class="relative flex min-h-screen overflow-x-clip">
            <aside class="relative hidden w-[46%] flex-col justify-between overflow-hidden bg-navy-950 lg:flex xl:w-[44%]">
                <div class="bg-mesh-dark absolute inset-0"></div>
                <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-teal-400/15 blur-3xl"></div>
                <div class="pointer-events-none absolute -left-24 -bottom-28 h-80 w-80 rounded-full bg-emerald-400/10 blur-3xl"></div>

                <div class="relative flex w-full flex-1 flex-col justify-between p-10 xl:p-14">
                    <div>
                        <x-brand light />
                    </div>

                    <div class="relative mt-12 max-w-md">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-teal-200 backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-teal-300"></span>
                            Personal Savings Management
                        </span>

                        <h1 class="mt-5 text-4xl font-bold leading-[1.12] tracking-tight text-white xl:text-[42px]">
                            Rencanakan tujuan.<br>
                            Wujudkan dengan<br>
                            <span class="text-gradient-brand">langkah terukur.</span>
                        </h1>

                        <p class="mt-5 text-sm leading-relaxed text-slate-300">
                            Kelola target tabungan, catat setoran dan penarikan, lalu pantau perkembangan finansial Anda dalam satu tempat yang aman.
                        </p>
                    </div>

                    <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/[0.05] p-5 backdrop-blur-md sm:p-6">
                        <div class="pointer-events-none absolute -right-16 -top-16 h-40 w-40 rounded-full bg-teal-400/15 blur-2xl"></div>

                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-[0.14em] text-teal-200">Total saldo tabungan</p>
                                <p class="mt-1 text-2xl font-bold tracking-tight text-white">Rp 12.450.000</p>
                            </div>
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-400/15 text-teal-200 ring-1 ring-white/10">
                                <x-icon name="wallet" class="h-5 w-5" />
                            </span>
                        </div>

                        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuenow="78" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-fill h-full rounded-full bg-gradient-to-r from-teal-400 to-emerald-400" style="width: 78%"></div>
                        </div>
                        <p class="mt-2 text-[10px] text-slate-400">Progres terhadap total target</p>

                        <div class="mt-4 space-y-2.5">
                            @foreach ([['Dana Darurat', '78%'], ['Laptop Baru', '45%'], ['Liburan Akhir Tahun', '92%']] as [$goalName, $percent])
                                <div class="rounded-xl border border-white/[0.07] bg-white/[0.03] px-3.5 py-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate text-[11px] font-medium text-slate-200">{{ $goalName }}</p>
                                        <p class="shrink-0 text-[10px] font-semibold text-slate-300">{{ $percent }}</p>
                                    </div>
                                    <div class="mt-1.5 h-1 overflow-hidden rounded-full bg-white/10">
                                        <div class="progress-fill h-full rounded-full bg-gradient-to-r from-teal-400 to-emerald-400" style="width: {{ (float) substr($percent, 0, -1) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-8 space-y-3.5">
                        @foreach ([['target', 'Target tabungan yang terstruktur'], ['report', 'Laporan dan grafik perkembangan'], ['shield', 'Data pribadi yang aman dan terpisah']] as [$icon, $label])
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-400/10 text-teal-300 ring-1 ring-white/10">
                                    <x-icon :name="$icon" class="h-4 w-4" />
                                </span>
                                <span class="text-sm text-slate-300">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="relative text-[11px] tracking-wide text-slate-500">&copy; {{ date('Y') }} FINORA &middot; Your Savings, Your Future</p>
            </aside>

            <main class="relative flex min-h-screen flex-1 items-center justify-center px-4 py-12 sm:px-8">
                <div class="pointer-events-none absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-teal-300/20 blur-3xl" aria-hidden="true"></div>

                <div class="relative w-full max-w-[460px]">
                    <div class="mb-6 flex justify-center lg:hidden">
                        <x-brand />
                    </div>

                    <div class="animate-rise rounded-3xl border border-slate-200/80 bg-white/85 p-6 shadow-card backdrop-blur-xl sm:p-8">
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-[11px] leading-relaxed text-slate-400">
                        &copy; {{ date('Y') }} FINORA. Data keuangan Anda terlindungi dan terisolasi per akun.
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
