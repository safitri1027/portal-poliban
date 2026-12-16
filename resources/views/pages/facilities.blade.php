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
            @foreach ($facilities as $facility)
                <x-public.facility-card :facility="$facility" variant="full" heading-level="h2" />
            @endforeach
        </div>
    </section>
@endsection
