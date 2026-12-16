@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Profil', 'route' => 'profile', 'active' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'study-programs', 'active' => 'study-programs'],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities', 'active' => 'facilities'],
        ['label' => 'Agenda', 'route' => 'agenda', 'active' => 'agenda'],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="if (open) { open = false; $nextTick(() => $refs.menuButton.focus()); }"
    class="sticky top-0 z-40 bg-light-primary text-light-on-primary border-b border-light-primary-container shadow-sm"
>
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}"
            class="flex items-center gap-gutter-sm shrink-0 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
            <img src="{{ asset('images/logo_poliban.png') }}" alt="Logo Politeknik Negeri Banjarmasin" class="w-11 h-11 object-contain shrink-0" width="44" height="44">
            <span class="flex flex-col">
                <span class="font-title text-title-md text-light-on-primary tracking-tight">POLIBAN</span>
                <span class="font-label text-label-sm text-light-on-primary-container">Politeknik Negeri Banjarmasin</span>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-xs">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['active']); @endphp
                <a href="{{ route($item['route']) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent {{ $isActive ? 'bg-light-primary-container text-accent' : 'text-light-on-primary hover:bg-light-primary-container' }}">
                    <span class="font-label text-label-lg">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            <a href="{{ route('study-programs') }}"
                class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded bg-accent text-on-accent hover:bg-light-secondary-container font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                <span class="font-label text-label-lg">Info PMB 2026</span>
            </a>

            <button
                x-ref="menuButton"
                id="mobile-menu-btn"
                type="button"
                :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                aria-label="Buka menu navigasi"
                :aria-expanded="open ? 'true' : 'false'"
                aria-expanded="false"
                aria-controls="mobile-nav"
                @click="open = !open"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary-container text-light-on-primary hover:bg-accent hover:text-on-accent transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
            >
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <nav
        id="mobile-nav"
        x-show="open"
        x-cloak
        aria-label="Navigasi Mobile"
        class="lg:hidden bg-light-primary-container border-t border-light-primary px-gutter-md py-gutter-md"
    >
        <div class="flex flex-col gap-gutter-xs">
            @foreach ($navItems as $item)
                @php $isActive = request()->routeIs($item['active']); @endphp
                <a href="{{ route($item['route']) }}"
                    @if ($isActive) aria-current="page" @endif
                    @click="open = false"
                    class="px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent {{ $isActive ? 'bg-light-primary text-accent' : 'text-light-on-primary hover:bg-light-primary' }}">
                    <span class="font-label text-label-lg">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>
</header>
