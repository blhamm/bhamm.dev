@php
    $onHome = request()->routeIs('home');
    $sections = [
        'hero' => 'Home',
        'about' => 'About',
        'expertise' => 'Expertise',
        'guestbook' => 'Guestbook',
        'kit' => 'Tool Kit',
    ];
    $pages = [
        'blog.*' => ['blog.index', 'Blog'],
        'case-studies.*' => ['case-studies.index', 'Case Studies'],
    ];
@endphp

<header
    x-data="{
        mobileMenuOpen: false,
        currentSection: 'hero',
        init() {
            // The last section whose edge has reached the header's bottom
            // border wins: the same line nav links land a section on, so the
            // item lights the moment its section meets the nav. See
            // section-scroll.js. An intersection observer let a later callback
            // paint Home again while the SHIP IT finale was on screen.
            const update = () => {
                if (window.sectionScroll) this.currentSection = window.sectionScroll.currentSection();
            };
            update();
            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update, { passive: true });
            document.addEventListener('scroll', update, { passive: true, capture: true });
        },
    }"
    x-on:keydown.escape.window="mobileMenuOpen = false"
    class="sticky top-0 z-50 w-full"
>
    {{-- The borders live on the frosted layer, so its background and blur sit
         under them too. On the header itself the 1px rows had nothing behind
         them and showed the page scrolling past, unblurred. --}}
    <div class="header-blur bg-pale-night-white/80 dark:bg-pale-night-black/80 absolute inset-0 -z-10 border-y border-zinc-200 backdrop-blur-md dark:border-frame"></div>
    <div class="relative z-10 mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        {{-- The page frame's rails, continued through the nav. See frame-rails. --}}
        <span aria-hidden="true" class="pointer-events-none absolute inset-0 hidden border-x border-zinc-200 min-[1360px]:block dark:border-frame"></span>
        <div class="relative z-30 flex items-center gap-4">
            <a href="/" class="inline-flex h-11 items-center font-brand text-xl font-bold text-zinc-900 dark:text-white"
                >bhamm<span class="header-dev">.dev</span></a>
        </div>

        <div class="hidden items-center gap-1 text-pale-night-black md:flex lg:gap-4 xl:gap-8 dark:text-zinc-400">
            <flux:navlist variant="pills" aria-label="Primary" class="flex-row items-center">
                @foreach ($sections as $id => $label)
                    @if ($onHome)
                        <flux:navlist.item href="#{{ $id }}" x-bind:data-current="currentSection === '{{ $id }}'" class="data-current:text-pale-night-black! dark:data-current:text-white! px-2! xl:px-3!">{{ $label }}</flux:navlist.item>
                    @else
                        <flux:navlist.item href="/#{{ $id }}" class="data-current:text-pale-night-black! dark:data-current:text-white! px-2! xl:px-3!">{{ $label }}</flux:navlist.item>
                    @endif
                @endforeach
                @foreach ($pages as $pattern => [$route, $label])
                    @if (request()->routeIs($pattern))
                        <flux:navlist.item href="{{ route($route) }}" data-current aria-current="page" class="data-current:text-pale-night-black! dark:data-current:text-white! px-2! xl:px-3!">{{ $label }}</flux:navlist.item>
                    @else
                        <flux:navlist.item href="{{ route($route) }}" class="data-current:text-pale-night-black! dark:data-current:text-white! px-2! xl:px-3!">{{ $label }}</flux:navlist.item>
                    @endif
                @endforeach
            </flux:navlist>
        </div>

        <div class="relative z-30 flex items-center gap-2">
            <x-button
                x-on:click="darkMode = ! darkMode; localStorage.setItem('theme', darkMode ? 'dark' : 'light')"
                aria-label="Toggle dark mode"
                x-bind:aria-pressed="darkMode"
                class="size-11 p-0 text-pale-night-black dark:text-white ring-transparent hover:bg-pale-night-black/5 dark:hover:bg-white/5"
            >
                <flux:icon.sun class="hidden size-5 dark:block" />
                <flux:icon.moon class="block size-5 dark:hidden" />
            </x-button>

            <x-button
                class="md:hidden size-11 p-0 text-pale-night-black dark:text-white ring-transparent hover:bg-pale-night-black/5 dark:hover:bg-white/5"
                x-on:click="mobileMenuOpen = ! mobileMenuOpen"
                aria-label="Toggle menu"
                aria-controls="mobile-menu"
                x-bind:aria-expanded="mobileMenuOpen"
            >
                <flux:icon.bars-3 x-show="! mobileMenuOpen" class="size-6" />
                <flux:icon.x-mark x-show="mobileMenuOpen" class="size-6" x-cloak />
            </x-button>
        </div>
    </div>

    {{-- Scrim over the page, then a solid panel. The old translucent panel let the page show through. --}}
    <div
        x-show="mobileMenuOpen"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 top-16 z-40 bg-black/45 md:hidden"
        x-on:click="mobileMenuOpen = false"
    ></div>
    <div
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        @click.away="mobileMenuOpen = false"
        id="mobile-menu"
        class="absolute top-full left-0 z-50 max-h-[calc(100dvh-4rem)] w-full overflow-y-auto border-b border-zinc-200 bg-pale-night-white shadow-xl md:hidden dark:border-zinc-800 dark:bg-pale-night-darker"
        x-cloak
    >
        <flux:navlist variant="outline" aria-label="Mobile" class="space-y-6 px-6 py-12">
            @foreach ($sections as $id => $label)
                <flux:navlist.item href="{{ $onHome ? '#'.$id : '/#'.$id }}" x-on:click="mobileMenuOpen = false" class="py-4 text-3xl font-bold">{{ $label }}</flux:navlist.item>
            @endforeach
            @foreach ($pages as $pattern => [$route, $label])
                @if (request()->routeIs($pattern))
                    <flux:navlist.item href="{{ route($route) }}" x-on:click="mobileMenuOpen = false" data-current aria-current="page" class="py-4 text-3xl font-bold">{{ $label }}</flux:navlist.item>
                @else
                    <flux:navlist.item href="{{ route($route) }}" x-on:click="mobileMenuOpen = false" class="py-4 text-3xl font-bold">{{ $label }}</flux:navlist.item>
                @endif
            @endforeach
        </flux:navlist>
    </div>
</header>
