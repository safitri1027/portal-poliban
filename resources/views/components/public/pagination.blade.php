@props([
    'paginator',
    'label' => 'berita',
])

@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
    @endphp

    <nav aria-label="Navigasi halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Menampilkan
            <span class="font-label text-label-lg text-light-primary tabular-nums">{{ $paginator->firstItem() }}</span>–<span class="font-label text-label-lg text-light-primary tabular-nums">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-label text-label-lg text-light-primary tabular-nums">{{ $paginator->total() }}</span>
            {{ $label }}
        </p>

        <div class="flex flex-wrap items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-label text-label-lg opacity-50 cursor-not-allowed">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    Sebelumnya
                </a>
            @endif

            @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                @if ($page === $current)
                    <span aria-current="page" class="inline-flex items-center justify-center min-w-10 h-10 px-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg tabular-nums">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" aria-label="Halaman {{ $page }}"
                        class="inline-flex items-center justify-center min-w-10 h-10 px-3 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-lg tabular-nums transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    Berikutnya
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface-variant font-label text-label-lg opacity-50 cursor-not-allowed">
                    Berikutnya
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </span>
            @endif
        </div>
    </nav>
@endif
