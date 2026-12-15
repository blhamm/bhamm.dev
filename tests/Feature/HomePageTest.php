<?php

use Illuminate\Testing\TestResponse;

function homePage(): TestResponse
{
    return test()->get('/')->assertSuccessful();
}

it('renders every section in reading order', function () {
    homePage()->assertSeeInOrder([
        'id="hero"',
        'id="about"',
        'id="expertise"',
        'id="experience"',
        'id="guestbook"',
        'id="kit"',
        'data-ship-it',
        '<footer',
    ], false);
});

it('opens with the name, the title and a greeting the typewriter starts from', function () {
    homePage()
        ->assertSeeInOrder(['Brandon Hamm', 'Senior Product Engineer', 'id="hero-typing"', "Hey, glad you're here."], false)
        ->assertDontSee('Scroll to learn more');

    expect(file_get_contents(resource_path('js/app.js')))
        ->toContain('"I build things people rely on.",')
        ->toContain('heroPassDone = heroPassDone || heroIndex === 0;')
        ->toContain("if (heroIndex === 0 && heroPassDone) {\n      return;\n    }");
});

it('introduces the work in about, with stats and two ways onward', function () {
    homePage()->assertSeeInOrder([
        'caret-off">I design it, build it,',
        'typing-continuation visible">and keep it running.',
        'Building for the web since 2008',
        "queues that don't stall",
        'Platform scale',
        'Enterprise',
        'Idea to launch',
        'Product ownership',
        'End-to-end',
        'href="#expertise"',
        'md:hidden!',
        'Explore my expertise',
        'href="#guestbook"',
        'hidden!',
        'md:inline-flex!',
        'Say Hi',
        'href="#guestbook"',
        'md:hidden!',
        'Say Hi',
        'href="#kit"',
        'hidden!',
        'md:inline-flex!',
        'See My Tool Kit',
        'alt="Brandon Hamm"',
    ], false);
});

it('links the header to each section on desktop and in the mobile menu', function () {
    $sections = ['#hero', '#about', '#expertise', '#guestbook', '#kit'];

    $html = homePage()->getContent();

    foreach ($sections as $section) {
        expect(substr_count($html, 'href="'.$section.'"'))->toBeGreaterThanOrEqual(2);
    }

    homePage()
        ->assertSee('aria-label="Primary"', false)
        ->assertSee('aria-label="Mobile"', false)
        ->assertSee('x-bind:aria-expanded="mobileMenuOpen"', false)
        ->assertSee('x-on:keydown.escape.window="mobileMenuOpen = false"', false);
});

it('follows the system color scheme until the toggle stores one', function () {
    $html = homePage()->getContent();

    expect($html)
        ->toContain("localStorage.getItem('theme')")
        ->toContain("matchMedia('(prefers-color-scheme: dark)')")
        ->toContain("addEventListener('change'")
        ->toContain("localStorage.setItem('theme', darkMode ? 'dark' : 'light')")
        ->not->toContain("document.documentElement.classList.add('dark')");
});

it('credits the stack and links the profiles in the footer', function () {
    homePage()->assertSeeInOrder([
        '<footer',
        'href="https://github.com/blhamm"',
        'href="https://www.linkedin.com/in/blhamm/"',
        'href="https://dev-null.sh/@blhamm"',
        '&copy;',
        'href="https://cloud.laravel.com"',
        'alt="Laravel Cloud"',
    ], false);
});

it('ends with the deploy terminal and its five steps', function () {
    $response = homePage()
        ->assertSee('<h2 id="ship-it-heading" class="sr-only">Ship It!</h2>', false)
        ->assertSee('data-text="cloud deploy bhamm-dev production"', false)
        ->assertSeeInOrder([
            'Building image',
            'composer install --no-dev',
            'npm run build',
            'php artisan migrate --force',
            'Switching traffic',
            'LIVE',
            'bhamm.dev deployed to',
            'production',
            '· 52s',
        ], false);

    expect(substr_count($response->getContent(), 'data-ship-step'))->toBe(5);
});

it('lets the deploy terminal shadow fall below the section', function () {
    homePage()->assertSee('class="relative h-(--stable-svh) w-full overflow-x-clip"', false);
});

it('keeps the hero inside the visible screen and lets about appear without an entrance', function () {
    homePage()
        ->assertSee('<section id="hero" class="relative flex h-(--stable-svh)', false)
        ->assertDontSee('<section id="hero" class="relative flex h-screen', false);

    expect(file_get_contents(resource_path('views/components/home/about.blade.php')))->not->toContain('x-gsap-wrapper')
        ->and(file_get_contents(resource_path('views/components/home/tool-kit.blade.php')))->not->toContain('x-gsap-wrapper')
        ->and(resource_path('views/components/gsap-wrapper.blade.php'))->not->toBeFile();
});

it('keeps the deploy duration on the same line as the word before it', function () {
    homePage()->assertSee('<span data-ship-live-tail class="whitespace-nowrap">production <span class="text-pale-night-black/50 dark:text-pale-night-white/50">· 52s</span></span>', false);
});

it('keeps the particle canvas inside the hero on phones', function () {
    homePage()->assertSee('<canvas id="particles" class="pointer-events-none absolute top-0 left-0 h-(--stable-svh)', false);

    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain("height: var(--stable-svh);\n  z-index: 0;")
        ->not->toContain("height: 100vh;\n  z-index: 0;");
});

it('keeps the footer a nav-height status bar and still walks the elephant in', function () {
    homePage()
        ->assertSee('<footer class="bg-pale-night-white dark:bg-pale-night-black relative mt-auto overflow-x-clip border-t border-zinc-200 dark:border-frame">', false)
        ->assertSee('class="relative mx-auto flex min-h-16 max-w-7xl items-center justify-between gap-3 px-4 py-2 sm:px-6 md:h-16 md:py-0 lg:px-8"', false)
        ->assertSee('<span class="max-md:hidden">production <span aria-hidden="true">-&gt;</span> </span>deployed on', false)
        ->assertSee('flex flex-col font-brand', false)
        ->assertDontSee('Proudly hosted', false)
        ->assertDontSee('py-12 dark:border-frame', false);

    expect(file_get_contents(resource_path('js/ship-it.js')))
        ->toContain("start: 'top bottom-=32',")
        ->not->toContain("start: 'top 90%',");
});

it('builds the deploy image on php 8.6', function () {
    homePage()->assertSee('php 8.6 · 38s', false)->assertDontSee('php 8.5', false);
});

it('says ship it in the header color cycle with a triangle tail', function () {
    homePage()
        ->assertSee('<span data-footer-elephant-bubble class="footer-bubble font-brand text-pale-night-white dark:text-pale-night-black', false)
        ->assertSee('class="bg-inherit absolute top-[calc(100%-1px)]', false)
        ->assertSee('[clip-path:polygon(0_0,100%_0,100%_100%)]', false);
});

test('a phone turned sideways gets compact hero, about, finale and footer layouts', function () {
    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain('@custom-variant phone-landscape (@media (orientation: landscape) and (max-height: 500px));');

    homePage()
        ->assertSee('phone-landscape:max-w-2xl phone-landscape:translate-y-6', false)
        ->assertSee('phone-landscape:min-h-32 phone-landscape:px-8 phone-landscape:py-6', false)
        ->assertSee('md:h-148 phone-landscape:h-auto', false)
        ->assertSee('<div class="flex flex-col justify-center phone-landscape:pb-12">', false)
        ->assertSee('md:h-135 md:w-auto phone-landscape:h-auto phone-landscape:max-h-[75svh] phone-landscape:w-auto phone-landscape:max-w-full', false)
        ->assertSee('phone-landscape:items-start phone-landscape:pt-[4.5rem]', false)
        ->assertSee('phone-landscape:text-xs phone-landscape:leading-5', false)
        ->assertSee('phone-landscape:w-14', false);
});

test('the brands label and comment hold one line each beside the logos', function () {
    homePage()
        ->assertSee('md:grid-cols-[max-content_minmax(0,1fr)]', false)
        ->assertSee('tracking-[0.2em] whitespace-nowrap uppercase', false)
        ->assertSee('text-sm whitespace-nowrap"><span', false);
});
