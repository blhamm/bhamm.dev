@php
    /*
     * A Laravel Cloud deploy, as the finale plays it. The steps follow what
     * Cloud does on cloud deploy: build the image, run the build and deploy
     * commands, then switch traffic. (This site actually ships on push.)
     */
    $steps = [
        ['label' => 'Building image', 'meta' => 'php 8.6 · 38s'],
        ['label' => 'composer install --no-dev', 'meta' => '6.2s'],
        ['label' => 'npm run build', 'meta' => 'vite · 4.1s'],
        ['label' => 'php artisan migrate --force', 'meta' => '3 migrations'],
        ['label' => 'Switching traffic', 'meta' => 'zero downtime'],
    ];
@endphp

{{--
    The sign-off: a deploy runs in a terminal as you scroll, goes live, and
    leaves a fresh prompt. The PHP elephant waits for the footer.

    The markup is the finished frame, so reduced motion and no-JS get the
    completed deploy; ship-it.js sets the opening state and drives the rest.

    Clipped sideways only: on short screens the window sits near the bottom
    edge, and clipping that edge cut its shadow off in a hard line.
--}}
<section
    data-ship-it
    aria-labelledby="ship-it-heading"
    class="relative h-(--stable-svh) w-full overflow-x-clip"
>
    <h2 id="ship-it-heading" class="sr-only">Ship It!</h2>
    <div data-ship-stage class="relative mx-auto flex h-full w-full max-w-7xl items-center justify-center px-4 pt-16 sm:px-6 lg:px-8 phone-landscape:items-start phone-landscape:pt-[4.5rem]">
        <div data-ship-enter class="font-brand text-pale-night-black/90 dark:text-pale-night-white/90 bg-pale-night-white dark:bg-pale-night-black relative w-full max-w-4xl border border-zinc-200 text-[13px] leading-7 shadow-[0_30px_80px_-30px_rgba(41,45,62,0.35)] md:text-lg md:leading-8 lg:text-[22px] lg:leading-10 phone-landscape:max-w-2xl phone-landscape:text-xs phone-landscape:leading-5 dark:border-frame dark:shadow-[0_30px_80px_-30px_rgba(0,0,0,0.6)]" aria-hidden="true">
            <div class="flex items-center gap-2 border-b border-zinc-200 px-4 py-3 leading-normal phone-landscape:py-2 dark:border-frame">
                <x-window-controls/>
                <span class="text-pale-night-black/50 dark:text-pale-night-white/50 flex-1 pr-12 text-center text-xs md:text-[13px]">bhamm.dev · zsh</span>
            </div>

            <div class="px-5 py-5 md:px-8 md:py-7 phone-landscape:py-3">
                <p class="whitespace-nowrap">
                    <span class="text-ink-green dark:text-pale-night-green">~/bhamm.dev</span>
                    <span class="text-pale-night-black/40 dark:text-pale-night-white/40">$</span>
                    <span data-ship-command data-text="cloud deploy bhamm-dev production">cloud deploy bhamm-dev production</span><span data-ship-caret class="bg-pale-night-black/70 dark:bg-pale-night-white/70 ml-px hidden h-[1.1em] w-[0.55em] translate-y-[0.2em]"></span>
                </p>
                <ol class="mt-2 space-y-0.5">
                    @foreach ($steps as $step)
                        <li data-ship-step class="grid grid-cols-[1.25rem_minmax(0,1fr)_auto] gap-x-2 md:grid-cols-[1.75rem_minmax(0,1fr)_auto]">
                            <span data-ship-icon class="text-ink-green dark:text-pale-night-green">✓</span>
                            <span class="truncate">{{ $step['label'] }}</span>
                            <span data-ship-meta class="text-pale-night-black/50 dark:text-pale-night-white/50 text-right tabular-nums">{{ $step['meta'] }}</span>
                        </li>
                    @endforeach
                </ol>
                <p data-ship-live class="mt-3 phone-landscape:mt-2">
                    <span class="bg-ink-green dark:bg-pale-night-green text-pale-night-white dark:text-pale-night-black px-1.5 font-bold">LIVE</span>
                    {{-- "production · 52s" is one unbreakable run, so on narrow phones the line wraps at an earlier word, never right before the duration. --}}
                    <span class="ml-2">bhamm.dev deployed to <span data-ship-live-tail class="whitespace-nowrap">production <span class="text-pale-night-black/50 dark:text-pale-night-white/50">· 52s</span></span></span>
                </p>
                <p data-ship-next class="mt-3 whitespace-nowrap phone-landscape:mt-2">
                    <span class="text-ink-green dark:text-pale-night-green">~/bhamm.dev</span>
                    <span class="text-pale-night-black/40 dark:text-pale-night-white/40">$</span>
                    <span class="ship-it-caret bg-pale-night-black/70 dark:bg-pale-night-white/70 inline-block h-[1.1em] w-[0.55em] translate-y-[0.2em]"></span>
                </p>
            </div>
        </div>
    </div>
</section>
