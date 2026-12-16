@extends('layouts.admin')

@section('title', 'Dashboard — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-xl">
        <section class="relative overflow-hidden rounded-lg bg-light-primary p-gutter-xl text-light-on-primary">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-accent">Dashboard</span>
            <h1 class="mt-2 font-headline text-headline-lg-mobile text-light-on-primary text-balance md:text-headline-lg">
                Selamat datang, {{ $user->name }}
            </h1>
            <p class="mt-gutter-sm max-w-3xl font-body text-body-lg text-light-on-primary-container text-pretty">
                @if ($user->isAdmin())
                    Anda masuk sebagai Admin. Anda dapat mengelola seluruh modul konten website serta manajemen pengguna Portal POLIBAN.
                @else
                    Anda masuk sebagai Editor. Anda memiliki akses untuk mengelola berita dan pengumuman kampus Portal POLIBAN.
                @endif
            </p>
            <div class="mt-gutter-lg flex flex-wrap items-center gap-gutter-sm">
                <x-public.badge variant="accent" padding="md" icon="verified_user">
                    Role: {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                </x-public.badge>
                <span class="font-mono text-mono-sm text-light-on-primary-container">{{ $user->email }}</span>
            </div>
        </section>

        <section class="flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-light-primary">Modul Pengelolaan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    @if ($user->isAdmin())
                        Seluruh modul konten Portal POLIBAN tersedia untuk role Admin.
                    @else
                        Modul yang tersedia untuk role Editor hanya berita dan pengumuman.
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 lg:grid-cols-3">
                @if ($user->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="group flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change ease-state-change hover:border-light-primary hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded bg-light-primary text-light-on-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">manage_accounts</span>
                            </span>
                            <x-public.badge variant="success" padding="sm">Tersedia</x-public.badge>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="font-title text-title-md text-light-primary">Manajemen Pengguna</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">Halaman khusus Admin untuk mengelola akun pengguna portal.</p>
                        </div>
                        <span class="mt-auto inline-flex items-center gap-gutter-xs font-label text-label-sm text-light-secondary group-hover:text-light-primary">
                            <span>Buka Manajemen Pengguna</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </span>
                    </a>
                @endif

                @foreach ($modules as $module)
                    <article class="flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded bg-light-surface-container text-light-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $module['icon'] }}</span>
                            </span>
                            <x-public.badge variant="neutral" padding="sm">Tahap 3</x-public.badge>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="font-title text-title-md text-light-primary">{{ $module['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $module['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="flex items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
            <span class="material-symbols-outlined mt-0.5 shrink-0 text-headline-md text-light-secondary" aria-hidden="true">info</span>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Fitur CRUD seluruh modul konten akan diaktifkan pada Tahap 3. Pada tahap ini panel hanya menyediakan autentikasi, pembatasan role, dan halaman manajemen pengguna untuk verifikasi hak akses.
            </p>
        </section>
    </div>
@endsection
