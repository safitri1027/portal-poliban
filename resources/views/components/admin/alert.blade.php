@props([
    'type' => 'success',
])

@php
    $styles = $type === 'error'
        ? 'border-light-error/40 bg-light-error/10 text-light-error'
        : 'border-success/40 bg-success/10 text-success';
    $icon = $type === 'error' ? 'error' : 'check_circle';
@endphp

<div role="status" {{ $attributes->merge(['class' => "flex items-start gap-gutter-sm rounded-md border px-gutter-md py-gutter-md font-body text-body-md {$styles}"]) }}>
    <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-lg" aria-hidden="true">{{ $icon }}</span>
    <div class="text-pretty">{{ $slot }}</div>
</div>
