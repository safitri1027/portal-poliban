@props([
    'facility',
    'variant' => 'full',
    'headingLevel' => 'h2',
])

@if ($variant === 'simple')
    <article class="h-full flex flex-col rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['alt'] }}" class="w-full h-48 object-cover" loading="lazy">
        <div class="p-gutter-lg flex flex-col gap-gutter-xs">
            @if ($headingLevel === 'h3')
                <h3 class="font-title text-title-lg text-light-primary">{{ $facility['title'] }}</h3>
            @else
                <h2 class="font-title text-title-lg text-light-primary">{{ $facility['title'] }}</h2>
            @endif
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $facility['description'] }}
            </p>
        </div>
    </article>
@else
    <article class="h-full flex flex-col rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm">
        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['alt'] }}" class="w-full h-52 object-cover" loading="lazy">
        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-mono text-mono-sm text-light-secondary">{{ $facility['eyebrow'] }}</span>
                <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
            </div>
            @if ($headingLevel === 'h3')
                <h3 class="font-title text-title-lg text-light-primary">{{ $facility['title'] }}</h3>
            @else
                <h2 class="font-title text-title-lg text-light-primary">{{ $facility['title'] }}</h2>
            @endif
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $facility['description'] }}
            </p>
        </div>
    </article>
@endif
