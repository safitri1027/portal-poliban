@props(['navSections'])

<div class="flex flex-col gap-gutter-lg">
    @foreach ($navSections as $section)
        <div class="flex flex-col gap-1">
            <span class="px-3 pb-1 font-mono text-mono-sm uppercase tracking-wider text-light-on-surface-variant">{{ $section['label'] }}</span>
            @foreach ($section['items'] as $item)
                @php $isActive = request()->routeIs($item['active']); @endphp
                <a href="{{ route($item['route']) }}"
                    @if ($isActive) aria-current="page" @endif
                    class="flex items-center gap-gutter-sm rounded px-3 py-2.5 font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary {{ $isActive ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary' }}">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    @endforeach
</div>
