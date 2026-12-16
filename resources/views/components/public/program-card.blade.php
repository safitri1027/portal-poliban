@props(['program'])

<article data-dept="{{ $program['dept'] }}" {{ $attributes->merge(['class' => 'prodi-card h-full flex flex-col justify-between rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm']) }}>
    <div>
        <img src="{{ asset($program['image']) }}" alt="{{ $program['alt'] }}" class="w-full h-48 object-cover" loading="lazy">
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <x-public.badge :variant="$program['degree_variant']" padding="prodi">{{ $program['degree'] }}</x-public.badge>
                <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $program['note'] }}</span>
            </div>
            <h2 class="font-title text-title-lg text-light-primary">{{ $program['title'] }}</h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $program['description'] }}
            </p>
        </div>
    </div>
    <footer class="px-gutter-lg py-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
        <span class="font-label text-label-sm text-light-secondary">{{ $program['department_name'] }}</span>
        <span class="font-mono text-mono-sm text-light-primary">{{ $program['duration'] }}</span>
    </footer>
</article>
