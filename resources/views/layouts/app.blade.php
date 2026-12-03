<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0b1729">

        <x-splash-boot />

        <script>
            (function () {
                try {
                    if (window.localStorage.getItem('finora.sidebar.collapsed') === '1') {
                        document.documentElement.classList.add('sidebar-collapsed');
                    }
                } catch (error) {
                    // localStorage can be unavailable in private browsing modes.
                }
            })();
        </script>

        <title>{{ isset($title) ? $title.' · FINORA' : 'FINORA · Personal Savings' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-slate-50 font-sans">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[300] focus:rounded-xl focus:bg-navy-950 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-card"
        >
            Lewati ke konten utama
        </a>

        <x-app-splash />
        <x-route-loader />

        @php
            $mobileInitials = auth()->user()->initials;
            $mobileAvatar = auth()->user()->avatar_url;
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
                class="app-sidebar fixed inset-y-0 left-0 z-50 max-w-[86vw] transform transition-transform duration-300 ease-out lg:translate-x-0"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                aria-label="Sidebar FINORA"
            >
                @include('layouts.sidebar')
            </aside>

            <div class="app-main flex min-h-screen min-w-0 flex-col">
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
                        href="{{ route('notifications.index') }}"
                        class="relative ml-auto flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm"
                        aria-label="Notifikasi"
                    >
                        <x-icon name="bell" class="h-[18px] w-[18px]" />
                        @php $mobileUnread = auth()->user()->unreadNotifications()->count(); @endphp
                        @if ($mobileUnread > 0)
                            <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">
                                {{ $mobileUnread > 9 ? '9+' : $mobileUnread }}
                            </span>
                        @endif
                    </a>

                    <a
                        href="{{ route('profile.edit') }}"
                        class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-navy-900 to-blue-700 text-xs font-bold text-white"
                        aria-label="Buka profil"
                    >
                        @if ($mobileAvatar)
                            <img src="{{ $mobileAvatar }}" alt="" class="h-full w-full object-cover">
                        @else
                            {{ $mobileInitials }}
                        @endif
                    </a>
                </header>

                <main id="main-content" tabindex="-1" class="page-enter page-transition-target mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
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
