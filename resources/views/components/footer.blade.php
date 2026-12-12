{{-- overflow-x-clip keeps the elephant's entrance from the right edge from scrolling the page sideways; overflow-y stays visible so it can stand above the border. --}}
<footer class="bg-pale-night-white dark:bg-pale-night-darker relative mt-auto overflow-x-clip border-t border-zinc-200 py-12 dark:border-frame">
    {{-- The PHP elephant, standing on the footer's top line at the page's center: body center (43% across the image, the tail trails right) on the middle, feet on the line. ship-it.js runs it in from the right as the footer arrives. --}}
    <div data-footer-elephant class="pointer-events-none absolute bottom-[calc(100%+1px)] left-[calc(50%-36px*0.86)] w-[72px] md:left-[calc(50%-48px*0.86)] md:w-24" aria-hidden="true">
        {{-- What it says once it stops: a bubble above its head, the tail pointing down at it. --}}
        <span data-footer-elephant-bubble class="font-brand bg-pale-night-black text-pale-night-white dark:bg-pale-night-white dark:text-pale-night-black absolute bottom-[calc(100%+10px)] left-[-18%] block origin-bottom-left rounded-md px-2 py-1 text-xs leading-none font-bold whitespace-nowrap md:text-sm">
            ship it!
            <span class="bg-pale-night-black dark:bg-pale-night-white absolute -bottom-1 left-4 block size-2 rotate-45"></span>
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
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex justify-center space-x-6 md:order-2">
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
                <div class="mt-8 md:order-1 md:mt-0">
                    <p class="text-center text-pale-night-black/70 md:text-left dark:text-zinc-400">
                        &copy; {{ date('Y') }} Brandon Hamm <br> <span>Proudly hosted on</span> <a href="https://cloud.laravel.com" class="relative after:absolute after:inset-x-0 after:-inset-y-3 after:content-['']"><img src="/images/brands/laravel-cloud-logo.png" alt="Laravel Cloud" class="inline-block h-6 w-auto invert dark:invert-0" width="973" height="180" /></a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</footer>
