<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk — Portal POLIBAN')</title>
    <meta name="description" content="Halaman masuk panel administrasi Portal Politeknik Negeri Banjarmasin.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-12">
        <aside class="relative hidden min-h-screen overflow-hidden bg-light-primary p-gutter-xl text-light-on-primary lg:col-span-5 lg:flex lg:flex-col lg:justify-between xl:col-span-6">
            <img src="{{ asset('images/hero_kampus_poliban.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25" width="1200" height="900">
            <div class="absolute inset-0 bg-light-primary/70" aria-hidden="true"></div>

            <div class="relative z-10 flex items-center gap-gutter-sm">
                <img src="{{ asset('images/logo_poliban.png') }}" alt="Logo Politeknik Negeri Banjarmasin" class="h-12 w-12 shrink-0 object-contain" width="48" height="48">
                <div class="flex flex-col">
                    <span class="font-title text-title-lg text-light-on-primary">Portal POLIBAN</span>
                    <span class="font-label text-label-sm text-accent">Politeknik Negeri Banjarmasin</span>
                </div>
            </div>

            <div class="relative z-10 flex max-w-xl flex-col gap-gutter-md">
                <span class="font-mono text-mono-sm uppercase tracking-wider text-accent">Panel Administrasi</span>
                <p class="font-headline text-headline-lg text-light-on-primary text-balance">
                    Kelola Informasi Kampus dalam Satu Portal Terpadu
                </p>
                <p class="font-body text-body-lg text-light-on-primary-container text-pretty">
                    Akses terbatas untuk Admin dan Editor dalam mengelola berita, pengumuman, dan konten resmi Politeknik Negeri Banjarmasin.
                </p>
            </div>

            <div class="relative z-10 flex items-center gap-gutter-sm font-mono text-mono-sm text-light-on-primary-container">
                <span class="material-symbols-outlined text-title-md text-accent" aria-hidden="true">lock</span>
                <span>Sesi aman dan dilindungi autentikasi</span>
            </div>
        </aside>

        <main id="main-content" tabindex="-1" class="flex min-h-screen flex-col justify-center bg-light-surface px-gutter-md py-gutter-xl sm:px-gutter-xl lg:col-span-7 lg:px-16 xl:col-span-6 focus:outline-none">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-gutter-xl flex items-center gap-gutter-sm lg:hidden">
                    <img src="{{ asset('images/logo_poliban.png') }}" alt="Logo Politeknik Negeri Banjarmasin" class="h-11 w-11 shrink-0 object-contain" width="44" height="44">
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-light-primary">Portal POLIBAN</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Panel Administrasi</span>
                    </div>
                </div>

                @yield('content')

                <div class="mt-gutter-xl border-t border-light-outline-variant pt-gutter-md">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs rounded-sm font-label text-label-sm text-light-secondary transition-colors duration-state-change ease-state-change hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Portal Publik</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
