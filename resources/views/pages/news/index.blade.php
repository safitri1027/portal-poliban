@extends('layouts.public')

@section('title', 'Berita Kampus — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Berita dan publikasi kampus Politeknik Negeri Banjarmasin: prestasi mahasiswa, kerja sama industri, riset terapan, dan kegiatan resmi kampus.')

@section('content')
    <x-public.page-banner
        eyebrow="WARTA POLIBAN"
        title="Berita & Publikasi Kampus"
        description="Liputan terkini seputar prestasi mahasiswa, kerja sama industri, inovasi riset terapan, dan kegiatan resmi di lingkungan Politeknik Negeri Banjarmasin."
    />

    <section class="bg-light-surface py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
            <!-- Pencarian Berita -->
            <form method="GET" action="{{ route('news.index') }}" role="search" class="flex flex-col sm:flex-row gap-gutter-sm items-stretch sm:items-end">
                <div class="flex-1 flex flex-col gap-gutter-xs">
                    <label for="news-search" class="font-label text-label-sm text-light-secondary">Cari berita &amp; publikasi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-title-lg text-light-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                        <input
                            id="news-search"
                            name="q"
                            type="search"
                            value="{{ $query }}"
                            maxlength="100"
                            placeholder="Kata kunci, misalnya: wisuda, kerja sama, prestasi..."
                            class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-11 pr-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary"
                        >
                    </div>
                </div>
                <div class="flex items-center gap-gutter-sm">
                    <x-public.button variant="primary" type="submit" icon="search">Cari Berita</x-public.button>
                    @if ($query !== '')
                        <a href="{{ route('news.index') }}"
                            class="inline-flex items-center justify-center px-gutter-md py-3 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($query !== '')
                <p class="font-body text-body-md text-light-on-surface-variant -mt-gutter-md" role="status">
                    Hasil pencarian untuk
                    <span class="font-label text-label-lg text-light-primary">"{{ $query }}"</span>:
                    <span class="font-label text-label-lg text-light-primary tabular-nums">{{ $news->total() }}</span>
                    berita ditemukan.
                </p>
            @endif

            @if ($featured)
                <!-- Artikel Unggulan -->
                <article class="grid grid-cols-1 lg:grid-cols-12 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm">
                    <div class="lg:col-span-6">
                        <img src="{{ $featured['image'] }}" alt="{{ $featured['alt'] }}" class="w-full h-72 lg:h-full object-cover">
                    </div>
                    <div class="lg:col-span-6 p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap items-center gap-gutter-sm">
                                <x-public.badge variant="accent-light" padding="md">Berita Utama</x-public.badge>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $featured['date_long'] }}</span>
                            </div>
                            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                                <a href="{{ route('news.show', $featured['slug']) }}"
                                    class="rounded-sm hover:text-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                    {{ $featured['title'] }}
                                </a>
                            </h2>
                            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                                {{ $featured['excerpt'] }}
                            </p>
                        </div>
                        <div class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-secondary">{{ $featured['author'] }}</span>
                            <a href="{{ route('news.show', $featured['slug']) }}"
                                class="inline-flex items-center gap-gutter-xs rounded-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                                Baca Selengkapnya
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            @if ($news->isEmpty())
                <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col items-start gap-gutter-md">
                    <span class="material-symbols-outlined text-headline-lg text-light-secondary" aria-hidden="true">search_off</span>
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Berita tidak ditemukan</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                            @if ($query !== '')
                                Tidak ada berita yang cocok dengan kata kunci "{{ $query }}". Coba gunakan kata kunci lain atau lihat semua berita kampus.
                            @else
                                Belum ada berita yang dipublikasikan.
                            @endif
                        </p>
                    </div>
                    <x-public.button variant="tertiary" size="sm" :href="route('news.index')" icon="arrow_back">
                        Lihat Semua Berita
                    </x-public.button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($news as $item)
                        <x-public.news-card :news="$item" variant="list" />
                    @endforeach
                </div>

                <x-public.pagination :paginator="$news" />
            @endif
        </div>
    </section>
@endsection
