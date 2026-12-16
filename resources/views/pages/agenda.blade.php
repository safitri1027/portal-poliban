@extends('layouts.public')

@section('title', 'Agenda Kegiatan — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Agenda kegiatan kampus Politeknik Negeri Banjarmasin: seminar, workshop, lomba, dan kegiatan mahasiswa.')

@section('content')
    <x-public.page-banner
        eyebrow="KALENDER KEGIATAN"
        title="Agenda Kegiatan Kampus"
        description="Jadwal seminar nasional, workshop sertifikasi kompetensi, kompetisi mahasiswa, dan agenda kemahasiswaan di Politeknik Negeri Banjarmasin."
    />

    <section class="bg-light-surface py-gutter-xl md:py-section" x-data="{ filter: 'all', counts: @js($counts) }">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
            <div>
                <div role="tablist" aria-label="Kategori Agenda" class="flex flex-wrap items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                    @foreach ($agendaTabs as $tab)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="filter === '{{ $tab['key'] }}' ? 'true' : 'false'"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            @click="filter = '{{ $tab['key'] }}'"
                            :class="{
                                'bg-light-primary text-light-on-primary': filter === '{{ $tab['key'] }}',
                                'bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary': filter !== '{{ $tab['key'] }}'
                            }"
                            class="px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary {{ $loop->first ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }}"
                        >
                            <span class="font-label text-label-lg">{{ $tab['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <p class="pt-gutter-md font-body text-body-md text-light-on-surface-variant" aria-live="polite">
                    Menampilkan
                    <span class="font-label text-label-lg text-light-primary tabular-nums" x-text="counts[filter] ?? 0">{{ $counts['all'] }}</span>
                    agenda kegiatan
                </p>
            </div>

            <div class="flex flex-col gap-gutter-md">
                @forelse ($agenda as $item)
                    <x-public.agenda-item
                        :item="$item"
                        x-show="filter === 'all' || filter === '{{ $item['category'] }}'"
                    />
                @empty
                    <p class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                        Belum ada agenda kegiatan.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
