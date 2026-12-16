@props(['department'])

<article {{ $attributes->merge(['class' => 'group h-full flex flex-col justify-between rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm hover:border-light-primary transition-colors duration-state-change ease-state-change']) }}>
    <div>
        <img src="{{ asset($department['image']) }}" alt="{{ $department['alt'] }}" class="w-full h-44 object-cover" loading="lazy">
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-light-secondary">{{ $department['count'] }}</span>
            <h3 class="font-title text-title-lg text-light-primary group-hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                {{ $department['title'] }}
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $department['description'] }}
            </p>
        </div>
    </div>
    <footer class="px-gutter-lg py-gutter-md border-t border-light-outline-variant flex items-center justify-between">
        <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $department['levels'] }}</span>
        <a href="{{ route('study-programs') }}"
            aria-label="Detail jurusan {{ $department['title'] }}"
            class="inline-flex items-center gap-gutter-xs rounded-sm font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
            <span class="font-label text-label-lg">Detail</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
