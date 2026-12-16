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
    <div class="flex min-h-screen flex-col">
        <a href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-50 focus:rounded focus:bg-accent focus:px-gutter-md focus:py-2.5 focus:font-label focus:text-label-lg focus:text-on-accent focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-light-primary">
            Lewati ke konten utama
        </a>

        <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface-container-lowest">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-gutter-sm px-gutter-md md:gap-gutter-md md:px-gutter-lg">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <img src="{{ asset('images/logo_poliban.png') }}" alt="Logo Politeknik Negeri Banjarmasin" class="h-9 w-9 shrink-0 object-contain" width="36" height="36">
                    <span class="flex flex-col leading-tight">
                        <span class="font-title text-title-md text-light-primary">Panel Admin</span>
                        <span class="hidden font-label text-label-sm text-light-on-surface-variant sm:block">Politeknik Negeri Banjarmasin</span>
                    </span>
                </a>

                <div class="flex items-center gap-gutter-sm md:gap-gutter-md">
                    <a href="{{ route('home') }}" class="hidden items-center gap-gutter-xs rounded-sm font-label text-label-sm text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary sm:inline-flex">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        <span class="hidden md:inline">Lihat Portal</span>
                    </a>

                    <div class="hidden flex-col items-end md:flex">
                        <span class="font-label text-label-sm text-light-primary">{{ auth()->user()->name }}</span>
                        <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ auth()->user()->email }}</span>
                    </div>

                    <x-public.badge :variant="auth()->user()->isAdmin() ? 'accent' : 'neutral'" padding="md">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }}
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

        <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
            <div class="mx-auto max-w-7xl px-gutter-md py-gutter-xl md:px-gutter-lg">
                @yield('content')
            </div>
        </main>

        <footer class="border-t border-light-outline-variant bg-light-surface-container-lowest">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-gutter-xs px-gutter-md py-gutter-md sm:flex-row md:px-gutter-lg">
                <span class="font-label text-label-sm text-light-on-surface-variant">© 2026 Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.</span>
                <span class="font-mono text-mono-sm text-light-on-surface-variant">Panel Konten Internal</span>
            </div>
        </footer>
    </div>
</body>
</html>
