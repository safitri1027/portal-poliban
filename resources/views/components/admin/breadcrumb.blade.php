@props(['items'])

<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-light-on-surface-variant">
    @foreach ($items as $item)
        @if (! $loop->last && ! empty($item['url']))
            <a href="{{ $item['url'] }}" class="rounded-sm transition-colors duration-state-change ease-state-change hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">{{ $item['label'] }}</a>
            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
        @else
            <span @if ($loop->last) aria-current="page" @endif class="{{ $loop->last ? 'text-light-primary' : '' }}">{{ $item['label'] }}</span>
            @if (! $loop->last)
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
            @endif
        @endif
    @endforeach
</nav>
