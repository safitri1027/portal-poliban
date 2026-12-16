@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Manajemen Pengguna'],
        ]" />

        <x-admin.page-header eyebrow="Khusus Admin" title="Manajemen Pengguna" description="Kelola akun pengguna panel admin. Role Editor hanya dapat mengelola berita dan pengumuman, sedangkan role Admin dapat mengakses seluruh modul.">
            <x-slot:actions>
                <x-public.button variant="primary" size="sm" :href="route('admin.users.create')" icon="person_add">Tambah Pengguna</x-public.button>
            </x-slot:actions>
        </x-admin.page-header>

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
            <x-public.badge variant="neutral" padding="md" icon="shield_person">Akses Admin</x-public.badge>
        </section>

        <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="search-q" class="font-label text-label-sm text-light-secondary">Cari pengguna</label>
                <input id="search-q" type="search" name="q" value="{{ $query }}" maxlength="100" placeholder="Nama, email, atau role..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <x-public.button variant="primary" type="submit" size="sm" icon="search">Cari</x-public.button>
                @if ($query !== '')
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">Reset</a>
                @endif
            </div>
        </form>

        @if ($users->isEmpty())
            <div class="flex flex-col items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">group</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-light-primary">Pengguna tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tidak ada pengguna yang cocok dengan kata kunci "{{ $query }}".</p>
                </div>
            </div>
        @else
            <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3">Nama</th>
                                <th scope="col" class="px-4 py-3">Email</th>
                                <th scope="col" class="px-4 py-3">Role</th>
                                <th scope="col" class="px-4 py-3">Postingan</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-4 py-3 align-top">
                                        <span class="font-title text-title-md text-light-primary">{{ $user->name }}</span>
                                        @if ($user->is(auth()->user()))
                                            <x-public.badge variant="accent-light" class="ml-2">Anda</x-public.badge>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm text-light-on-surface-variant">{{ $user->email }}</td>
                                    <td class="px-4 py-3 align-top">
                                        <x-public.badge :variant="$user->isAdmin() ? 'accent' : 'neutral'">{{ $user->isAdmin() ? 'Admin' : 'Editor' }}</x-public.badge>
                                    </td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm tabular-nums">{{ $user->posts_count }}</td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-gutter-sm">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                                <span>Ubah</span>
                                            </a>
                                            @if (! $user->is(auth()->user()))
                                                <x-admin.delete-button :action="route('admin.users.destroy', $user)" />
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <x-public.pagination :paginator="$users" label="pengguna" />
        @endif
    </div>
@endsection
