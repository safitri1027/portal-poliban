@extends('layouts.admin')

@section('title', 'Program Studi — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Program Studi'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" title="Program Studi" description="Kelola daftar program studi yang tampil di halaman Program Studi dan beranda.">
            <x-slot:actions>
                <x-public.button variant="primary" size="sm" :href="route('admin.study-programs.create')" icon="add">Tambah Program Studi</x-public.button>
            </x-slot:actions>
        </x-admin.page-header>

        <form method="GET" action="{{ route('admin.study-programs.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="search-q" class="font-label text-label-sm text-light-secondary">Cari program studi</label>
                <input id="search-q" type="search" name="q" value="{{ $query }}" maxlength="100" placeholder="Nama, jurusan, jenjang, akreditasi..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <x-public.button variant="primary" type="submit" size="sm" icon="search">Cari</x-public.button>
                @if ($query !== '')
                    <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">Reset</a>
                @endif
            </div>
        </form>

        @if ($programs->isEmpty())
            <div class="flex flex-col items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">school</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-light-primary">Belum ada program studi</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan program studi atau ubah kata kunci pencarian.</p>
                </div>
            </div>
        @else
            <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left">
                        <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3">Program Studi</th>
                                <th scope="col" class="px-4 py-3">Jurusan</th>
                                <th scope="col" class="px-4 py-3">Jenjang</th>
                                <th scope="col" class="px-4 py-3">Akreditasi</th>
                                <th scope="col" class="px-4 py-3">Urutan</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                            @foreach ($programs as $program)
                                <tr>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-start gap-gutter-sm">
                                            @if ($program->imageUrl())
                                                <img src="{{ $program->imageUrl() }}" alt="" class="h-12 w-16 rounded border border-light-outline-variant object-cover">
                                            @endif
                                            <div class="flex flex-col gap-1">
                                                <span class="font-title text-title-md text-light-primary">{{ $program->name }}</span>
                                                <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $program->slug }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">{{ $program->department_name }}</td>
                                    <td class="px-4 py-3 align-top">{{ $program->degree }}</td>
                                    <td class="px-4 py-3 align-top">{{ $program->accreditation ?: '—' }}</td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm tabular-nums">{{ $program->sort_order }}</td>
                                    <td class="px-4 py-3 align-top">
                                        <x-public.badge :variant="$program->is_published ? 'success' : 'neutral'">{{ $program->is_published ? 'Terbit' : 'Draf' }}</x-public.badge>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-gutter-sm">
                                            <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                                <span>Ubah</span>
                                            </a>
                                            <x-admin.delete-button :action="route('admin.study-programs.destroy', $program)" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <x-public.pagination :paginator="$programs" label="program studi" />
        @endif
    </div>
@endsection
