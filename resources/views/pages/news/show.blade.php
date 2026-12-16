@extends('layouts.public')

@section('title', $news['title'].' — '.($eyebrow === 'PENGUMUMAN RESMI' ? 'Pengumuman POLIBAN' : 'Berita POLIBAN'))
@section('meta_description', \Illuminate\Support\Str::limit($news['excerpt'], 150))

@section('content')
    <x-public.page-banner
        eyebrow="{{ $eyebrow }}"
        :title="$news['title']"
        :description="$news['excerpt']"
    />

    <section class="bg-light-surface py-gutter-xl md:py-section border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <article class="lg:col-span-8 p-gutter-lg md:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <x-public.badge :variant="$news['category'] === 'Prestasi' || $news['category'] === 'Riset & Literasi' ? 'accent-light' : 'neutral'">
                        {{ $news['category'] }}
                    </x-public.badge>
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $news['date_long'] }}</span>
                    <span class="font-mono text-mono-sm text-light-outline" aria-hidden="true">•</span>
                    <span class="font-label text-label-sm text-light-secondary">{{ $news['author'] }}</span>
                    <span class="font-mono text-mono-sm text-light-outline" aria-hidden="true">•</span>
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $news['reading_time'] }} menit baca</span>
                </div>

                <div class="rounded-lg overflow-hidden border border-light-outline-variant">
                    <img src="{{ $news['image'] }}" alt="{{ $news['alt'] }}" class="w-full h-64 md:h-96 object-cover">
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @foreach ($news['content'] as $paragraph)
                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
                    <x-public.button variant="tertiary" size="sm" :href="$backUrl" icon="arrow_back">
                        {{ $backLabel }}
                    </x-public.button>
                    <span class="font-mono text-mono-sm text-light-secondary">Rubrik: {{ $news['rubric'] }}</span>
                </div>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg" aria-label="Berita terkait">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-mono-sm text-light-secondary">KABAR LAINNYA</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">{{ $relatedTitle }}</h2>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($related as $item)
                        @php
                            $itemUrl = ($item['type'] ?? 'news') === 'announcement'
                                ? route('announcements.show', $item['slug'])
                                : route('news.show', $item['slug']);
                        @endphp
                        <a href="{{ $itemUrl }}"
                            class="group p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change ease-state-change flex gap-gutter-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                            <img src="{{ $item['image'] }}" alt="{{ $item['alt'] }}" class="w-24 h-24 rounded object-cover shrink-0" loading="lazy">
                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-mono text-mono-sm text-light-secondary tabular-nums">{{ $item['date_short'] }}</span>
                                <h3 class="font-title text-title-md text-light-primary group-hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                                    {{ $item['title'] }}
                                </h3>
                            </div>
                        </a>
                    @empty
                        <p class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                            Belum ada konten lainnya.
                        </p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>
@endsection
