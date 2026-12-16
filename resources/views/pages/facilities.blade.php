@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Fasilitas kampus Politeknik Negeri Banjarmasin: perpustakaan digital, bengkel manufaktur, laboratorium terpadu, auditorium, dan galeri investasi.')

@section('content')
    <x-public.page-banner
        eyebrow="INFRASTRUKTUR VOKASI"
        title="Fasilitas Kampus POLIBAN"
        description="Sarana pembelajaran praktik, laboratorium terapan, perpustakaan digital, serta fasilitas penunjang kegiatan kemahasiswaan berstandar nasional."
    />

    <section class="bg-light-surface py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @forelse ($facilities as $facility)
                <x-public.facility-card :facility="$facility" variant="full" heading-level="h2" />
            @empty
                <p class="md:col-span-2 lg:col-span-3 p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant font-body text-body-md text-light-on-surface-variant">
                    Belum ada data fasilitas.
                </p>
            @endforelse
        </div>
    </section>
@endsection
