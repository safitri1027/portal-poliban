@php
    $portalLinks = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Profil & Visi Misi', 'route' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'study-programs'],
        ['label' => 'Berita Kampus', 'route' => 'news.index'],
        ['label' => 'Fasilitas', 'route' => 'facilities'],
        ['label' => 'Agenda Kegiatan', 'route' => 'agenda'],
    ];

    $serviceLinks = [
        ['label' => 'Sistem Informasi Akademik (SIAKAD)', 'route' => 'study-programs'],
        ['label' => 'Penerimaan Mahasiswa Baru (PMB)', 'route' => 'study-programs'],
        ['label' => 'UPA Perpustakaan & Repositori', 'route' => 'facilities'],
        ['label' => 'Pusat Penelitian & Pengabdian (P3M)', 'route' => 'profile'],
        ['label' => 'PPID & Layanan Informasi Publik', 'route' => 'agenda'],
    ];

    $footerLinkClass = 'rounded-sm font-body text-body-md text-light-on-primary-container hover:text-light-on-primary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
@endphp

<footer class="bg-light-primary text-light-on-primary border-t border-light-primary-container">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <img src="{{ asset('images/logo_poliban.png') }}" alt="Logo Politeknik Negeri Banjarmasin" class="w-11 h-11 object-contain shrink-0" width="44" height="44">
                <div class="flex flex-col">
                    <span class="font-title text-title-md text-light-on-primary">Politeknik Negeri Banjarmasin</span>
                    <span class="font-label text-label-sm text-accent">Vokasi Unggul &amp; Berdaya Saing</span>
                </div>
            </div>
            <p class="font-body text-body-md text-light-on-primary-container max-w-prose">
                Jl. Brigjen H. Hasan Basri, Pangeran, Kec. Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan 70123.
            </p>
            <div class="flex flex-col gap-gutter-xs text-light-on-primary-container">
                <span class="font-mono text-mono-sm">Telp: (0511) 3305052 | Email: humas@poliban.ac.id</span>
                <span class="font-mono text-mono-sm">Senin–Jumat: 07.30 – 16.00 WITA</span>
            </div>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-accent">Navigasi Portal</h3>
            <ul class="flex flex-col gap-gutter-xs">
                @foreach ($portalLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" class="{{ $footerLinkClass }}">{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h3 class="font-title text-title-md text-accent">Layanan &amp; Tautan Penting</h3>
            <ul class="flex flex-col gap-gutter-xs">
                @foreach ($serviceLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" class="{{ $footerLinkClass }}">{{ $link['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-light-primary-container bg-light-primary-container/50">
        <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-sm text-light-on-primary-container">
                © 2026 Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.
            </span>
            <span class="font-mono text-mono-sm text-accent">www.poliban.ac.id</span>
        </div>
    </div>
</footer>
