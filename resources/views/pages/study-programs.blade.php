@extends('layouts.public')

@section('title', 'Program Studi — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Daftar program studi Diploma III dan Sarjana Terapan (D4) di lima jurusan Politeknik Negeri Banjarmasin.')

@section('content')
    <x-public.page-banner
        eyebrow="AKADEMIK POLIBAN"
        title="Daftar Program Studi"
        description="Pilihan program studi jenjang Diploma II, Diploma III, dan Sarjana Terapan (D4) pada lima jurusan unggulan di Politeknik Negeri Banjarmasin."
    />

    <section class="bg-light-surface py-gutter-xl md:py-section" x-data="programFilter(@js($counts))">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-xl">
            <div>
                <div role="tablist" aria-label="Filter Jurusan" class="flex flex-wrap items-center gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                    @foreach ($departments as $department)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="is('{{ $department['key'] }}') ? 'true' : 'false'"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            @click="set('{{ $department['key'] }}')"
                            :class="{
                                'bg-light-primary text-light-on-primary': is('{{ $department['key'] }}'),
                                'bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary': ! is('{{ $department['key'] }}')
                            }"
                            class="px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary {{ $loop->first ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }}"
                        >
                            <span class="font-label text-label-lg">{{ $department['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <p class="pt-gutter-md font-body text-body-md text-light-on-surface-variant" aria-live="polite">
                    Menampilkan
                    <span class="font-label text-label-lg text-light-primary tabular-nums" x-text="counts[filter] ?? 0">{{ $counts['all'] }}</span>
                    program studi
                </p>
            </div>

            <div id="prodi-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($programs as $program)
                    <x-public.program-card
                        :program="$program"
                        x-show="filter === 'all' || filter === '{{ $program['dept'] }}'"
                    />
                @empty
                    <p class="md:col-span-3 p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                        Belum ada program studi yang tersedia.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
