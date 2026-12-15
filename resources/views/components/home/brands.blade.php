@php
    /*
     * Heights are optically balanced by eye: compact marks (Amex, Starbucks,
     * Emirates, Marriott) sit at 50px and heavy wordmarks (Uber, Chase, United)
     * come down, so each carries a similar visual weight. Phones scale by 2/3.
     * Tone evens out stroke density: sqrt(0.3 / mean alpha inside the logo),
     * clamped to 0.75–1.25, scales its opacity so solid marks like Amex sit
     * back and thin ones like Cathay come forward.
     */
    $brands = [
        ['src' => 'sized/American_Express_logo-knockout.webp', 'alt' => 'American Express', 'height' => 50, 'width' => 92, 'intrinsic' => 92, 'tone' => 0.75],
        ['src' => 'sized/Starbucks_Coffee_Logo-knockout.webp', 'alt' => 'Starbucks', 'height' => 50, 'width' => 92, 'intrinsic' => 92, 'tone' => 0.78],
        ['src' => 'sized/Uber_logo_2018.svg.webp', 'alt' => 'Uber', 'height' => 25, 'width' => 178, 'intrinsic' => 62, 'tone' => 0.89],
        ['src' => 'sized/Chase_logo_2007.svg.webp', 'alt' => 'Chase', 'height' => 20, 'width' => 268, 'intrinsic' => 50, 'tone' => 0.91],
        ['src' => 'United_logo-flat.svg', 'alt' => 'United Airlines', 'height' => 25, 'width' => 300, 'intrinsic' => 72, 'tone' => 1.11],
        ['src' => 'sized/Emirates_Logo.svg.webp', 'alt' => 'Emirates', 'height' => 50, 'width' => 122, 'intrinsic' => 84, 'tone' => 1.22],
        ['src' => 'sized/Marriott_hotels_logo14.svg.webp', 'alt' => 'Marriott', 'height' => 50, 'width' => 112, 'intrinsic' => 88, 'tone' => 1.01],
        ['src' => 'sized/Lufthansa_Logo_2018.svg.webp', 'alt' => 'Lufthansa', 'height' => 24, 'width' => 272, 'intrinsic' => 48, 'tone' => 1.08],
        ['src' => 'sized/Air_Canada_2017.svg.webp', 'alt' => 'Air Canada', 'height' => 21, 'width' => 322, 'intrinsic' => 42, 'tone' => 1.2],
        ['src' => 'sized/Singapore_Airlines_Logo.svg.webp', 'alt' => 'Singapore Airlines', 'height' => 19, 'width' => 372, 'intrinsic' => 38, 'tone' => 0.92],
        ['src' => 'sized/Cathay_Pacific_logo.svg.webp', 'alt' => 'Cathay Pacific', 'height' => 22, 'width' => 315, 'intrinsic' => 44, 'tone' => 1.25],
    ];
@endphp
{{-- One thin framed row on the explorer's columns: the label in the list's 25rem cell, the
     logos to its right (side by side from tablets up). Like the explorer, it is pulled onto
     the rule above and mb-12 lands the rule below on its bottom edge. --}}
<section id="experience" class="relative -mt-[calc(3rem+1px)] mb-12" aria-labelledby="experience-label" x-data="{ paused: false }">
    <div class="mx-auto grid w-full max-w-7xl gap-px border-t border-zinc-200 bg-zinc-200 md:grid-cols-[max-content_minmax(0,1fr)] lg:grid-cols-[minmax(0,25rem)_minmax(0,1fr)] min-[1360px]:border-x dark:border-frame dark:bg-frame">
        <div class="bg-pale-night-white dark:bg-pale-night-black flex items-center justify-between gap-4 py-4 pr-3 pl-6 md:py-5">
            <div class="flex flex-col gap-1.5">
                <p id="experience-label" class="font-brand text-pale-night-black/60 dark:text-pale-night-white/60 text-[13px] tracking-[0.2em] whitespace-nowrap uppercase">Brands I've Shipped For</p>
                <p class="font-brand text-pale-night-black/60 dark:text-pale-night-white/60 text-sm whitespace-nowrap"><span class="text-pale-night-black/45 dark:text-pale-night-white/45">//</span> Travel, finance &amp; hospitality</p>
            </div>
            {{-- WCAG 2.2.2: anything that moves for more than five seconds needs a way to stop it.
                 Reduced motion never starts the strip, so the button has nothing to do there. --}}
            <button type="button" x-on:click="paused = ! paused" x-bind:aria-pressed="paused" aria-label="Pause the logos" class="text-pale-night-black/50 hover:text-pale-night-black dark:text-pale-night-white/50 dark:hover:text-pale-night-white inline-flex size-11 shrink-0 cursor-pointer items-center justify-center transition-colors motion-reduce:hidden">
                <flux:icon.pause variant="micro" class="size-4" x-show="! paused"/>
                <flux:icon.play variant="micro" class="size-4" x-show="paused" x-cloak/>
            </button>
        </div>
        <div class="bg-pale-night-white dark:bg-pale-night-black relative flex items-center overflow-hidden py-6 md:py-7">
            <x-marquee x-bind:data-paused="paused" class="min-h-[calc(50px*var(--logo-scale))] [--logo-scale:0.66] md:[--logo-scale:0.84] [mask-image:linear-gradient(to_right,transparent,#000_10%,#000_90%,transparent)]">
                @foreach ($brands as $brand)
                    <img
                        src="/images/brands/{{ $brand['src'] }}"
                        alt="{{ $brand['alt'] }}"
                        width="{{ $brand['width'] }}" height="{{ $brand['intrinsic'] }}"
                        loading="lazy" decoding="async"
                        style="height: calc({{ $brand['height'] }}px * var(--logo-scale)); --logo-tone: {{ $brand['tone'] }}"
                        class="w-auto brightness-0 opacity-[calc(0.5*var(--logo-tone))] transition-opacity hover:opacity-90 dark:invert dark:opacity-[calc(0.55*var(--logo-tone))]"
                    />
                @endforeach
            </x-marquee>
        </div>
    </div>
</section>
