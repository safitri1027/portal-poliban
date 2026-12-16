<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — Portal POLIBAN')</title>
    <meta name="description" content="Panel administrasi Portal Politeknik Negeri Banjarmasin.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    @php
        $user = auth()->user();
        $navSections = [
            [
                'label' => 'Publikasi',
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                    ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.news.index', 'active' => 'admin.news.*'],
                    ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index', 'active' => 'admin.announcements.*'],
                ],
            ],
        ];

        if ($user?->isAdmin()) {
            $navSections[] = [
                'label' => 'Konten Portal',
                'items' => [
                    ['label' => 'Hero Slider', 'icon' => 'view_carousel', 'route' => 'admin.hero-slides.index', 'active' => 'admin.hero-slides.*'],
                    ['label' => 'Halaman Statis', 'icon' => 'article', 'route' => 'admin.pages.index', 'active' => 'admin.pages.*'],
                    ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*'],
                    ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*'],
                    ['label' => 'Testimoni', 'icon' => 'format_quote', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*'],
                    ['label' => 'Agenda Kegiatan', 'icon' => 'event', 'route' => 'admin.events.index', 'active' => 'admin.events.*'],
                    ['label' => 'Tautan SI', 'icon' => 'link', 'route' => 'admin.site-links.index', 'active' => 'admin.site-links.*'],
                ],
            ];
            $navSections[] = [
                'label' => 'Administrasi',
                'items' => [
                    ['label' => 'Manajemen Pengguna', 'icon' => 'manage_accounts', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                ],
            ];
        }
    @endphp

    <div class="flex min-h-screen flex-col" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <a href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:rounded focus:bg-accent focus:px-gutter-md focus:py-2.5 focus:font-label focus:text-label-lg focus:text-on-accent focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-light-primary">
            Lewati ke konten utama
        </a>

        <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface-container-lowest">
            <div class="mx-auto flex h-16 max-w-[1600px] items-center justify-between gap-gutter-sm px-gutter-md md:gap-gutter-md md:px-gutter-lg">
                <div class="flex items-center gap-gutter-sm md:gap-gutter-md">
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary lg:hidden"
                        aria-label="Buka menu navigasi admin"
                        aria-controls="admin-sidebar"
                        :aria-expanded="sidebarOpen ? 'true' : 'false'"
                        @click="sidebarOpen = true"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                    </button>

                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        <img src="{{ asset('images/logo_poliban.png') }}" alt="Logo Politeknik Negeri Banjarmasin" class="h-9 w-9 shrink-0 object-contain" width="36" height="36">
                        <span class="flex flex-col leading-tight">
                            <span class="font-title text-title-md text-light-primary">Panel Admin</span>
                            <span class="hidden font-label text-label-sm text-light-on-surface-variant sm:block">Politeknik Negeri Banjarmasin</span>
                        </span>
                    </a>
                </div>

                <div class="flex items-center gap-gutter-sm md:gap-gutter-md">
                    <a href="{{ route('home') }}" class="hidden items-center gap-gutter-xs rounded-sm font-label text-label-sm text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary sm:inline-flex">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        <span class="hidden md:inline">Lihat Portal</span>
                    </a>

                    <div class="hidden flex-col items-end md:flex">
                        <span class="font-label text-label-sm text-light-primary">{{ $user?->name }}</span>
                        <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $user?->email }}</span>
                    </div>

                    <x-public.badge :variant="$user?->isAdmin() ? 'accent' : 'neutral'" padding="md">
                        {{ $user?->isAdmin() ? 'Admin' : 'Editor' }}
                    </x-public.badge>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-label text-label-sm text-light-primary transition-colors duration-state-change ease-state-change hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
                        >
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span class="hidden sm:inline">Keluar</span>
                            <span class="sr-only sm:hidden">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <div class="mx-auto flex w-full max-w-[1600px] flex-1">
            <aside class="hidden w-64 shrink-0 border-r border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-lg lg:block">
                <x-admin.sidebar-nav :nav-sections="$navSections" />
            </aside>

            <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Navigasi admin">
                <div class="absolute inset-0 bg-light-primary/60" @click="sidebarOpen = false" aria-hidden="true"></div>
                <div id="admin-sidebar" class="absolute inset-y-0 left-0 flex w-72 max-w-[85vw] flex-col overflow-y-auto border-r border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
                    <div class="mb-gutter-md flex items-center justify-between">
                        <span class="font-title text-title-md text-light-primary">Navigasi Admin</span>
                        <button
                            type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
                            aria-label="Tutup menu navigasi admin"
                            @click="sidebarOpen = false"
                        >
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                        </button>
                    </div>
                    <x-admin.sidebar-nav :nav-sections="$navSections" />
                </div>
            </div>

            <main id="main-content" tabindex="-1" class="min-w-0 flex-1 focus:outline-none">
                <div class="mx-auto max-w-6xl px-gutter-md py-gutter-xl md:px-gutter-lg">
                    @if (session('success'))
                        <div class="mb-gutter-lg">
                            <x-admin.alert type="success">{{ session('success') }}</x-admin.alert>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>

        <footer class="border-t border-light-outline-variant bg-light-surface-container-lowest">
            <div class="mx-auto flex max-w-[1600px] flex-col items-center justify-between gap-gutter-xs px-gutter-md py-gutter-md sm:flex-row md:px-gutter-lg">
                <span class="font-label text-label-sm text-light-on-surface-variant">© 2026 Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.</span>
                <span class="font-mono text-mono-sm text-light-on-surface-variant">Panel Konten Internal</span>
            </div>
        </footer>
    </div>
</body>
</html>
