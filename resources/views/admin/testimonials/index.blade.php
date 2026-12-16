@extends('layouts.admin')

@section('title', 'Testimoni — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Testimoni'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" title="Testimoni" description="Kelola testimoni alumni, mahasiswa, dan mitra industri yang tampil di beranda.">
            <x-slot:actions>
                <x-public.button variant="primary" size="sm" :href="route('admin.testimonials.create')" icon="add">Tambah Testimoni</x-public.button>
            </x-slot:actions>
        </x-admin.page-header>

        <form method="GET" action="{{ route('admin.testimonials.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <div class="flex flex-1 flex-col gap-1.5">
                <label for="search-q" class="font-label text-label-sm text-light-secondary">Cari testimoni</label>
                <input id="search-q" type="search" name="q" value="{{ $query }}" maxlength="100" placeholder="Nama, jabatan, atau kutipan..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            </div>
            <div class="flex items-center gap-gutter-sm">
                <x-public.button variant="primary" type="submit" size="sm" icon="search">Cari</x-public.button>
                @if ($query !== '')
                    <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 font-label text-label-lg text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">Reset</a>
                @endif
            </div>
        </form>

        @if ($testimonials->isEmpty())
            <div class="flex flex-col items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
                <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">format_quote</span>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-light-primary">Belum ada testimoni</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tambahkan testimoni atau ubah kata kunci pencarian.</p>
                </div>
            </div>
        @else
            <div class="overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left">
                        <thead class="bg-light-surface-container-low font-label text-label-sm text-light-on-surface-variant">
                            <tr>
                                <th scope="col" class="px-4 py-3">Kutipan</th>
                                <th scope="col" class="px-4 py-3">Nama</th>
                                <th scope="col" class="px-4 py-3">Jabatan / Asal</th>
                                <th scope="col" class="px-4 py-3">Urutan</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant font-body text-body-md text-light-on-surface">
                            @foreach ($testimonials as $testimonial)
                                <tr>
                                    <td class="max-w-md px-4 py-3 align-top">
                                        <p class="text-pretty">&ldquo;{{ \Illuminate\Support\Str::limit($testimonial->quote, 110) }}&rdquo;</p>
                                    </td>
                                    <td class="px-4 py-3 align-top font-title text-title-md text-light-primary">{{ $testimonial->name }}</td>
                                    <td class="px-4 py-3 align-top">{{ $testimonial->role }}</td>
                                    <td class="px-4 py-3 align-top font-mono text-mono-sm tabular-nums">{{ $testimonial->sort_order }}</td>
                                    <td class="px-4 py-3 align-top">
                                        <x-public.badge :variant="$testimonial->is_published ? 'success' : 'neutral'">{{ $testimonial->is_published ? 'Terbit' : 'Draf' }}</x-public.badge>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex items-center justify-end gap-gutter-sm">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1.5 font-label text-label-sm text-light-primary hover:bg-light-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                                <span>Ubah</span>
                                            </a>
                                            <x-admin.delete-button :action="route('admin.testimonials.destroy', $testimonial)" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <x-public.pagination :paginator="$testimonials" label="testimoni" />
        @endif
    </div>
@endsection
