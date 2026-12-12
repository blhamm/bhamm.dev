@props([
    'name',
    'title',
    'file',
    'subtitle' => null,
    'show' => false,
])

{{--
    A modal drawn as one of the site's terminal windows: a title bar naming the file it "opens", a
    prompt heading, a body that scrolls on its own, and an optional footer slot that stays put.
--}}
<flux:modal
    name="{{ $name }}"
    variant="bare"
    :x-init="$show ? '$nextTick(() => $flux.modal(\'' . $name . '\').show())' : null"
    class="m-auto w-[calc(100%-2rem)] max-w-2xl p-0"
    x-on:modal-show="window.lenis?.stop()"
    x-on:modal-close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
    x-on:close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
>
    <div class="bg-pale-night-white dark:bg-pale-night-black text-pale-night-black/80 dark:text-pale-night-white/80 flex max-h-[calc(100dvh-2rem)] flex-col border border-zinc-200 shadow-[0_30px_80px_-30px_rgba(41,45,62,0.45)] dark:border-frame dark:shadow-[0_30px_80px_-30px_rgba(0,0,0,0.7)]">
        <div class="font-brand flex items-center gap-2 border-b border-zinc-200 py-1 pr-1 pl-4 text-xs dark:border-frame">
            <x-window-controls/>
            <span class="text-pale-night-black/50 dark:text-pale-night-white/50 flex-1 text-center md:text-[13px]">{{ $file }}</span>
            <flux:modal.close>
                <button type="button" aria-label="Close" class="text-pale-night-black/50 hover:text-pale-night-black dark:text-pale-night-white/50 dark:hover:text-pale-night-white grid size-10 cursor-pointer place-items-center transition-colors">
                    <flux:icon.x-mark variant="micro"/>
                </button>
            </flux:modal.close>
        </div>

        {{-- The body scrolls on its own and holds no controls, so it takes a tab stop.
             Otherwise a keyboard cannot move through it (WCAG 2.1.1). --}}
        <div tabindex="0" role="region" aria-labelledby="{{ $name }}-heading" class="terminal-scrollbar overflow-y-auto overscroll-contain px-5 py-6 text-sm leading-relaxed md:px-8 md:py-7" data-lenis-prevent>
            <h2 id="{{ $name }}-heading" class="font-brand text-pale-night-black dark:text-pale-night-white text-xl"><span class="pr-[0.25em] text-[#0090f7]" aria-hidden="true">&gt;</span>{{ $title }}</h2>
            @if ($subtitle)
                <p class="font-brand text-pale-night-black/50 dark:text-pale-night-white/50 mt-1 text-xs md:text-[13px]">{{ $subtitle }}</p>
            @endif

            <div class="mt-6">
                {{ $slot }}
            </div>
        </div>

        @isset($footer)
            <div class="flex flex-col border-t border-zinc-200 px-5 py-3 sm:flex-row sm:justify-end md:px-8 dark:border-frame">
                {{ $footer }}
            </div>
        @endisset
    </div>
</flux:modal>
