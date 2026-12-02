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

        @php
            $mobileInitials = \Illuminate\Support\Str::of(auth()->user()->name ?? 'FINORA')
                ->explode(' ')
                ->filter()
                ->take(2)
                ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                ->implode('') ?: 'F';
        @endphp

        <div
            x-data="{ sidebarOpen: false }"
            x-effect="document.body.classList.toggle('overflow-hidden', sidebarOpen)"
            @keydown.escape.window="sidebarOpen = false"
            @resize.window="if (window.innerWidth >= 1024) sidebarOpen = false"
            class="min-h-screen"
        >
            <div
                x-cloak
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-40 bg-navy-950/60 backdrop-blur-sm lg:hidden"
                @click="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            <aside
                class="fixed inset-y-0 left-0 z-50 w-72 max-w-[86vw] transform transition-transform duration-300 ease-out lg:translate-x-0"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                aria-label="Sidebar FINORA"
            >
                @include('layouts.sidebar')
            </aside>

            <div class="flex min-h-screen min-w-0 flex-col lg:pl-72">
                <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-md lg:hidden">
                    <button
                        type="button"
                        class="rounded-xl border border-slate-200 bg-white p-2 text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-navy-900"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu"
                    >
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>

                    <x-brand />

                    <a
                        href="{{ route('profile.edit') }}"
                        class="ml-auto flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-navy-900 to-blue-700 text-xs font-bold text-white"
                        aria-label="Buka profil"
                    >
                        {{ $mobileInitials }}
                    </a>
                </header>

                <main class="page-enter page-transition-target mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    <x-flash-message />

                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800" role="alert">
                            <div class="flex items-start gap-3">
                                <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                                <div>
                                    <p class="font-semibold">Periksa kembali input Anda.</p>
                                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-rose-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{ $slot }}
                </main>

                <footer class="border-t border-slate-200/70 px-4 py-5 text-center text-[11px] tracking-wide text-slate-400 sm:px-6 lg:px-8">
                    &copy; {{ date('Y') }} FINORA &middot; Your Savings, Your Future
                </footer>
            </div>
        </div>

        <x-confirm-delete-modal />
        <x-confirm-action-modal />
    </body>
</html>
