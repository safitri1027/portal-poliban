@props([
    'name' => 'image',
    'label' => 'Gambar',
    'current' => null,
    'required' => false,
    'hint' => 'Format JPG, PNG, atau WEBP. Maksimal 2 MB.',
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-sm text-light-primary">
        {{ $label }}
        @if ($required)
            <span class="text-light-error" aria-hidden="true">*</span>
        @endif
    </label>
    @if ($current)
        <img src="{{ $current }}" alt="Pratinjau {{ strtolower($label) }}" class="h-28 w-44 rounded border border-light-outline-variant object-cover">
    @endif
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="file"
        accept="image/jpeg,image/png,image/webp"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-body text-body-md text-light-on-surface file:mr-3 file:rounded file:border-0 file:bg-light-primary file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-light-on-primary focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary']) }}
    >
    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }} Biarkan kosong untuk mempertahankan gambar saat ini.</p>
    @error($name)
        <p class="font-label text-label-sm text-light-error">{{ $message }}</p>
    @enderror
</div>
