@extends('layouts.admin')

@section('title', 'Halaman Statis — Panel Admin POLIBAN')

@section('content')
    <div class="flex flex-col gap-gutter-lg">
        <x-admin.breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
            ['label' => 'Halaman Statis'],
        ]" />

        <x-admin.page-header eyebrow="Konten Portal" title="Halaman Statis" description="Kelola konten profil institusi, sambutan pimpinan, serta visi dan misi yang tampil di halaman publik." />

        <div class="grid grid-cols-1 gap-gutter-md md:grid-cols-3">
            @foreach ($pages as $item)
                <article class="flex h-full flex-col justify-between gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-start justify-between gap-gutter-sm">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded bg-light-surface-container text-light-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">article</span>
                            </span>
                            <x-public.badge :variant="$item['page']?->is_published ? 'success' : 'neutral'">
                                {{ $item['page']?->is_published ? 'Terbit' : 'Belum Diisi' }}
                            </x-public.badge>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h2 class="font-title text-title-lg text-light-primary">{{ $item['label'] }}</h2>
                            <span class="font-mono text-mono-sm text-light-secondary">/{{ $item['slug'] }}</span>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['page']?->title ?: 'Konten belum tersedia.' }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        @if ($item['page']?->updated_at)
                            <span class="font-mono text-mono-sm text-light-on-surface-variant">Diperbarui {{ $item['page']->updated_at->format('d/m/Y H:i') }}</span>
                        @endif
                        <a href="{{ route('admin.pages.edit', ['page' => $item['slug']]) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                            <span>Ubah {{ $item['label'] }}</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@endsection
