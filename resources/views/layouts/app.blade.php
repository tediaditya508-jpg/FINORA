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
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&family=plus+jakarta+sans:500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-full bg-slate-50 font-sans antialiased">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[300] focus:rounded-xl focus:bg-navy-950 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-card"
        >
            Lewati ke konten utama
        </a>

        <x-app-splash />
        <x-route-loader />

        @php
            $layoutUser = auth()->user();
            $layoutInitials = $layoutUser->initials;
            $layoutAvatar = $layoutUser->avatar_url;
            $layoutUnread = $layoutUser->unreadNotifications()->count();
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
                id="app-sidebar"
                class="app-sidebar fixed inset-y-0 left-0 z-50 max-w-[86vw] transform transition-transform duration-300 ease-out lg:translate-x-0"
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                aria-label="Sidebar FINORA"
            >
                @include('layouts.sidebar', ['unreadCount' => $layoutUnread])
            </aside>

            <div class="app-main flex min-h-screen min-w-0 flex-col">
                <header class="sticky top-0 z-30 flex h-16 items-center gap-2 border-b border-slate-200/80 bg-white/90 px-3 backdrop-blur-md sm:gap-3 sm:px-4 lg:hidden">
                    <button
                        type="button"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white p-2 text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-navy-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500 focus-visible:ring-offset-2"
                        @click="sidebarOpen = ! sidebarOpen"
                        :aria-expanded="sidebarOpen ? 'true' : 'false'"
                        aria-controls="app-sidebar"
                        aria-label="Buka menu"
                    >
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>

                    <div class="min-w-0 flex-1 overflow-hidden">
                        <x-brand />
                    </div>

                    <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                        <a
                            href="{{ route('notifications.index') }}"
                            class="relative flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-navy-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/60"
                            aria-label="Notifikasi{{ $layoutUnread > 0 ? ' ('.$layoutUnread.' belum dibaca)' : '' }}"
                        >
                            <x-icon name="bell" class="h-[18px] w-[18px]" />
                            @if ($layoutUnread > 0)
                                <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                    {{ $layoutUnread > 9 ? '9+' : $layoutUnread }}
                                </span>
                            @endif
                        </a>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-teal-500 to-emerald-500 text-xs font-bold text-white ring-1 ring-white/40 transition hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/60"
                            aria-label="Buka profil"
                        >
                            @if ($layoutAvatar)
                                <img src="{{ $layoutAvatar }}" alt="" class="h-full w-full object-cover">
                            @else
                                {{ $layoutInitials }}
                            @endif
                        </a>
                    </div>
                </header>

                <!-- Balanced desktop utility bar -->
                <header class="sticky top-0 z-30 hidden border-b border-slate-200/70 bg-white/80 backdrop-blur-xl lg:block">
                    <div class="relative mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6 lg:px-8">
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400">FINORA Workspace</p>
                            <p class="mt-0.5 truncate text-sm font-semibold text-navy-950">{{ $title ?? 'Dashboard' }}</p>
                        </div>

                        <div class="absolute bottom-0 left-0 h-px w-full bg-gradient-to-r from-transparent via-teal-500/40 to-transparent" aria-hidden="true"></div>

                        <div class="ml-auto flex shrink-0 items-center gap-1.5">
                            <span class="hidden items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50/80 px-3 py-1.5 text-xs font-medium text-slate-500 xl:inline-flex">
                                <x-icon name="calendar" class="h-3.5 w-3.5 text-teal-600" />
                                {{ now()->locale('id')->translatedFormat('d M Y') }}
                            </span>

                            <a
                                href="{{ route('notifications.index') }}"
                                class="relative flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-navy-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/60"
                                aria-label="Notifikasi{{ $layoutUnread > 0 ? ' ('.$layoutUnread.' belum dibaca)' : '' }}"
                            >
                                <x-icon name="bell" class="h-5 w-5" />
                                @if ($layoutUnread > 0)
                                    <span class="absolute right-1.5 top-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                        {{ $layoutUnread > 9 ? '9+' : $layoutUnread }}
                                    </span>
                                @endif
                            </a>

                            <span class="mx-1 h-6 w-px bg-slate-200" aria-hidden="true"></span>

                            <a
                                href="{{ route('profile.edit') }}"
                                class="group flex items-center gap-2.5 rounded-xl py-1.5 pl-1.5 pr-3 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/60"
                            >
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gradient-to-br from-teal-500 to-emerald-500 text-[11px] font-bold text-white ring-1 ring-white/40">
                                    @if ($layoutAvatar)
                                        <img src="{{ $layoutAvatar }}" alt="" class="h-full w-full object-cover">
                                    @else
                                        {{ $layoutInitials }}
                                    @endif
                                </span>
                                <span class="min-w-0 max-w-[10rem]">
                                    <span class="block truncate text-xs font-semibold text-navy-950 group-hover:text-teal-700">{{ $layoutUser->name }}</span>
                                    <span class="block truncate text-[11px] text-slate-400">{{ $layoutUser->email }}</span>
                                </span>
                            </a>
                        </div>
                    </div>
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
