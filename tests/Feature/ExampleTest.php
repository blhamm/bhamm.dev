<?php

it('returns a welcome page', function () {
    $response = $this->get('/');

    $response->assertSee("Hey, I'm Brandon.", false);
    $response->assertSee('Ship It!', false);
    $response->assertSee('https://dev-null.sh/@blhamm');
    $response->assertSee('dev/null');
    $response->assertSee('viewBox="1.6 1.5 45 45"', false);
    $response->assertDontSee('pinkary.com');
    $response->assertSee('maskUnits="userSpaceOnUse"', false);
    $response->assertSee('maskContentUnits="userSpaceOnUse"', false);
    $response->assertSee('x="-200"', false);
    $response->assertSee('width="2400"', false);
    $response->assertSee('bg-pale-night-white dark:bg-pale-night-black', false);
    $response->assertSee('class="absolute inset-px overflow-hidden"', false);
    $response->assertSee('class="block h-full w-full overflow-visible"', false);
    $response->assertSee('srcset="/images/gradial-2048.webp 2048w, /images/gradial.webp 3024w"', false);
    $response->assertSee('sizes="94vw"', false);
    expect(file_exists(public_path('images/gradial-2048.webp')))->toBeTrue();
    $response->assertSee('x-ref="maskText"', false);
    $response->assertSee('pointer-events-none absolute -inset-2 z-10', false);
    $response->assertSee('srcset="/images/fast_elephant-768.webp 768w, /images/fast_elephant.webp 3024w"', false);
    $response->assertSee('sizes="(min-width: 768px) 208px, 128px"', false);
    expect(file_exists(public_path('images/fast_elephant-768.webp')))->toBeTrue();
    $response->assertSee('const maskScale = { value: 16 };', false);
    $response->assertSee('scrub: 0.2,', false);
    $response->assertSee("'clamp(+=175%)' : 'clamp(+=350%)'", false);
    $response->assertSee('overflow-x-clip md:min-h-screen', false);
    $response->assertSeeInOrder(['id="guestbook"', 'id="kit"', 'id="about"', 'alt="Ship It!"', '<footer'], false);
    $response->assertSee('const renderRun = (progress) =>', false);
    $response->assertDontSee('elephantBob.style.transform', false);
    $response->assertSee('const FOOT_Y_RATIO = 1963 / 1964;', false);
    $response->assertSee('alignElephantFeet', false);
    $response->assertSee('x-ref="maskMeasure"', false);
    $response->assertSee("transformOrigin: '50% 100%'", false);
    $response->assertDontSee('y: -28', false);
    $response->assertDontSee('will-change-transform opacity-0', false);
    $response->assertSee('maskText.setAttribute(', false);
    $response->assertSee("'transform'", false);
    $response->assertSee('dy=".35em"', false);
    $response->assertDontSee('scale: 0.96', false);
    $response->assertDontSee('svgOrigin:', false);
    $response->assertDontSee('rounded-[2.5rem]', false);

    $response->assertSee('glass-pane max-md:backdrop-blur-none', false);
    $response->assertSee("window.scrollTo({ top: this.\$root.getBoundingClientRect().top + window.scrollY - 80, behavior: 'instant' })", false);
    $response->assertSee('style="--marquee-duration: 40s"', false);
    $response->assertSeeInOrder(['id="hero-typing"', '<span class="typing-text bg-gradient-to-r', 'Brandon.</span></h1>'], false);
    $response->assertSee('alt="Laravel Cloud" class="inline-block h-6 w-auto invert dark:invert-0"', false);
    $response->assertSeeInOrder(['My Tool Kit', 'end: &#039;top 45%&#039;', 'end: &#039;top 45%&#039;', 'id="about"'], false);
    $response->assertSee('marquee-track', false);
    $response->assertDontSee('xPercent: -100', false);
    $response->assertSee('offset: -80, immediate: true', false);
    $response->assertDontSee('offset: -80 })', false);

    $response->assertSee('aria-label="Expertise areas"', false);
    $response->assertSee('7 areas');
    foreach (['laravel', 'api', 'database', 'observability', 'devops', 'engineering', 'frontend'] as $area) {
        $response->assertSee('id="expertise-tab-'.$area.'"', false);
        $response->assertSee('id="expertise-panel-'.$area.'"', false);
    }
    $response->assertSeeInOrder([
        'Primary Stack · Since Laravel 3.2',
        'A decade deep in Laravel',
        'Eloquent &amp; Query Tuning',
        'Queues &amp; Horizon',
        'Testing with Pest',
        'Upgrades &amp; Packages',
        'Tenancy',
    ], false);
    $response->assertSee('Currently Exploring');
    $response->assertSee('https://pkg.go.dev/go.laravel.com');
    $response->assertSee('x-on:click="showList()"', false);
    $response->assertSee('back to all areas');
    $response->assertSee('x-on:keydown.down.prevent="focusArea(1)"', false);
    $response->assertDontSee('Laravel 5 to 11');
    $response->assertSee('JSON:API');
    $response->assertDontSee('10+ years');
    $response->assertSee('Livewire');
    $response->assertSee('updateConnector()', false);
    $response->assertSee('Also in the toolbox');
    $response->assertSee('Say Hi, Stranger');
    $response->assertSeeInOrder(['id="kit"', 'Daily Driver', 'Space Black, running the macOS 27 developer beta.', 'Zed', 'My daily editor by the new year', 'JetBrains', 'AI Companions', 'Cursor', 'Claude', 'Paraframe', 'Junie', 'Ghostty', 'Iosevka', 'HTTPie', 'AirPods Max', 'LG 5K UltraFine', 'Magic Keyboard', 'Bear &amp; Obsidian', 'Creative Stack', 'Pakt Everyday 22L'], false);
    $response->assertDontSee('PhpStorm.svg', false);
    $response->assertDontSee('GPU-accelerated terminal experience');
    $response->assertDontSee('peak velocity');
    $response->assertDontSee('natual');
    $response->assertDontSee('shadow-[inset_2px_0_0', false);
    $response->assertSeeInOrder(['data-keyboard-hint', 'focusArea(-1)', 'focusArea(1)', 'to browse'], false);
    $response->assertSeeInOrder(['class="avatar-container', 'Brandon Hamm', 'Full-Stack Product Engineer', 'aria-label="Scroll to learn more"'], false);
    $response->assertSee('<title>Brandon Hamm | Full-Stack Product Engineer</title>', false);
    $response->assertSee('<meta name="description"', false);
    $response->assertSee('<link rel="canonical"', false);
    $response->assertSee('<meta property="og:image"', false);
    $response->assertSee('"@context":"https://schema.org","@type":"Person"', false);
    $response->assertSee('M3 14h3a2 2 0 0 1 2 2v3', false);
    $response->assertDontSee('airpods-max-midnight.svg', false);
    $response->assertDontSee('text-purple-600 dark:text-pale-night-purple size-10', false);
    expect(file_exists(public_path('images/kit/claude.svg')))->toBeTrue()
        ->and(file_exists(public_path('images/kit/paraframe.svg')))->toBeTrue();
    $response->assertSee('Drop a pin and say hey!');
    $response->assertSeeInOrder(['Also in the toolbox', 'Brands I&#039;ve Shipped For', 'American_Express_logo-knockout.webp', 'United_logo-flat.svg'], false);
    $response->assertSee('md:my-auto', false);
    $response->assertDontSee('packages I\'ve open-sourced');
    $response->assertSee('Go, Kubernetes and Rust');
    $response->assertDontSee('@fluxStyles', false);
    $response->assertSee('data-expertise-art', false);
    $response->assertSee('order-first mx-auto size-32', false);
    $response->assertSee('data-expertise-connector', false);
    $response->assertSee(':d="connectorPath()"', false);
    $response->assertDontSee('hidden size-40 self-center', false);
    $response->assertSeeInOrder(['class="lv-edge"', 'api-gateway-ring', 'db-cache-ring', 'obs-span', 'ops-pod', 'eng-branch', 'fe-block'], false);
    $response->assertDontSee('filter="url(#api-glow)"', false);
    expect(file_exists(public_path('images/brands/American_Express_logo-knockout.webp')))->toBeTrue()
        ->and(file_exists(public_path('images/brands/Starbucks_Coffee_Logo-knockout.webp')))->toBeTrue()
        ->and(file_exists(public_path('images/brands/United_logo-flat.svg')))->toBeTrue();
    $response->assertDontSee('batch-geocoded on the server');
    $response->assertDontSee('human connections');
    $response->assertSee('var(--color-pale-night-red)', false);
    $response->assertSee('Databases &amp; Data Layer', false);
    $response->assertDontSee('Database Mastery');
    $response->assertDontSee('Laravel &amp; PHP Expertise', false);
    $response->assertSee('Catching issues before users do');
    $response->assertSee('Deploy-Aware Dashboards');
    $response->assertSee('x-bind:data-current="currentSection === \'expertise\'"', false);
    $response->assertSee('GitHub Actions');
    foreach (['laravel', 'api', 'database', 'observability', 'devops', 'engineering', 'frontend'] as $area) {
        $response->assertDontSee('data-modal="'.$area.'-modal"', false);
    }
    $response->assertDontSee('border-pale-night-purple', false);
    $response->assertSee('text-blh-orange mb-3 text-xs font-bold tracking-[0.2em] uppercase', false);
    $response->assertSee('viewBox="0 0 160 160"', false);
    $response->assertDontSee('viewBox="255 175 135 135"', false);
    $response->assertDontSee('snap-start shrink-0', false);

    $response->assertSeeInOrder([
        'id="about"',
        'About Me',
        'I design it, build it, and keep it running.',
        'Building for the web since 2008',
        'enterprise Laravel platforms',
        'tests under everything.',
        'Shipping for the web',
        '2008',
        'Home stack',
        'Laravel',
        'Client platforms',
        'Enterprise',
        'href="#guestbook"',
        'Say Hi',
        'href="#kit"',
        'See My Tool Kit',
    ], false);
    $response->assertSee('srcset="/images/me2-1024.webp 1024w, /images/me2.webp 2030w"', false);
    expect(file_exists(public_path('images/me2-1024.webp')))->toBeTrue();
    $response->assertDontSee('final boss');
    $response->assertDontSee('not annoying about it');
    $response->assertSee('alt="Brandon Hamm"', false);

    $response->assertStatus(200);
});
