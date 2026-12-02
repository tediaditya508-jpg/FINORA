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
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-slate-50 font-sans">
        <x-app-splash />
        <x-route-loader />

        <div class="flex min-h-screen">
            <aside class="relative hidden w-[46%] flex-col justify-between overflow-hidden bg-gradient-to-br from-navy-950 via-navy-950 to-[#0d2440] p-12 lg:flex xl:p-16">
                <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>

                <div class="relative">
                    <x-brand light />
                </div>

                <div class="relative max-w-md">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-300">Personal Savings Management</p>
                    <h1 class="mt-4 text-4xl font-semibold leading-tight tracking-tight text-white xl:text-[42px]">
                        Rencanakan tujuan.<br>
                        Wujudkan dengan<br>
                        <span class="text-blue-300">langkah terukur.</span>
                    </h1>
                    <p class="mt-5 text-sm leading-relaxed text-slate-400">
                        Kelola target tabungan, catat setoran dan penarikan, lalu pantau perkembangan finansial Anda dalam satu tempat.
                    </p>

                    <div class="mt-8 space-y-4">
                        @foreach ([['target', 'Target tabungan yang terstruktur'], ['report', 'Laporan dan grafik perkembangan'], ['shield', 'Data pribadi yang aman dan terpisah']] as [$icon, $label])
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/[0.06] text-blue-300 ring-1 ring-white/10">
                                    <x-icon :name="$icon" class="h-4 w-4" />
                                </span>
                                <span class="text-sm text-slate-300">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="relative text-[11px] tracking-wide text-slate-500">&copy; {{ date('Y') }} FINORA &middot; Your Savings, Your Future</p>
            </aside>

            <main class="flex flex-1 items-center justify-center px-5 py-10 sm:px-8">
                <div class="w-full max-w-md">
                    <div class="mb-8 flex justify-center lg:hidden">
                        <x-brand />
                    </div>

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8">
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-400">
                        &copy; {{ date('Y') }} FINORA. Data keuangan Anda terlindungi dan terisolasi per akun.
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
