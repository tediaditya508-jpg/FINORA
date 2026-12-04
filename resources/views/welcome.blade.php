<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1729">
        <meta name="description" content="FINORA — aplikasi pengelolaan tabungan pribadi untuk merencanakan target, mencatat transaksi, dan memantau perkembangan finansial.">

        <x-splash-boot />

        <title>FINORA — Personal Savings Management</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-slate-50 font-sans">
        <x-app-splash />
        <x-route-loader />

        <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur-md">
            <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <x-brand />

                <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                    <a href="#fitur" class="transition hover:text-navy-950">Fitur</a>
                    <a href="#cara-kerja" class="transition hover:text-navy-950">Cara kerja</a>
                    <a href="#keamanan" class="transition hover:text-navy-950">Keamanan</a>
                </nav>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                            Buka Dashboard
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                            Daftar gratis
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            <section class="relative overflow-hidden">
                <div class="pointer-events-none absolute inset-x-0 top-0 h-[520px] bg-gradient-to-b from-teal-50/80 to-transparent"></div>
                <div class="pointer-events-none absolute -right-24 top-24 h-96 w-96 rounded-full bg-teal-200/30 blur-3xl"></div>

                <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-teal-200/70 bg-white/80 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-700 shadow-sm">
                            <span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>
                            Personal Savings Management
                        </span>

                        <h1 class="mt-6 text-4xl font-semibold leading-[1.12] tracking-tight text-navy-950 sm:text-5xl lg:text-[52px]">
                            Kelola tabungan dengan
                            <span class="bg-gradient-to-r from-teal-600 to-emerald-500 bg-clip-text text-transparent">tujuan yang jelas.</span>
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600">
                            FINORA membantu Anda membuat target tabungan, mencatat setiap setoran dan penarikan,
                            serta memantau perkembangan finansial melalui laporan yang mudah dipahami.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn btn-primary px-6 py-3">
                                    Buka dashboard
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-primary px-6 py-3">
                                    Mulai menabung
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                                <a href="{{ route('login') }}" class="btn btn-secondary px-6 py-3">Saya sudah punya akun</a>
                            @endauth
                        </div>

                        <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-500">
                            @foreach (['Target tabungan terukur', 'Riwayat transaksi aman', 'Laporan dinamis'] as $item)
                                <span class="inline-flex items-center gap-2">
                                    <x-icon name="check-circle" class="h-4 w-4 text-emerald-500" />
                                    {{ $item }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-lg lg:mx-0">
                        <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-teal-500/10 to-emerald-400/10 blur-2xl"></div>

                        <div class="relative overflow-hidden rounded-3xl border border-white/60 bg-navy-950 p-5 shadow-card sm:p-6">
                            <div class="flex items-center justify-between">
                                <x-brand light />
                                <span class="rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-medium text-slate-300" title="Pratinjau ilustratif, bukan data akun Anda">Ilustrasi tampilan</span>
                            </div>

                            <div class="mt-6 rounded-2xl border border-white/10 bg-white/[0.06] p-5">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="text-[11px] text-teal-200">Total saldo tabungan</p>
                                        <p class="mt-1 text-2xl font-semibold text-white">Rp 12.450.000</p>
                                    </div>
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-500/20 text-teal-200">
                                        <x-icon name="wallet" class="h-4 w-4" />
                                    </span>
                                </div>
                                <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                                    <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-teal-300 to-emerald-400"></div>
                                </div>
                                <p class="mt-2 text-[10px] text-slate-400">Progres terhadap total target</p>
                            </div>

                            <div class="mt-4 space-y-3">
                                @foreach ([['Dana darurat', '78%', 'w-[78%]', 'bg-teal-500'], ['Laptop baru', '45%', 'w-[45%]', 'bg-emerald-400'], ['Liburan akhir tahun', '92%', 'w-[92%]', 'bg-emerald-400']] as [$name, $percent, $width, $color])
                                    <div class="rounded-xl border border-white/[0.07] bg-white/[0.03] p-3.5">
                                        <div class="flex items-center justify-between">
                                            <p class="text-xs font-medium text-white">{{ $name }}</p>
                                            <p class="text-[10px] font-semibold text-slate-300">{{ $percent }}</p>
                                        </div>
                                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10">
                                            <div class="h-full rounded-full {{ $width }} {{ $color }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 flex items-center justify-between rounded-xl bg-white/[0.04] px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-300">
                                        <x-icon name="deposit" class="h-3.5 w-3.5" />
                                    </span>
                                    <span class="text-[11px] text-slate-300">Setoran bulan ini</span>
                                </div>
                                <span class="text-xs font-semibold text-emerald-300">+ Rp 2.000.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="fitur" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-teal-600">Fitur utama</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-navy-950">Semua yang dibutuhkan untuk menabung lebih terarah</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">Dirancang sederhana agar Anda fokus pada tujuan finansial, bukan pada rumitnya pencatatan.</p>
                </div>

                <div class="mt-10 grid gap-5 md:grid-cols-3">
                    @foreach ([
                        ['target', 'Target tabungan', 'Tentukan nominal dan tanggal target. Pantau persentase progres serta sisa dana yang perlu dikumpulkan.'],
                        ['transactions', 'Transaksi terkontrol', 'Catat setoran dan penarikan dengan validasi saldo. Setiap transaksi terhubung ke target dan tersimpan permanen.'],
                        ['report', 'Laporan informatif', 'Lihat total setoran, penarikan, saldo keseluruhan, serta grafik perkembangan tabungan per periode.'],
                    ] as [$icon, $title, $description])
                        <div class="card p-6 transition duration-200 hover:-translate-y-1 hover:shadow-card">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-600 ring-1 ring-teal-100">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                            <h3 class="mt-5 text-base font-semibold text-navy-950">{{ $title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="cara-kerja" class="border-y border-slate-200/70 bg-white">
                <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                    <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-center">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-teal-600">Cara kerja</p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-navy-950">Tiga langkah sederhana</h2>
                            <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-500">
                                Mulai dari satu target, catat transaksi secara konsisten, lalu evaluasi perkembangan melalui laporan.
                            </p>
                        </div>

                        <div class="space-y-4">
                            @foreach ([
                                ['01', 'Buat target tabungan', 'Tentukan nama, nominal, dan tanggal target yang ingin dicapai.'],
                                ['02', 'Catat setoran dan penarikan', 'Setiap transaksi tersimpan pada target yang tepat dengan saldo yang tervalidasi.'],
                                ['03', 'Pantau laporan', 'Gunakan grafik dan ringkasan untuk mengevaluasi kebiasaan menabung Anda.'],
                            ] as [$number, $title, $description])
                                <div class="flex gap-4 rounded-2xl border border-slate-200/80 bg-slate-50/60 p-5">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-950 text-xs font-bold text-white">{{ $number }}</span>
                                    <div>
                                        <h3 class="text-sm font-semibold text-navy-950">{{ $title }}</h3>
                                        <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section id="keamanan" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-teal-900 px-6 py-10 text-white sm:px-10 lg:px-14 lg:py-14">
                    <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-teal-400/20 blur-3xl"></div>

                    <div class="relative grid gap-8 lg:grid-cols-[1.2fr_1fr] lg:items-center">
                        <div>
                            <div class="flex items-center gap-2 text-teal-300">
                                <x-icon name="shield" class="h-5 w-5" />
                                <p class="text-xs font-semibold uppercase tracking-[0.2em]">Keamanan data</p>
                            </div>
                            <h2 class="mt-4 text-2xl font-semibold tracking-tight sm:text-3xl">Data tabungan Anda hanya milik Anda.</h2>
                            <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-300">
                                Setiap query data dibatasi pada akun yang sedang login. Data antar pengguna tidak dapat saling diakses, dan operasi keuangan dijalankan secara konsisten.
                            </p>
                        </div>

                        <div class="grid gap-3">
                            @foreach (['Autentikasi Laravel Breeze', 'Proteksi CSRF aktif', 'Validasi server-side', 'Isolasi data per pengguna'] as $item)
                                <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.05] px-4 py-3">
                                    <x-icon name="check-circle" class="h-4 w-4 shrink-0 text-emerald-300" />
                                    <span class="text-sm text-slate-200">{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
                <div class="rounded-3xl border border-slate-200/80 bg-white p-8 text-center shadow-soft sm:p-12">
                    <h2 class="text-2xl font-semibold tracking-tight text-navy-950 sm:text-3xl">Siap mewujudkan target tabungan Anda?</h2>
                    <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-500">
                        Buat akun dan mulai kelola tabungan pribadi Anda dengan cara yang lebih terstruktur.
                    </p>
                    <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary px-6 py-3">
                                Buka dashboard
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary px-6 py-3">
                                Daftar gratis
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-secondary px-6 py-3">Masuk ke akun</a>
                        @endauth
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-200/70 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 sm:flex-row sm:px-6 lg:px-8">
                <x-brand />
                <p class="text-center text-xs text-slate-400">&copy; {{ date('Y') }} FINORA. Your Savings, Your Future.</p>
                <div class="flex items-center gap-4 text-xs font-medium text-slate-500">
                    @auth
                        <a href="{{ route('dashboard') }}" class="transition hover:text-navy-950">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="transition hover:text-navy-950">Masuk</a>
                        <a href="{{ route('register') }}" class="transition hover:text-navy-950">Daftar</a>
                    @endauth
                </div>
            </div>
        </footer>
    </body>
</html>
