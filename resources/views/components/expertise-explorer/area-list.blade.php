@props(['areas'])

{{-- The terminal list: one tab per area, arrow keys to browse, and what's being learned now at the foot. --}}
<div :class="open && 'max-lg:hidden'" class="font-brand flex flex-col overflow-hidden bg-pale-night-white lg:col-start-1 lg:row-span-3 lg:grid lg:grid-rows-subgrid lg:overflow-visible dark:bg-pale-night-black">
    <div class="flex h-13 items-center gap-2 border-b border-zinc-200 px-5 dark:border-frame">
        <x-window-controls/>
        <span class="text-pale-night-black/40 dark:text-pale-night-white/40 ml-auto text-[13px] lg:hidden">{{ count($areas) }} areas</span>
        <div class="ml-auto hidden items-center gap-1 lg:flex" aria-hidden="true" data-keyboard-hint>
            <button type="button" tabindex="-1" aria-label="Previous area" x-on:click="focusArea(-1)" :class="pressed === -1 && 'translate-y-px text-pale-night-black! shadow-none! dark:text-pale-night-white!'" class="inline-flex size-5 cursor-pointer items-center justify-center rounded-md border border-pale-night-black/15 bg-white/70 text-pale-night-black/70 shadow-[0_1px_0_rgba(0,0,0,0.08)] transition hover:text-pale-night-black dark:border-white/15 dark:bg-white/5 dark:text-pale-night-white/75 dark:shadow-[0_1px_0_rgba(0,0,0,0.4)] dark:hover:text-pale-night-white">
                <flux:icon.arrow-up variant="micro" class="size-3"/>
            </button>
            <button type="button" tabindex="-1" aria-label="Next area" x-on:click="focusArea(1)" :class="pressed === 1 && 'translate-y-px text-pale-night-black! shadow-none! dark:text-pale-night-white!'" class="inline-flex size-5 cursor-pointer items-center justify-center rounded-md border border-pale-night-black/15 bg-white/70 text-pale-night-black/70 shadow-[0_1px_0_rgba(0,0,0,0.08)] transition hover:text-pale-night-black dark:border-white/15 dark:bg-white/5 dark:text-pale-night-white/75 dark:shadow-[0_1px_0_rgba(0,0,0,0.4)] dark:hover:text-pale-night-white">
                <flux:icon.arrow-down variant="micro" class="size-3"/>
            </button>
            <span class="text-pale-night-black/60 dark:text-pale-night-white/60 ml-1 text-[13px]">to browse</span>
        </div>
    </div>

    <div class="flex flex-1 flex-col gap-1 pt-4 pb-3">
        <p class="text-pale-night-black/85 dark:text-pale-night-white/85 mx-6 mb-2.5 text-sm">
            <span class="text-ink-green dark:text-pale-night-green">~/expertise</span>
            <span class="text-pale-night-black/40 dark:text-pale-night-white/40">$</span>
            ls areas/
        </p>

        <div
            role="tablist"
            aria-label="Expertise areas"
            aria-orientation="vertical"
            x-on:keydown.down.prevent="focusArea(1)"
            x-on:keydown.up.prevent="focusArea(-1)"
            x-on:keydown.home.prevent="focusArea('first')"
            x-on:keydown.end.prevent="focusArea('last')"
            class="flex flex-col gap-1"
        >
            @foreach ($areas as $area)
                <button
                    type="button"
                    role="tab"
                    id="expertise-tab-{{ $area['key'] }}"
                    aria-controls="expertise-panel-{{ $area['key'] }}"
                    :aria-selected="selected === '{{ $area['key'] }}'"
                    :tabindex="selected === '{{ $area['key'] }}' ? 0 : -1"
                    x-on:click="showArea('{{ $area['key'] }}')"
                    class="grid cursor-pointer grid-cols-[minmax(0,1fr)_1rem] items-start gap-x-3 px-6 py-2.5 text-left outline-none transition-colors not-aria-selected:hover:bg-pale-night-black/[2.5%] aria-selected:bg-pale-night-black/8 dark:not-aria-selected:hover:bg-white/[3.5%] dark:aria-selected:bg-white/10"
                >
                    <span class="flex min-w-0 flex-col gap-0.5">
                        <span
                            class="text-base leading-5.5"
                            :class="selected === '{{ $area['key'] }}' ? 'font-semibold text-pale-night-black dark:text-pale-night-white' : 'font-medium text-pale-night-black/90 dark:text-pale-night-white/90'"
                        >{{ $area['title'] }}</span>
                        <span class="text-pale-night-black/60 dark:text-pale-night-white/60 text-sm leading-5">
                            <span class="text-pale-night-black/45 dark:text-pale-night-white/45">//</span> {{ $area['summary'] }}
                        </span>
                    </span>
                    <flux:icon.chevron-right
                        variant="micro"
                        class="mt-0.5 size-4 lg:invisible"
                        x-bind:class="selected === '{{ $area['key'] }}' ? 'text-pale-night-black/80 dark:text-pale-night-white/80' : 'text-pale-night-black/35 dark:text-pale-night-white/35'"
                    />
                </button>
            @endforeach
        </div>
    </div>

    <x-expertise-explorer.currently-exploring/>
</div>
