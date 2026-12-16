@props([
    'eyebrow',
    'title',
    'description' => null,
])

<section class="bg-light-primary text-light-on-primary py-gutter-xl border-b border-light-primary-container">
    <div class="max-w-7xl mx-auto px-gutter-md md:px-gutter-lg flex flex-col gap-gutter-sm">
        <span class="font-mono text-mono-sm text-accent">{{ $eyebrow }}</span>
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
            {{ $title }}
        </h1>
        @if ($description)
            <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                {{ $description }}
            </p>
        @endif
    </div>
</section>
