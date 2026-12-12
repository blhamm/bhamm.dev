@php
    /** @var array<int, array{key: string, title: string, summary: string, eyebrow: string, headline: string, description: string, specs: array<int, array{title: string, body: string}>, tags: array<int, string>, accentClass: string, accentColor: string}> $areas */
    $areas = config('expertise.areas');
@endphp

<div
    x-data="expertiseExplorer(@js(['keys' => array_column($areas, 'key'), 'colors' => array_column($areas, 'accentColor', 'key')]))"
    class="relative z-10 mx-auto grid w-full max-w-7xl gap-px border-t border-zinc-200 bg-zinc-200 lg:grid-cols-[minmax(0,25rem)_minmax(0,1fr)] lg:grid-rows-[auto_1fr_auto] lg:gap-y-0 min-[1360px]:border-x dark:border-frame dark:bg-frame"
>
    <x-expertise-explorer.area-list :areas="$areas"/>

    {{-- Marker on the hairline between the list and the panel, level with the selected row (desktop) --}}
    <svg
        aria-hidden="true"
        x-show="connector.visible"
        x-cloak
        data-expertise-connector
        class="pointer-events-none absolute top-0 z-20 hidden w-[3px] -translate-x-px overflow-visible lg:block"
        :style="`left: ${connector.left}px; height: ${connector.height}px; color: ${colors[selected]}; transition: color 300ms ease-out;`"
        fill="none"
    >
        <rect x="0" :y="connector.top" width="3" :height="connector.size" fill="currentColor"/>
    </svg>

    {{-- Detail panel. On desktop every panel shares one cell and the unselected ones are only
         invisible, so the explorer keeps the tallest panel's height and the page below doesn't
         jump when switching areas. Phones show one panel at a time, so there they're display: none. --}}
    {{-- On phones a sideways swipe steps through the areas. touch-action hands horizontal moves to the swipe and keeps vertical scrolling and pinch zoom native. --}}
    <div
        x-ref="detail"
        id="expertise-detail"
        :class="open && 'max-lg:flex!'"
        x-on:touchstart.passive="swipeStart($event)"
        x-on:touchend="swipeEnd($event)"
        x-on:touchcancel="swipe = null"
        class="flex min-w-0 flex-col max-lg:hidden max-lg:touch-pan-y max-lg:touch-pinch-zoom max-lg:overflow-x-clip lg:col-start-2 lg:row-span-3 lg:grid lg:grid-rows-subgrid">
        @foreach ($areas as $area)
            <x-expertise-explorer.panel
                :area="$area"
                :previous="$areas[($loop->index - 1 + $loop->count) % $loop->count]"
                :next="$areas[($loop->index + 1) % $loop->count]"
                :hidden="! $loop->first"
            />
        @endforeach
    </div>
</div>
