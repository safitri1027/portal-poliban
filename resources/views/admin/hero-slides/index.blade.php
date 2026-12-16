@extends('layouts.admin')

@section('title', 'Hero Slider — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Hero Slider'],
        ]" />

        <x-admin.page-header eyebrow="Konten Beranda" title="Hero Slider" description="Kelola slide utama yang tampil di bagian paling atas halaman beranda.">
            <x-slot:actions>
                <x-public.button variant="primary" size="sm" :href="route('admin.hero-slides.create')" icon="add">Tambah Slide</x-public.button>
            </x-slot:actions>
        </x-admin.page-header>

        <form method="GET" action="{{ route('admin.hero-slides.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="search-q" class="font-label text-label-sm text-light-secondary">Cari slide</label>
                <input id="search-q" type="search" name="q" value="{{ $query }}" maxlength="100" placeholder="Judul, label, atau deskripsi..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <x-public.button variant="primary" type="submit" size="sm" icon="search">Cari</x-public.button>
                @if ($query !== '')
                    <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">Reset</a>
                @endif
            </div>
        </form>

        @if ($slides->isEmpty())
            <div class="flex flex-col items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">view_carousel</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-light-primary">Belum ada slide</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan slide agar sorotan utama beranda tampil maksimal.</p>
                </div>
            </div>
        @else
            <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3">Slide</th>
                                <th scope="col" class="px-4 py-3">Label</th>
                                <th scope="col" class="px-4 py-3">Urutan</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                            @foreach ($slides as $slide)
                                <tr>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-start gap-gutter-sm">
                                            @if ($slide->imageUrl())
                                                <img src="{{ $slide->imageUrl() }}" alt="" class="h-14 w-24 rounded border border-light-outline-variant object-cover">
                                            @endif
                                            <span class="font-title text-title-md text-light-primary">{{ $slide->title }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">{{ $slide->badge ?: '—' }}</td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm tabular-nums">{{ $slide->sort_order }}</td>
                                    <td class="px-4 py-3 align-top">
                                        <x-public.badge :variant="$slide->is_active ? 'success' : 'neutral'">{{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}</x-public.badge>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-gutter-sm">
                                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                                <span>Ubah</span>
                                            </a>
                                            <x-admin.delete-button :action="route('admin.hero-slides.destroy', $slide)" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <x-public.pagination :paginator="$slides" label="slide" />
        @endif
    </div>
@endsection
