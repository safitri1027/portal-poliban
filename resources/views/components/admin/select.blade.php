@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'required' => false,
    'hint' => null,
])

@php
    $id = 'field-'.str_replace(['[', ']', '.'], '-', $name);
    $oldKey = str_replace(['[', ']'], ['.', ''], $name);
    $current = old($oldKey, $selected);
@endphp

<div class="flex flex-col gap-1.5">
    <label for="{{ $id }}" class="font-label text-label-sm text-light-primary">
        {{ $label }}
        @if ($required)
            <span class="text-light-error" aria-hidden="true">*</span>
        @endif
    </label>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary']) }}
    >
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $current === (string) $value)>{{ $text }}</option>
        @endforeach
    </select>
    @if ($hint)
        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="font-label text-label-sm text-light-error">{{ $message }}</p>
    @enderror
</div>
