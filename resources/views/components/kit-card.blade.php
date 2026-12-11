@props([
    'href' => null,
    'name',
    'line',
    'ring' => 'hover:ring-pale-night-blue/50',
    'nameClass' => '',
])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" target="_blank" rel="noopener" @endif
    {{ $attributes->class(['bg-pale-night-white dark:bg-pale-night-black flex min-h-52 flex-col gap-8 p-6 ring-inset transition-all hover:ring-2 sm:p-8 md:col-span-4', $ring]) }}
>
    {{-- Decorative when the whole card is the link. Bear & Obsidian have no card
         href, so their marks are the actual links and must stay focusable. --}}
    <div class="flex h-10 items-center gap-3" @if ($href) aria-hidden="true" @endif>
        {{ $mark }}
    </div>
    <div>
        <h3 class="text-pale-night-black dark:text-pale-night-white text-base font-semibold {{ $nameClass }}">{{ $name }}</h3>
        <p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-1 text-sm leading-6">{{ $line }}</p>
    </div>
</{{ $tag }}>
