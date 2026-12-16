@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'icon' => null,
    'iconTrailing' => null,
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-light-primary text-light-on-primary hover:bg-light-primary-container focus-visible:outline-light-primary',
        'secondary' => 'bg-accent text-on-accent hover:bg-light-secondary-container focus-visible:outline-accent',
        'tertiary' => 'border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low focus-visible:outline-light-primary',
        'tertiary-dark' => 'border border-light-on-primary-container bg-light-primary-container text-light-on-primary hover:bg-light-primary focus-visible:outline-light-on-primary',
    ];

    $sizes = [
        'md' => 'gap-gutter-sm px-gutter-lg py-3',
        'sm' => 'gap-gutter-xs px-gutter-md py-2.5',
    ];

    $classes = implode(' ', [
        'inline-flex items-center justify-center rounded font-label text-label-lg transition-colors duration-state-change ease-state-change',
        'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2',
        'disabled:opacity-50 disabled:cursor-not-allowed',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span class="font-label text-label-lg">{{ $slot }}</span>
        @if ($iconTrailing)
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $iconTrailing }}</span>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span class="font-label text-label-lg">{{ $slot }}</span>
        @if ($iconTrailing)
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $iconTrailing }}</span>
        @endif
    </button>
@endif
