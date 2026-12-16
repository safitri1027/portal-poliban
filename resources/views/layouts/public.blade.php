<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Resmi Politeknik Negeri Banjarmasin')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin (POLIBAN) — informasi profil, program studi, fasilitas, berita, pengumuman, dan agenda kegiatan kampus.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <a href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded focus:bg-accent focus:px-gutter-md focus:py-2.5 focus:font-label focus:text-label-lg focus:text-on-accent focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-light-primary">
            Lewati ke konten utama
        </a>

        <x-public.navbar />

        <main id="main-content" tabindex="-1" class="flex-1 flex flex-col focus:outline-none">
            @yield('content')
        </main>

        <x-public.footer />
    </div>
</body>
</html>
