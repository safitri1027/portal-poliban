@extends('layouts.public')

@section('title', 'Profil & Visi Misi — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Profil, sejarah, identitas, visi, misi, dan tujuan strategis Politeknik Negeri Banjarmasin sebagai perguruan tinggi vokasi negeri di Kalimantan Selatan.')

@section('content')
    <x-public.page-banner
        :eyebrow="$profile['banner']['eyebrow']"
        :title="$profile['banner']['title']"
        :description="$profile['banner']['description']"
    />

    <!-- Profil Institusi -->
    <section class="bg-light-surface-container-lowest py-gutter-xl md:py-section border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                    {{ $profile['history']['title'] }}
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    {{ $profile['history']['paragraphs'][0] ?? '' }}
                </p>
                @if (isset($profile['history']['paragraphs'][1]))
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        {{ $profile['history']['paragraphs'][1] }}
                    </p>
                @endif
                @foreach (array_slice($profile['history']['paragraphs'] ?? [], 2) as $paragraph)
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                @endforeach
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-sm">
                    @foreach ($profile['history']['stats'] as $stat)
                        <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs">
                            <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-5">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant">
                    <img src="{{ $profile['history']['image'] }}" alt="{{ $profile['history']['alt'] }}" class="w-full h-80 object-cover" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section class="bg-light-surface py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="p-gutter-xl rounded-lg bg-light-primary text-light-on-primary flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-headline-md text-accent" aria-hidden="true">{{ $profile['vision']['icon'] }}</span>
                    <span class="font-mono text-mono-sm text-accent">{{ $profile['vision']['eyebrow'] }}</span>
                </div>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-primary text-balance">
                    {{ filled($profile['vision']['text']) ? $profile['vision']['text'] : 'Visi institusi belum tersedia.' }}
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-xl">
                <article class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-lg">
                    <div class="flex items-center gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                        <span class="material-symbols-outlined text-headline-md text-light-secondary" aria-hidden="true">flag</span>
                        <h3 class="font-headline text-headline-md text-light-primary">Misi Institusi</h3>
                    </div>
                    <ol class="flex flex-col gap-gutter-md list-decimal pl-5 text-light-on-surface-variant font-body text-body-lg">
                        @forelse ($profile['missions'] as $mission)
                            <li class="text-pretty">{{ $mission }}</li>
                        @empty
                            <li class="list-none text-light-on-surface-variant">Belum tersedia.</li>
                        @endforelse
                    </ol>
                </article>

                <article class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-lg">
                    <div class="flex items-center gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                        <span class="material-symbols-outlined text-headline-md text-light-secondary" aria-hidden="true">track_changes</span>
                        <h3 class="font-headline text-headline-md text-light-primary">Tujuan Strategis</h3>
                    </div>
                    <ul class="flex flex-col gap-gutter-md text-light-on-surface-variant font-body text-body-lg">
                        @forelse ($profile['goals'] as $goal)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-lg text-light-secondary shrink-0 mt-1" aria-hidden="true">check_circle</span>
                                <span class="text-pretty">{{ $goal }}</span>
                            </li>
                        @empty
                            <li class="text-light-on-surface-variant">Belum tersedia.</li>
                        @endforelse
                    </ul>
                </article>
            </div>
        </div>
    </section>
@endsection
