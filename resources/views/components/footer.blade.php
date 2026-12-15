{{-- overflow-x-clip keeps the elephant's entrance from the right edge from scrolling the page sideways; overflow-y stays visible so it can stand above the border. --}}
<footer class="bg-pale-night-white dark:bg-pale-night-black relative mt-auto overflow-x-clip border-t border-zinc-200 dark:border-frame">
    {{-- The PHP elephant, standing on the footer's top line at the page's center: body center (43% across the image, the tail trails right) on the middle, feet on the line. ship-it.js runs it in from the right as the footer arrives. --}}
    <div data-footer-elephant class="pointer-events-none absolute bottom-[calc(100%+1px)] left-[calc(50%-36px*0.86)] w-[72px] md:left-[calc(50%-48px*0.86)] md:w-24 phone-landscape:left-[calc(50%-28px*0.86)] phone-landscape:w-14" aria-hidden="true">
        {{-- What it says once it stops: a bubble above its head in the header .dev color cycle (see
             .footer-bubble in app.css), squared off like the terminal, its tail a triangle slanting down and in toward the head. --}}
        <span data-footer-elephant-bubble class="footer-bubble font-brand text-pale-night-white dark:text-pale-night-black absolute bottom-[calc(100%+12px)] left-[-18%] block origin-bottom-left rounded-[3px] px-2.5 py-1.5 text-xs leading-none font-bold whitespace-nowrap shadow-[0_8px_18px_-8px_rgba(41,45,62,0.55)] md:text-sm dark:shadow-[0_8px_18px_-8px_rgba(0,0,0,0.7)]">
            ship it!
            <span aria-hidden="true" class="bg-inherit absolute top-[calc(100%-1px)] left-3 block h-2.5 w-3 [clip-path:polygon(0_0,100%_0,100%_100%)]"></span>
        </span>
        <img
            data-footer-elephant-body
            src="/images/php-elephant-400.webp"
            srcset="/images/php-elephant-400.webp 400w, /images/php-elephant.webp 1200w"
            sizes="(min-width: 768px) 96px, 72px"
            width="400"
            height="274"
            loading="lazy"
            decoding="async"
            alt=""
            class="block h-auto w-full origin-bottom"
        />
    </div>
    {{-- The page frame's rails, continued to the bottom. The footer is positioned for the elephant,
         so its background paints over the page's own rails. See frame-rails. --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-1/2 hidden w-full max-w-7xl -translate-x-1/2 border-x border-zinc-200 min-[1360px]:block dark:border-frame"></div>
    {{-- A status bar at the nav's height, picking up from the deploy terminal above: a live dot,
         where the site runs, then the copyright. Phones split it over two lines beside the 44px
         icon targets and leave out "production" to fit. --}}
    <div class="relative mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-3 px-4 py-2 sm:px-6 md:h-16 md:py-0 lg:px-8">
        <div class="order-2 flex shrink-0 items-center">
            <a href="https://github.com/blhamm" class="inline-flex size-11 items-center justify-center text-pale-night-black/70 hover:text-pale-night-black dark:text-zinc-400 dark:hover:text-zinc-200">
                <span class="sr-only">GitHub</span>
                <flux:icon.github class="h-6 w-6" />
            </a>
            <a href="https://www.linkedin.com/in/blhamm/" class="inline-flex size-11 items-center justify-center text-pale-night-black/70 hover:text-pale-night-black dark:text-zinc-400 dark:hover:text-zinc-200">
                <span class="sr-only">LinkedIn</span>
                <flux:icon.linkedin class="h-6 w-6" />
            </a>
            <a href="https://dev-null.sh/@blhamm" class="inline-flex size-11 items-center justify-center text-pale-night-black/70 hover:text-pale-night-black dark:text-zinc-400 dark:hover:text-zinc-200">
                <span class="sr-only">dev/null</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="1.6 1.5 45 45" class="h-6 w-6" aria-hidden="true">
                    <path class="fill-current" d="M2 42h10L26 6H16Z" />
                    <path class="fill-[#d9480f] dark:fill-[#ff8a4c]" fill-rule="evenodd" clip-rule="evenodd" d="M17.81 43.5h13.22L46.19 4.5H32.97ZM22.19 40.5l12.84-33h6.78l-12.84 33Z" />
                </svg>
            </a>
        </div>
        {{-- The copyright, then the status, its live dot standing in for a separator. Phones stack
             them; from md they run as one line.
             The logo file pads its mark with 2/9 of its height above and below, so the image drops
             by that much (0.26em on phones, 0.32em from md) to stand the mark on the text's baseline.
             Phones keep the lines tight, the logo small enough not to push its line taller. --}}
        <p class="order-1 flex flex-col font-brand text-xs leading-4 text-pale-night-black/70 md:block md:text-[13px] md:leading-6 dark:text-zinc-400">
            <span>&copy; {{ date('Y') }} Brandon Hamm</span>
            <span><span aria-hidden="true" class="bg-ink-green dark:bg-pale-night-green mr-2 inline-block size-1.5 rounded-full align-middle motion-safe:animate-pulse"></span><span class="max-md:hidden">production <span aria-hidden="true">-&gt;</span> </span>deployed on <a href="https://cloud.laravel.com" class="relative after:absolute after:inset-x-0 after:-inset-y-3 after:content-['']"><img src="/images/brands/laravel-cloud-logo.png" alt="Laravel Cloud" class="inline-block h-3.5 w-auto align-[-0.26em] invert md:h-[18px] md:align-[-0.32em] dark:invert-0" width="973" height="180" /></a></span>
        </p>
    </div>
</footer>
