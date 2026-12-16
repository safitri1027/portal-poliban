@props([
    'news',
    'variant' => 'list',
])

@if ($variant === 'home')
    <a href="{{ route('news.show', $news['slug']) }}"
        class="h-full group flex flex-col rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden hover:border-light-primary transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
        <img src="{{ asset($news['image']) }}" alt="{{ $news['alt'] }}" class="w-full h-48 object-cover">
        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <span class="font-mono text-mono-sm text-light-secondary tabular-nums">{{ $news['date_upper'] }}</span>
            <h3 class="font-title text-title-lg text-light-primary group-hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                {{ $news['card_title'] }}
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                {{ $news['card_excerpt'] }}
            </p>
        </div>
    </a>
@else
    <article class="relative group h-full flex flex-col justify-between rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden shadow-sm hover:border-light-primary transition-colors duration-state-change ease-state-change focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-light-primary">
        <div>
            <img src="{{ asset($news['image']) }}" alt="{{ $news['alt'] }}" class="w-full h-48 object-cover" loading="lazy">
            <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <x-public.badge :variant="$news['category'] === 'Prestasi' || $news['category'] === 'Riset & Literasi' ? 'accent-light' : 'neutral'">
                        {{ $news['category'] }}
                    </x-public.badge>
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $news['date_short'] }}</span>
                </div>
                <h3 class="font-title text-title-lg text-light-primary group-hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                    <a href="{{ route('news.show', $news['slug']) }}" class="rounded-sm after:absolute after:inset-0 focus-visible:outline-none">
                        {{ $news['title'] }}
                    </a>
                </h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    {{ $news['excerpt'] }}
                </p>
            </div>
        </div>
        <footer class="px-gutter-lg py-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-sm text-light-secondary">{{ $news['rubric'] }}</span>
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary group-hover:text-light-secondary transition-colors duration-state-change ease-state-change">
                Baca Berita
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </span>
        </footer>
    </article>
@endif
