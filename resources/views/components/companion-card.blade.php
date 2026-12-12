@props([
    'href',
    'name',
    'line',
])

{{-- One AI companion in the kit's ruled row. The whole cell is the link, so the mark is decorative. --}}
<a href="{{ $href }}" target="_blank" rel="noopener" {{ $attributes->class('bg-pale-night-white dark:bg-pale-night-black hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8') }}>
    <div class="flex h-10 items-center" aria-hidden="true">{{ $mark }}</div>
    <div>
        <h4 class="text-pale-night-black dark:text-pale-night-white text-base font-semibold">{{ $name }}</h4>
        <p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-1 text-sm leading-6">{{ $line }}</p>
    </div>
</a>
