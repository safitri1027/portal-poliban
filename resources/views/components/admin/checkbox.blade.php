@props([
    'name',
    'label',
    'checked' => false,
    'hint' => null,
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $oldKey = str_replace(['[', ']'], ['.', ''], $name);
    $isChecked = (bool) old($oldKey, $checked);
@endphp

<div class="flex flex-col gap-1.5">
    <input type="hidden" name="{{ $name }}" value="0">
    <label for="{{ $id }}" class="inline-flex items-start gap-gutter-sm font-body text-body-md text-light-on-surface">
        <input
            id="{{ $id }}"
            type="checkbox"
            name="{{ $name }}"
            value="1"
            @checked($isChecked)
            {{ $attributes->merge(['class' => 'mt-0.5 h-5 w-5 rounded border-light-outline-variant text-light-primary focus:ring-light-primary']) }}
        >
        <span>
            <span class="block font-label text-label-lg text-light-primary">{{ $label }}</span>
            @if ($hint)
                <span class="block font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</span>
            @endif
        </span>
    </label>
    @error($name)
        <p class="font-label text-label-sm text-light-error">{{ $message }}</p>
    @enderror
</div>
