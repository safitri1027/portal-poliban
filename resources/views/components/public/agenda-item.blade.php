@props(['item'])

@php
    $isAccent = $item['cta_variant'] === 'accent';
    $ctaClasses = $isAccent
        ? 'bg-accent text-on-accent hover:bg-light-secondary-container focus-visible:outline-accent'
        : 'border border-light-outline-variant bg-light-surface-container-low text-light-primary hover:bg-light-surface-container focus-visible:outline-light-primary';
    $badgeVariant = $item['badge_variant'] === 'accent' ? 'accent-light' : 'neutral';
@endphp

<article id="agenda-{{ $item['id'] }}" data-cat="{{ $item['category'] }}" {{ $attributes->merge(['class' => 'agenda-item p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-gutter-lg shadow-sm']) }}>
    <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-lg">
        <div class="w-20 h-20 rounded-md bg-light-primary text-light-on-primary flex flex-col items-center justify-center shrink-0">
            <span class="font-headline text-headline-md text-accent tabular-nums">{{ $item['day'] }}</span>
            <span class="font-mono text-mono-sm text-light-on-primary">{{ $item['month_year'] }}</span>
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <x-public.badge :variant="$badgeVariant">{{ $item['category_label'] }}</x-public.badge>
                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item['time'] }}</span>
            </div>
            <h2 class="font-title text-title-lg text-light-primary">{{ $item['title'] }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['meta'] }}</p>
        </div>
    </div>
    <a href="{{ $item['cta_url'] ?? 'mailto:humas@poliban.ac.id?subject='.rawurlencode($item['title']) }}"
        @if (str_starts_with($item['cta_url'] ?? '', 'http')) target="_blank" rel="noopener noreferrer" @endif
        class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded font-label text-label-lg shrink-0 self-start md:self-center transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 {{ $ctaClasses }}">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['cta_icon'] }}</span>
        {{ $item['cta_label'] }}
    </a>
</article>
