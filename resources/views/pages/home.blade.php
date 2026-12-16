@extends('layouts.public')

@section('title', 'Beranda — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin (POLIBAN): informasi program studi vokasi, fasilitas kampus, berita terbaru, pengumuman, dan agenda kegiatan kampus.')

@section('content')
    <!-- Hero Section -->
    <section
        x-data="heroSlider({{ max(1, count($slides)) }})"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        @focusin="paused = true"
        @focusout="paused = false"
        @keydown.left.prevent="prev()"
        @keydown.right.prevent="next()"
        aria-roledescription="carousel"
        aria-label="Sorotan utama POLIBAN"
        class="relative bg-light-primary text-light-on-primary overflow-hidden"
    >
        <div class="absolute inset-0" aria-hidden="true">
            @foreach ($slides as $index => $slide)
                <div x-show="active === {{ $index }}" class="absolute inset-0" @if ($index > 0) x-cloak @endif>
                    <img src="{{ $slide['image'] }}" alt="" class="w-full h-full object-cover" @if ($index === 0) fetchpriority="high" @endif>
                    <div class="absolute inset-0 bg-light-primary/80"></div>
                </div>
            @endforeach
        </div>

        <div class="relative max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-xl md:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                @forelse ($slides as $index => $slide)
                    <div x-show="active === {{ $index }}" class="flex flex-col gap-gutter-lg" @if ($index > 0) x-cloak @endif>
                        <div>
                            <x-public.badge variant="accent" padding="md" :icon="$slide['badge_icon']" role="status">
                                {{ $slide['badge'] }}
                            </x-public.badge>
                        </div>

                        @if ($index === 0)
                            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                                {{ $slide['title'] }}
                            </h1>
                        @else
                            <p class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                                {{ $slide['title'] }}
                            </p>
                        @endif

                        <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                            {{ $slide['description'] }}
                        </p>

                        <div class="flex flex-wrap items-center gap-gutter-md">
                            <x-public.button variant="secondary" :href="route('study-programs')" icon="school">
                                Jelajahi Program Studi
                            </x-public.button>
                            <x-public.button variant="tertiary-dark" :href="route('profile')">
                                Profil Institusi
                            </x-public.button>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col gap-gutter-lg">
                        <div>
                            <x-public.badge variant="accent" padding="md" icon="verified" role="status">
                                Portal Resmi Kampus
                            </x-public.badge>
                        </div>
                        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                            Politeknik Negeri Banjarmasin
                        </h1>
                        <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                            Pendidikan vokasi unggul dan berdaya saing di bidang sains terapan.
                        </p>
                        <div class="flex flex-wrap items-center gap-gutter-md">
                            <x-public.button variant="secondary" :href="route('study-programs')" icon="school">
                                Jelajahi Program Studi
                            </x-public.button>
                            <x-public.button variant="tertiary-dark" :href="route('profile')">
                                Profil Institusi
                            </x-public.button>
                        </div>
                    </div>
                @endforelse

                @if (count($slides) > 1)
                    <div class="flex flex-wrap items-center gap-gutter-md">
                        <div class="flex items-center gap-gutter-sm">
                            <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                                class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-on-primary-container bg-light-primary-container text-light-on-primary hover:bg-light-primary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
                            </button>
                            <button type="button" @click="next()" aria-label="Slide berikutnya"
                                class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-on-primary-container bg-light-primary-container text-light-on-primary hover:bg-light-primary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                            </button>
                        </div>

                        <div class="flex items-center gap-gutter-sm" role="group" aria-label="Pilih slide sorotan">
                            @foreach ($slides as $index => $slide)
                                <button type="button" @click="go({{ $index }})"
                                    :aria-label="'Tampilkan slide ' + ({{ $index + 1 }})"
                                    :aria-current="active === {{ $index }} ? 'true' : 'false'"
                                    aria-label="Tampilkan slide {{ $index + 1 }}"
                                    aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                    :class="active === {{ $index }} ? 'w-6 bg-accent' : 'w-2.5 bg-light-on-primary-container/50 hover:bg-light-on-primary-container'"
                                    class="h-2 rounded-full transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent {{ $index === 0 ? 'w-6 bg-accent' : 'w-2.5 bg-light-on-primary-container/50' }}"></button>
                            @endforeach
                        </div>

                        <span class="font-mono text-mono-sm text-light-on-primary-container tabular-nums" aria-live="polite">
                            <span x-text="String(active + 1).padStart(2, '0')">01</span> / {{ str_pad((string) count($slides), 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-4 grid grid-cols-2 gap-gutter-md">
                @foreach ($stats as $stat)
                    <div class="p-gutter-lg rounded-md bg-light-primary-container border border-light-on-primary-container/20 flex flex-col gap-gutter-xs">
                        <span class="font-headline text-headline-lg-mobile md:text-headline-lg text-accent tabular-nums">{{ $stat['value'] }}</span>
                        <span class="font-label text-label-lg text-light-on-primary">{{ $stat['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Sambutan Pimpinan Kampus -->
    @if (filled($welcome['title']))
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                    <img src="{{ $welcome['image'] }}" alt="{{ $welcome['alt'] }}" class="w-full aspect-[3/4] object-cover object-top" loading="lazy">
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-mono text-mono-sm text-light-secondary">{{ $welcome['eyebrow'] }}</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                        {{ $welcome['title'] }}
                    </h2>
                </div>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    {{ $welcome['paragraphs'][0] ?? '' }}
                </p>
                @isset($welcome['paragraphs'][1])
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                        {{ $welcome['paragraphs'][1] }}
                    </p>
                @endisset
                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                    <div class="flex flex-col">
                        <span class="font-title text-title-md text-light-primary">{{ $welcome['name'] }}</span>
                        <span class="font-body text-body-md text-light-on-surface-variant">{{ $welcome['role'] }}</span>
                    </div>
                    <a href="{{ route('profile') }}"
                        class="inline-flex items-center gap-gutter-xs rounded-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        <span class="font-label text-label-lg">Baca Profil &amp; Visi Misi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Informasi Program Studi -->
    <section class="bg-light-surface py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-public.section-heading eyebrow="AKADEMIK &amp; JURUSAN" title="Informasi Program Studi">
                <x-slot:action>
                    <x-public.button variant="tertiary" size="sm" :href="route('study-programs')" icon-trailing="arrow_forward">
                        Lihat Semua {{ $totalPrograms }} Prodi
                    </x-public.button>
                </x-slot:action>
            </x-public.section-heading>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @forelse ($departments as $department)
                    <x-public.department-card :department="$department" />
                @empty
                    <p class="col-span-full p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                        Belum ada data program studi.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Berita Terbaru & Pengumuman Kampus -->
    <section class="bg-light-surface-container-low py-gutter-xl md:py-section border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <x-public.section-heading eyebrow="KABAR KAMPUS" title="Berita Terbaru">
                    <x-slot:action>
                        <a href="{{ route('news.index') }}"
                            class="inline-flex items-center gap-gutter-xs rounded-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                            <span class="font-label text-label-lg">Semua Berita</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </x-slot:action>
                </x-public.section-heading>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @forelse ($latestNews as $news)
                        <x-public.news-card :news="$news" variant="home" />
                    @empty
                        <p class="md:col-span-2 p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                            Belum ada berita terbaru.
                        </p>
                    @endforelse
                </div>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <x-public.section-heading eyebrow="INFORMASI RESMI" title="Pengumuman" />

                <div class="flex flex-col gap-gutter-sm">
                    @forelse ($announcements as $announcement)
                        <a href="{{ route('announcements.show', $announcement['slug']) }}"
                            class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change ease-state-change flex flex-col gap-gutter-xs focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <x-public.badge :variant="$announcement['badge_variant'] === 'accent' ? 'accent-light' : 'neutral'">{{ $announcement['category'] }}</x-public.badge>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $announcement['date'] }}</span>
                            </div>
                            <h3 class="font-title text-title-md text-light-primary">{{ $announcement['title'] }}</h3>
                        </a>
                    @empty
                        <p class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                            Belum ada pengumuman terbaru.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Kampus -->
    <section class="bg-light-surface py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-public.section-heading eyebrow="SARANA & PRASARANA" title="Fasilitas Kampus Modern">
                <x-slot:action>
                    <a href="{{ route('facilities') }}"
                        class="inline-flex items-center gap-gutter-xs rounded-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        <span class="font-label text-label-lg">Jelajahi Semua Fasilitas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </x-slot:action>
            </x-public.section-heading>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($homeFacilities as $facility)
                    <x-public.facility-card :facility="$facility" variant="simple" heading-level="h3" />
                @empty
                    <p class="md:col-span-3 p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                        Belum ada data fasilitas.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimoni -->
    <section class="bg-light-primary text-light-on-primary py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
            <x-public.section-heading eyebrow="SUARA ALUMNI & MITRA" title="Testimoni Lulusan & Mitra Industri" :dark="true" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($testimonials as $testimonial)
                    <x-public.testimonial-card :testimonial="$testimonial" />
                @empty
                    <p class="md:col-span-3 p-gutter-lg rounded-md bg-light-primary-container border border-light-on-primary-container/20 font-body text-body-md text-light-on-primary-container">
                        Belum ada testimoni.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
