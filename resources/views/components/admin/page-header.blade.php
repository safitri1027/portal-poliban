@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<div class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
    <div class="flex flex-col gap-gutter-xs">
        @if ($eyebrow)
            <span class="font-mono text-mono-sm uppercase tracking-wider text-light-secondary">{{ $eyebrow }}</span>
        @endif
        <h1 class="font-headline text-headline-lg-mobile text-light-primary text-balance md:text-headline-lg">{{ $title }}</h1>
        @if ($description)
            <p class="max-w-3xl font-body text-body-md text-light-on-surface-variant text-pretty">{{ $description }}</p>
        @endif
    </div>
    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-gutter-sm">{{ $actions }}</div>
    @endif
</div>
