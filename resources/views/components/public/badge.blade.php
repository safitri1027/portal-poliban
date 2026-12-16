@props([
    'variant' => 'accent-light',
    'padding' => 'sm',
    'icon' => null,
])

@php
    $variants = [
        'accent-light' => 'bg-accent-light text-on-accent',
        'neutral' => 'bg-light-surface-container text-light-primary',
        'accent' => 'bg-accent text-on-accent',
        'success' => 'bg-success text-on-success',
    ];

    $paddings = [
        'sm' => 'px-2.5 py-0.5',
        'md' => 'px-3 py-1',
        'prodi' => 'px-2.5 py-1',
    ];

    $classes = implode(' ', [
        'inline-flex items-center gap-gutter-xs rounded-full font-label text-label-sm',
        $variants[$variant] ?? $variants['accent-light'],
        $paddings[$padding] ?? $paddings['sm'],
    ]);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <span class="material-symbols-outlined text-label-lg" aria-hidden="true">{{ $icon }}</span>
    @endif
    {{ $slot }}
</span>
