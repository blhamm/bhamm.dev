@props([
    'area',
    'previous',
    'next',
    'hidden' => false,
])

{{-- Alpine leaves server-rendered classes in place, so the shown panel overrides them. --}}
<div
    role="tabpanel"
    id="expertise-panel-{{ $area['key'] }}"
    aria-labelledby="expertise-tab-{{ $area['key'] }}"
    :class="selected === '{{ $area['key'] }}' ? 'max-lg:flex! lg:visible!' : 'max-lg:hidden! lg:invisible'"
    @class([
        'relative flex flex-1 flex-col overflow-hidden bg-pale-night-white p-6 sm:p-10 lg:col-start-1 lg:row-span-3 lg:row-start-1 lg:grid lg:grid-rows-subgrid lg:overflow-visible lg:p-0 dark:bg-pale-night-black',
        'max-lg:hidden lg:invisible' => $hidden,
    ])
>
    {{-- Path bar: with traffic lights and cd .. on phones; on desktop just the path, level with the list's bar. --}}
    <div class="font-brand -mx-6 -mt-6 mb-6 flex h-13 shrink-0 items-center gap-2 border-b border-zinc-200 px-5 sm:-mx-10 sm:-mt-10 sm:mb-10 lg:m-0 lg:px-10 dark:border-frame">
        <x-window-controls class="lg:hidden"/>
        <span class="text-pale-night-black/50 dark:text-pale-night-white/50 ml-3 min-w-0 truncate text-sm lg:ml-0">~/expertise/{{ $area['key'] }}</span>
        <button
            type="button"
            x-on:click="showList()"
            class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white ml-auto flex shrink-0 cursor-pointer lg:hidden items-center gap-1 text-sm transition-colors"
        >
            <flux:icon.chevron-left variant="micro" class="size-4"/>
            cd ..
        </button>
    </div>
    <div class="lg:px-10 lg:pt-8 lg:pb-8">
    <div class="grid gap-6 sm:grid-cols-[minmax(0,1fr)_11rem] sm:gap-10">
        <div>
            <p class="{{ $area['accentClass'] }} mb-3 text-[13px] font-bold tracking-[0.2em] uppercase">{{ $area['eyebrow'] }}</p>
            <h3 class="text-pale-night-black dark:text-pale-night-white mb-3 text-3xl leading-tight font-bold text-balance">{{ $area['headline'] }}</h3>
            <p class="text-pale-night-black/80 dark:text-pale-night-white/80 text-lg leading-7">{{ $area['description'] }}</p>
        </div>
        <div class="relative order-first mx-auto size-32 self-center sm:order-none sm:mx-0 sm:size-40 sm:justify-self-end" aria-hidden="true" data-expertise-art>
            <x-dynamic-component :component="'expertise.'.$area['key']"/>
        </div>
    </div>

    <dl class="mt-8 grid gap-x-10 gap-y-6 border-t border-zinc-200 pt-7 sm:grid-cols-2 lg:mb-auto lg:gap-y-8 lg:pt-8 dark:border-frame">
        @foreach ($area['specs'] as $spec)
            <div>
                <dt class="text-pale-night-black dark:text-pale-night-white mb-1 text-base font-semibold">{{ $spec['title'] }}</dt>
                <dd class="text-pale-night-black/60 dark:text-pale-night-white/60 text-base leading-6">{{ $spec['body'] }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Ruled off right under the specs it belongs to, rather than in the bottom band. --}}
    <div class="mt-8 border-t border-zinc-200 pt-7 lg:pt-8 dark:border-frame" data-toolbox>
        <p class="font-brand text-pale-night-black/60 dark:text-pale-night-white/60 mb-3 text-[13px] tracking-[0.2em] uppercase">Also in the toolbox</p>
        <div class="flex flex-wrap gap-2">
            @foreach ($area['tags'] as $tag)
                <x-tag subtle>{{ $tag }}</x-tag>
            @endforeach
        </div>
    </div>
    </div>

    {{-- Phones: step to the neighboring areas (wrapping around), or back to the list. --}}
    <div data-expertise-steps class="font-brand -mx-6 -mb-6 mt-8 flex items-center justify-between gap-3 border-t border-zinc-200 bg-pale-night-black/[2.5%] px-3 py-1 text-sm sm:-mx-10 sm:-mb-10 sm:px-7 lg:hidden dark:border-frame dark:bg-black/10">
        <button
            type="button"
            x-on:click="stepArea(-1)"
            aria-label="{{ $previous['key'] }}: previous area, {{ $previous['title'] }}"
            class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white flex min-h-11 min-w-0 cursor-pointer items-center gap-1 px-3 transition-colors"
        >
            <flux:icon.chevron-left variant="micro" class="size-4 shrink-0"/>
            <span class="truncate">{{ $previous['key'] }}</span>
        </button>
        <button
            type="button"
            x-on:click="showList()"
            aria-label="cd .., back to all areas"
            class="text-ink-green dark:text-pale-night-green flex min-h-11 shrink-0 cursor-pointer items-center px-3"
        >cd ..</button>
        <button
            type="button"
            x-on:click="stepArea(1)"
            aria-label="{{ $next['key'] }}: next area, {{ $next['title'] }}"
            class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white flex min-h-11 min-w-0 cursor-pointer items-center gap-1 px-3 transition-colors"
        >
            <span class="truncate">{{ $next['key'] }}</span>
            <flux:icon.chevron-right variant="micro" class="size-4 shrink-0"/>
        </button>
    </div>
</div>
