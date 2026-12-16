@props([
    'eyebrow',
    'title',
    'dark' => false,
])

<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <span class="font-mono text-mono-sm {{ $dark ? 'text-accent' : 'text-light-secondary' }}">{{ $eyebrow }}</span>
        <h2 {{ $attributes->merge(['class' => 'font-headline text-headline-lg-mobile md:text-headline-lg text-balance '.($dark ? 'text-light-on-primary' : 'text-light-primary')]) }}>
            {{ $title }}
        </h2>
    </div>

    @if (isset($action) && ! $action->isEmpty())
        <div class="shrink-0">
            {{ $action }}
        </div>
    @endif
</div>
