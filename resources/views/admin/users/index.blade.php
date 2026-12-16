@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
            <a href="{{ route('admin.dashboard') }}" class="rounded-sm transition-colors duration-state-change ease-state-change hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">Dashboard</a>
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
            <span aria-current="page" class="text-light-primary">Manajemen Pengguna</span>
        </nav>

        <div class="flex flex-col gap-gutter-sm">
            <span class="font-mono text-mono-sm uppercase tracking-wider text-light-secondary">Khusus Admin</span>
            <h1 class="font-headline text-headline-lg-mobile text-light-primary text-balance md:text-headline-lg">Manajemen Pengguna</h1>
            <p class="max-w-3xl font-body text-body-md text-light-on-surface-variant text-pretty">
                Halaman ini hanya dapat diakses oleh pengguna dengan role Admin. Role Editor tidak memiliki izin untuk membuka manajemen pengguna.
            </p>
        </div>

        <section class="flex flex-col justify-between gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg sm:flex-row sm:items-center">
            <div class="flex items-center gap-gutter-md">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded bg-light-surface-container text-light-primary">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">group</span>
                </span>
                <div class="flex flex-col">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Total pengguna terdaftar</span>
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $totalUsers }}</span>
                </div>
            </div>
            <x-public.badge variant="neutral" padding="md" icon="construction">CRUD Tahap 3</x-public.badge>
        </section>

        <section class="flex items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
            <span class="material-symbols-outlined mt-0.5 shrink-0 text-headline-md text-light-secondary" aria-hidden="true">admin_panel_settings</span>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Fitur tambah, ubah, dan hapus pengguna akan diimplementasikan pada Tahap 3. Pada tahap ini akses ke halaman manajemen pengguna dibatasi menggunakan middleware role dan Policy <span class="font-mono text-mono-sm">UserPolicy</span>.
            </p>
        </section>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs rounded-sm font-label text-label-sm text-light-secondary transition-colors duration-state-change ease-state-change hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>
@endsection
