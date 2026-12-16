@props(['testimonial'])

<blockquote class="h-full p-gutter-lg rounded-md bg-light-primary-container border border-light-on-primary-container/20 flex flex-col justify-between gap-gutter-lg">
    <p class="font-body text-body-md text-light-on-primary-container text-pretty">
        {{ $testimonial['quote'] }}
    </p>
    <footer class="flex flex-col">
        <span class="font-title text-title-md text-light-on-primary">{{ $testimonial['name'] }}</span>
        <span class="font-label text-label-sm text-accent">{{ $testimonial['role'] }}</span>
    </footer>
</blockquote>
