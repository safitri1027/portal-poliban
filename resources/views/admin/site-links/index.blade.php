@extends('layouts.admin')

@section('title', 'Tautan Sistem Informasi — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Tautan Sistem Informasi'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" title="Tautan Sistem Informasi" description="Kelola tautan layanan yang tampil pada kolom Layanan & Tautan Penting di footer portal.">
            <x-slot:actions>
                <x-public.button variant="primary" size="sm" :href="route('admin.site-links.create')" icon="add">Tambah Tautan</x-public.button>
            </x-slot:actions>
        </x-admin.page-header>

        <form method="GET" action="{{ route('admin.site-links.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="search-q" class="font-label text-label-sm text-light-secondary">Cari tautan</label>
                <input id="search-q" type="search" name="q" value="{{ $query }}" maxlength="100" placeholder="Label, URL, atau grup..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <x-public.button variant="primary" type="submit" size="sm" icon="search">Cari</x-public.button>
                @if ($query !== '')
                    <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">Reset</a>
                @endif
            </div>
        </form>

        @if ($links->isEmpty())
            <div class="flex flex-col items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">link</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-light-primary">Belum ada tautan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan tautan layanan atau ubah kata kunci pencarian.</p>
                </div>
            </div>
        @else
            <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3">Label</th>
                                <th scope="col" class="px-4 py-3">URL</th>
                                <th scope="col" class="px-4 py-3">Grup</th>
                                <th scope="col" class="px-4 py-3">Urutan</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                            @foreach ($links as $link)
                                <tr>
                                    <td class="px-4 py-3 align-top font-title text-title-md text-light-primary">{{ $link->label }}</td>
                                    <td class="max-w-xs truncate px-4 py-3 align-top font-mono text-mono-sm text-light-on-surface-variant">{{ $link->url }}</td>
                                    <td class="px-4 py-3 align-top">{{ $link->group }}</td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm tabular-nums">{{ $link->sort_order }}</td>
                                    <td class="px-4 py-3 align-top">
                                        <x-public.badge :variant="$link->is_active ? 'success' : 'neutral'">{{ $link->is_active ? 'Aktif' : 'Nonaktif' }}</x-public.badge>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-gutter-sm">
                                            <a href="{{ route('admin.site-links.edit', $link) }}" class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                                <span>Ubah</span>
                                            </a>
                                            <x-admin.delete-button :action="route('admin.site-links.destroy', $link)" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <x-public.pagination :paginator="$links" label="tautan" />
        @endif
    </div>
@endsection
