<?php

it('returns a welcome page', function () {
    $response = $this->get('/');

    $response->assertSee("Hey, glad you're here.", false);
    $response->assertDontSee("Hey, I'm Brandon.", false);
    $response->assertSee('Ship It!', false);
    $response->assertSee('https://dev-null.sh/@blhamm');
    $response->assertSee('dev/null');
    $response->assertSee('viewBox="1.6 1.5 45 45"', false);
    $response->assertDontSee('pinkary.com');
    $response->assertSee('bg-pale-night-white dark:bg-pale-night-black', false);
    $response->assertDontSee('x-ref="shipCover"', false);
    $response->assertDontSee('maskScale.value = 16', false);
    $response->assertSee("matchMedia('(prefers-reduced-motion: reduce)')", false);
    $response->assertDontSee('clamp(+=350%)', false);
    $response->assertSeeInOrder(['id="about"', '-mt-16 mb-12', 'id="expertise"', 'id="experience"', 'id="guestbook"', 'id="kit"', 'data-ship-it', '<footer'], false);
    $response->assertDontSee('<x-scroll-scaled-image', false);
    $response->assertDontSee('maskUnits="userSpaceOnUse"', false);
    $response->assertDontSee('x-ref="maskText"', false);
    $response->assertSee('<h2 id="ship-it-heading" class="sr-only">Ship It!</h2>', false);
    $response->assertSee('data-text="cloud deploy bhamm-dev production"', false);
    $response->assertSeeInOrder(['Building image', 'composer install --no-dev', 'npm run build', 'php artisan migrate --force', 'Switching traffic', 'LIVE', 'bhamm.dev deployed to production'], false);
    expect(substr_count($response->getContent(), 'data-ship-step'))->toBe(5);
    $response->assertDontSee('php artisan ship --production', false);
    $response->assertDontSee('data-ship-fill', false);
    $response->assertDontSee('data-ship-ground', false);
    $response->assertDontSee('data-ship-percent', false);
    $response->assertSeeInOrder(['data-ship-it', 'bhamm.dev · zsh', 'data-ship-command', 'data-ship-live', 'data-ship-next', 'ship-it-caret', '</section>'], false);
    $response->assertDontSee('data-ship-final', false);
    $response->assertDontSee('data-ship-letter', false);
    $response->assertDontSee('data-ship-elephant', false);
    $response->assertDontSee('shipped, with php.', false);
    $response->assertDontSee('fast_elephant', false);
    $response->assertSeeInOrder(['</section>', '<footer', 'data-footer-elephant', 'data-footer-elephant-bubble', 'ship it!', 'data-footer-elephant-body', 'srcset="/images/php-elephant-400.webp 400w, /images/php-elephant.webp 1200w"', '&copy;'], false);
    $response->assertSee('overflow-x-clip border-t', false);
    $response->assertSee('bottom-[calc(100%+1px)] left-[calc(50%-36px*0.86)] w-[72px] md:left-[calc(50%-48px*0.86)] md:w-24', false);
    expect(file_exists(public_path('images/php-elephant.webp')))->toBeTrue()
        ->and(file_exists(public_path('images/php-elephant-400.webp')))->toBeTrue();
    $shipItCss = file_get_contents(resource_path('css/app.css'));
    expect($shipItCss)->toContain('.ship-it-caret {')
        ->and($shipItCss)->not->toContain('--ship-elephant-width')
        ->and($shipItCss)->not->toContain('--ship-gradient')
        ->and($shipItCss)->not->toContain('.ship-it-frame');
    $shipIt = file_get_contents(resource_path('js/ship-it.js'));
    expect($shipIt)->toContain("window.matchMedia('(prefers-reduced-motion: reduce)').matches")
        ->and($shipIt)->toContain('scrub: 0.2,')
        ->and($shipIt)->toContain('pin: true,')
        ->and($shipIt)->toContain("start: 'top 90%',")
        ->and($shipIt)->toContain('onEnter: () => tween.play(),')
        ->and($shipIt)->toContain('onComplete: () => pop?.play(),')
        ->and($shipIt)->toContain('pop?.pause(0);')
        ->and($shipIt)->not->toContain('letterT')
        ->and(file_get_contents(resource_path('js/app.js')))->toContain('initShipIt();');
    $appJs = file_get_contents(resource_path('js/app.js'));
    expect($appJs)->toContain('if (document.documentElement.scrollHeight === settledHeight) return;')
        ->and($appJs)->toContain('}).observe(document.body);');
    $response->assertDontSee('elephantBob.style.transform', false);
    $response->assertDontSee('text-[120px]', false);
    $response->assertSee('window.innerWidth < 1024', false);
    $response->assertSee('window.innerWidth >= 1024', false);
    $response->assertSee("open && 'max-lg:hidden'", false);
    $response->assertDontSee('y: -28', false);
    $response->assertDontSee('will-change-transform opacity-0', false);
    $response->assertDontSee('scale: 0.96', false);
    $response->assertDontSee('svgOrigin:', false);
    $response->assertDontSee('rounded-[2.5rem]', false);

    $response->assertSee('-mx-4 grid grid-cols-1 gap-px border-t border-zinc-200 bg-zinc-200 sm:-mx-6 md:grid-cols-12 lg:-mx-8 min-[1360px]:border-x', false);
    $response->assertSee('lg:-mx-8 min-[1360px]:border-x dark:border-frame"', false);
    $response->assertSee('bg-pale-night-white dark:bg-pale-night-black flex min-h-52 flex-col gap-8 p-6 transition-colors sm:p-8 md:col-span-4 hover-cell-tint', false);
    $response->assertDontSee('hover:ring-pale-night-blue/50', false);
    $response->assertDontSee('hover:ring-pale-night-purple/50', false);
    $response->assertSeeInOrder(['AI Companions', 'grid gap-px border-t border-zinc-200 bg-zinc-200 sm:grid-cols-2 lg:grid-cols-4 dark:border-frame dark:bg-frame', 'hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8', 'Cursor'], false);
    expect(substr_count($response->getContent(), 'hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8'))->toBe(4);
    expect(file_get_contents(resource_path('css/app.css')))->toContain('@utility hover-cell-tint');
    $response->assertDontSee('scrollY - 80', false);
    $response->assertSee("window.sectionScroll?.scrollToSection('expertise', { immediate: true });", false);
    $response->assertSee('aria-hidden="true" data-section-rule', false);
    $sectionScroll = file_get_contents(resource_path('js/section-scroll.js'));
    expect($sectionScroll)->toContain("export const SECTION_IDS = ['hero', 'about', 'expertise', 'guestbook', 'kit'];")
        ->and($sectionScroll)->toContain('section.style.scrollMarginTop')
        ->and($sectionScroll)->toContain('window.scrollY + cachedLine + 0.5')
        ->and(file_get_contents(resource_path('js/app.js')))->toContain('initSectionScroll();');
    $response->assertSee('if (window.sectionScroll) this.currentSection = window.sectionScroll.currentSection();', false);
    $response->assertSee('x-on:touchstart.passive="swipeStart($event)"', false);
    $response->assertSee('max-lg:touch-pan-y max-lg:touch-pinch-zoom max-lg:overflow-x-clip', false);
    $response->assertSee('if (touch.clientX < 24 || touch.clientX > window.innerWidth - 24) return;', false);
    $response->assertSee('if (Math.abs(dx) < 56 || Math.abs(dx) < Math.abs(dy) * 1.5) return;', false);
    expect(substr_count($response->getContent(), 'data-expertise-steps'))->toBe(7);
    $response->assertSee('aria-label="Previous area: Frontend Architecture &amp; Design Systems"', false);
    $response->assertSee('aria-label="Next area: API &amp; Backend System Design"', false);
    $response->assertSeeInOrder(['id="expertise-panel-api"', 'data-expertise-steps', '>laravel<', 'cd ..', '>database<'], false);
    $response->assertDontSee('window.innerHeight * 0.4', false);
    $response->assertSee('style="--marquee-duration: 40s"', false);
    $response->assertSeeInOrder(['id="hero-typing"', '<span class="typing-text">', 'here.</span></h1>'], false);
    $response->assertSee('alt="Laravel Cloud" class="inline-block h-6 w-auto invert dark:invert-0"', false);
    $response->assertSeeInOrder(['end: &#039;top 45%&#039;', 'id="about"', 'My Tool Kit', 'end: &#039;top 45%&#039;'], false);
    $response->assertSee('marquee-track', false);
    $response->assertDontSee('xPercent: -100', false);
    $response->assertDontSee('offset: -80, immediate: true', false);
    $response->assertDontSee('offset: -80 })', false);

    $response->assertSee('aria-label="Expertise areas"', false);
    $response->assertSee('7 areas');
    foreach (['laravel', 'api', 'database', 'observability', 'devops', 'engineering', 'frontend'] as $area) {
        $response->assertSee('id="expertise-tab-'.$area.'"', false);
        $response->assertSee('id="expertise-panel-'.$area.'"', false);
    }
    $response->assertSeeInOrder([
        'Since Laravel 3.2',
        'Over a decade deep in Laravel',
        'Eloquent &amp; Query Tuning',
        'Queues &amp; Horizon',
        'Testing with Pest',
        'Upgrades &amp; Packages',
        'Tenancy',
    ], false);
    $response->assertSee('Currently Exploring');
    $response->assertSee('https://pkg.go.dev/go.laravel.com');
    $response->assertSee('x-on:click="showList()"', false);
    $response->assertSee('aria-label="Back to all areas"', false);
    $response->assertSee('x-on:keydown.down.prevent="focusArea(1)"', false);
    $response->assertDontSee('Laravel 5 to 11');
    $response->assertSee('JSON:API');
    $response->assertDontSee('10+ years');
    $response->assertSee('Livewire');
    $response->assertSee('updateConnector()', false);
    $response->assertSee('areaFromHash()', false);
    $response->assertSee('match(/^#expertise\\/([a-z0-9-]+)$/)', false);
    $response->assertSee("history.pushState({ expertise: key }, '', next)", false);
    $response->assertSee("addEventListener('popstate'", false);
    $response->assertSee('Also in the toolbox');
    $response->assertSee('Say Hi, Stranger');
    $response->assertSeeInOrder(['id="kit"', 'Daily Driver', 'Space Black, running the macOS 27 developer beta.', 'Zed', 'Fast becoming my daily editor', 'JetBrains', 'AI Companions', 'Cursor', 'Claude', 'Paraframe', 'Junie', 'Ghostty', 'Iosevka', 'HTTPie', 'AirPods Max', 'LG 5K UltraFine', 'Magic Keyboard', 'Bear &amp; Obsidian', 'Creative Stack', 'Pakt Everyday 22L'], false);
    $response->assertDontSee('mask-image:linear-gradient(to_left,#000_58%,transparent)', false);
    $response->assertDontSee('mask-image:linear-gradient(to_bottom,#000_48%,transparent)', false);
    $response->assertDontSee('from-pale-night-teal/40', false);
    $response->assertSee('md:dark:bg-[radial-gradient(ellipse_at_68%_50%,rgba(199,146,234,0.13),transparent_58%)]', false);
    $response->assertSee('relative mx-auto w-full max-w-md transition-transform duration-700 group-hover:scale-105 md:absolute md:inset-y-0 md:right-0 md:h-full md:w-[60%]', false);
    $response->assertSee('text-left outline-none transition-colors', false);
    expect(file_get_contents(resource_path('css/app.css')))->toContain(':focus-visible:not(dialog, [role="dialog"], [role="tab"])');
    $response->assertSee('-ml-4 -indent-4 pl-4 text-sm leading-5', false);
    $response->assertSee("selected === 'laravel' ? 'max-lg:flex! lg:visible!' : 'max-lg:hidden! lg:invisible'", false);
    $response->assertSee('lg:col-start-1 lg:row-span-3 lg:row-start-1 lg:grid lg:grid-rows-subgrid', false);
    expect(substr_count($response->getContent(), "'max-lg:hidden lg:invisible'"))->toBe(0);
    expect(substr_count($response->getContent(), 'max-lg:hidden lg:invisible"'))->toBe(6);
    $response->assertSee("window.dispatchEvent(new CustomEvent('expertise:shown'))", false);
    expect(file_get_contents(resource_path('js/expertise-animations.js')))->toContain("addEventListener('expertise:shown'")
        ->and(file_get_contents(resource_path('js/expertise-animations.js')))->toContain("getComputedStyle(container).visibility !== 'hidden'");
    $response->assertDontSee('md:w-3/5 dark:from-pale-night-purple/40', false);
    $response->assertDontSee('PhpStorm.svg', false);
    $response->assertDontSee('GPU-accelerated terminal experience');
    $response->assertDontSee('peak velocity');
    $response->assertDontSee('natual');
    $response->assertDontSee('shadow-[inset_2px_0_0', false);
    $response->assertSeeInOrder(['data-keyboard-hint', 'focusArea(-1)', 'focusArea(1)', 'to browse'], false);
    $response->assertSeeInOrder(['flex flex-col items-center gap-4 pb-15 text-center', 'class="hero-identity', 'Brandon Hamm', 'Senior Product Engineer'], false);
    $response->assertDontSee('Scroll to learn more');
    $response->assertDontSee('scroll-helper-text', false);
    $response->assertSee('<title>Brandon Hamm | Senior Product Engineer</title>', false);
    $response->assertSee('<meta name="description"', false);
    $response->assertSee('<link rel="canonical"', false);
    $response->assertSee('<meta property="og:image"', false);
    $response->assertSee('content="summary_large_image"', false);
    $response->assertSee('images/og.png', false);
    $response->assertSee('og:image:width" content="1200"', false);
    $response->assertSee('og:image:height" content="630"', false);
    $response->assertSee('https://github.com/blhamm', false);
    $response->assertSee('https://www.linkedin.com/in/blhamm/', false);
    $response->assertSee('"sameAs":["https://github.com/blhamm","https://www.linkedin.com/in/blhamm/"]', false);
    $og = getimagesize(public_path('images/og.png'));
    expect($og[0])->toBe(1200)->and($og[1])->toBe(630);
    $response->assertSee('"@context":"https://schema.org","@type":"Person"', false);
    $response->assertSee('M3 14h3a2 2 0 0 1 2 2v3', false);
    $response->assertDontSee('airpods-max-midnight.svg', false);
    $response->assertDontSee('text-purple-600 dark:text-pale-night-purple size-10', false);
    expect(file_exists(public_path('images/kit/claude.svg')))->toBeTrue()
        ->and(file_exists(public_path('images/kit/paraframe.svg')))->toBeTrue();
    $response->assertSee('Drop a pin and leave a note!');
    $response->assertSeeInOrder(['Also in the toolbox', 'Brands I&#039;ve Shipped For', 'sized/American_Express_logo-knockout.webp', 'United_logo-flat.svg', 'Say Hi, Stranger'], false);
    $response->assertDontSee('Core Expertise &amp; Systems', false);
    $response->assertSee('<section id="expertise" class="relative -mt-[calc(3rem+1px)] mb-12" aria-labelledby="expertise-heading">', false);
    $response->assertSee('<h2 id="expertise-heading" class="sr-only">Expertise</h2>', false);
    $response->assertSeeInOrder(['id="about"', '-mt-16 mb-12', 'id="expertise"'], false);
    $response->assertSee('width="92" height="92"', false);
    $response->assertSee('width="300" height="72"', false);
    $response->assertSee('min-h-[calc(50px*var(--logo-scale))]', false);
    $response->assertSee('<section id="experience" class="relative -mt-[calc(3rem+1px)] mb-12" aria-labelledby="experience-label">', false);
    $response->assertSeeInOrder(['id="experience"', 'md:grid-cols-[minmax(0,18rem)_minmax(0,1fr)] lg:grid-cols-[minmax(0,25rem)_minmax(0,1fr)]', 'id="experience-label" class="font-brand text-pale-night-black/60 dark:text-pale-night-white/60 text-[13px] tracking-[0.2em] uppercase"', 'Travel, finance &amp; hospitality', 'class="marquee', 'alt="American Express"'], false);
    $response->assertSee('alt="Uber"', false);
    $response->assertSee('style="height: calc(25px * var(--logo-scale)); --logo-tone: 0.89"', false);
    $response->assertSee('style="height: calc(20px * var(--logo-scale)); --logo-tone: 0.91"', false);
    $response->assertSee('style="height: calc(50px * var(--logo-scale)); --logo-tone: 1.22"', false);
    expect(file_get_contents(resource_path('js/ship-it.js')))->toContain('anticipatePin: 1');
    expect(file_exists(public_path('images/brands/sized/American_Express_logo-knockout.webp')))->toBeTrue()
        ->and(file_exists(public_path('images/brands/sized/Singapore_Airlines_Logo.svg.webp')))->toBeTrue();
    $response->assertDontSee('md:my-auto', false);
    $response->assertSee('sm:grid-cols-2 lg:mb-auto lg:gap-y-8', false);
    $response->assertSee('items-start gap-x-3 px-6 py-2.5 text-left', false);
    $response->assertSee('sm:-mt-10 sm:mb-10 lg:m-0 lg:px-10 dark:border-frame', false);
    $response->assertSee('lg:grid-rows-[auto_1fr_auto]', false);
    $response->assertSee('lg:grid-rows-subgrid', false);
    $response->assertDontSee('packages I\'ve open-sourced');
    $response->assertSee('Go, Kubernetes, and Rust');
    $response->assertDontSee('@fluxStyles', false);
    $response->assertSee('data-expertise-art', false);
    $response->assertSee('order-first mx-auto size-32', false);
    $response->assertSee('data-expertise-connector', false);
    $response->assertDontSee('connectorPath()', false);
    $response->assertDontSee('text-2xl font-bold md:text-4xl', false);
    expect(substr_count($response->getContent(), 'text-xl font-bold md:text-3xl'))->toBe(2);
    $response->assertSee('justify-between gap-8 relative" id="guestbook-header"', false);
    $response->assertDontSee('border-zinc-200 min-[1360px]:block dark:border-white/10', false);
    expect(file_get_contents(resource_path('css/app.css')))->toContain('--color-frame: #3E4251;')
        ->and(file_get_contents(resource_path('css/app.css')))->toContain('--color-ink-orange: #d23004;')
        ->and(file_get_contents(resource_path('css/app.css')))->toContain('--color-orange-on-dark: #fb6840;')
        ->and(file_get_contents(resource_path('css/app.css')))->toContain('color-mix(in oklab, var(--color-pale-night-black) 70%, transparent)');
    $response->assertDontSee('border-pale-night-black/5', false);
    $response->assertDontSee('dark:border-white/6"', false);
    $response->assertSee('<rect x="0" :y="connector.top" width="3" :height="connector.size" fill="currentColor"/>', false);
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
    $response->assertDontSee("const ids = ['hero', 'about', 'expertise', 'guestbook', 'kit']", false);
    $response->assertDontSee('section.getBoundingClientRect().top <= line', false);
    $response->assertDontSee("rootMargin: '-45% 0px -50% 0px'", false);
    $response->assertSeeInOrder(['href="#hero" class="h-10', 'href="#about" class="h-10', 'href="#expertise" class="h-10', 'href="#guestbook" class="h-10', 'href="#kit" class="h-10', 'href="#hero" class="h-10', 'href="#about" class="h-10', 'href="#expertise" class="h-10', 'href="#guestbook" class="h-10', 'href="#kit" class="h-10'], false);
    $response->assertSee('x-on:keydown.escape.window="mobileMenuOpen = false"', false);
    $response->assertSee('fixed inset-0 top-16 z-40 bg-black/45 md:hidden', false);
    $response->assertSee('bg-pale-night-white shadow-xl md:hidden dark:border-zinc-800 dark:bg-pale-night-darker', false);
    $response->assertDontSee('bg-pale-night-white/95', false);
    expect(substr_count($response->getContent(), 'Tool Kit'))->toBe(4);
    $response->assertDontSee('My Tools');
    $response->assertSee('My Tool Kit');
    $response->assertSee('GitHub Actions');
    expect(substr_count($response->getContent(), 'class="ops-segment"'))->toBe(4)
        ->and(file_get_contents(resource_path('js/expertise-animations.js')))->toContain('duration: lineStep')
        ->and(file_get_contents(resource_path('js/expertise-animations.js')))->toContain('duration: checkStep');
    foreach (['laravel', 'api', 'database', 'observability', 'devops', 'engineering', 'frontend'] as $area) {
        $response->assertDontSee('data-modal="'.$area.'-modal"', false);
    }
    $response->assertDontSee('border-pale-night-purple', false);
    $response->assertSee('text-ink-orange dark:text-orange-on-dark mb-3 text-[13px] font-bold tracking-[0.2em] uppercase', false);
    $response->assertSee('inline-flex h-11 items-center font-brand text-xl', false);
    $response->assertSee('inline-flex size-11 items-center justify-center text-pale-night-black/70', false);
    $response->assertDontSee('inline-flex min-h-11 items-center text-pale-night-black', false);
    $response->assertSeeInOrder(['Currently Exploring', '-indent-4 pl-4 text-sm leading-5', '&gt;</span>Go, Kubernetes, and Rust', 'after:-inset-y-3', 'Laravel&#039;s own Go framework.<span aria-hidden="true" class="bg-ink-green/70 dark:bg-pale-night-green/70'], false);
    $response->assertSee('not-aria-selected:hover:bg-pale-night-black/[2.5%] aria-selected:bg-pale-night-black/8 dark:not-aria-selected:hover:bg-white/[3.5%] dark:aria-selected:bg-white/10', false);
    $response->assertDontSee("&& 'bg-pale-night-black/5 dark:bg-white/6'", false);
    $response->assertSeeInOrder(['Deploy-Aware Dashboards', '</dl>', 'mt-8 border-t border-zinc-200 pt-7 lg:pt-8 dark:border-frame" data-toolbox', 'Also in the toolbox', 'Grafana', 'id="expertise-panel-devops"'], false);
    $response->assertDontSee('lg:min-h-24 lg:border-t lg:border-zinc-200', false);
    $response->assertSee('min-h-11 items-center gap-1.5 px-2 text-[13px]', false);
    $response->assertSee('viewBox="0 0 160 160"', false);
    $response->assertDontSee('viewBox="255 175 135 135"', false);
    $response->assertDontSee('snap-start shrink-0', false);

    $response->assertSeeInOrder([
        'pt-[2.2rem] sm:px-6 md:pt-[3.3rem] lg:px-8">',
        'id="about"',
        '<span class="typing-animation visible">I design it, build it,</span>',
        '<span class="typing-animation typing-continuation caret-off">and keep it running.</span>',
        'Building for the web since 2008',
        'enterprise Laravel platforms',
        'tests under everything.',
        'md:grid-cols-[max-content_max-content] md:gap-x-14 xl:grid-cols-[repeat(3,max-content)] xl:gap-x-10 py-6"',
        'Platform scale',
        'Enterprise',
        'Idea to launch',
        '0 → 1',
        'Product ownership',
        'End-to-end',
        'href="#guestbook"',
        'Say Hi',
        'href="#kit"',
        'See My Tool Kit',
        'alt="Brandon Hamm"',
    ], false);
    $response->assertDontSee('See What I Build');
    $marquee = file_get_contents(resource_path('views/components/marquee.blade.php'));
    expect($marquee)->toContain("img.loading = 'eager';")
        ->and($marquee)->toContain('new IntersectionObserver(');

    $response->assertDontSee('About Me');
    $response->assertSee('typing-animation visible text-pale-night-black', false);
    expect(file_get_contents(resource_path('js/app.js')))->not->toContain('typeHeading')
        ->and(file_get_contents(resource_path('js/app.js')))->toContain('cycleHeroText');
    $response->assertDontSee('about-portrait', false);
    $response->assertDontSee('dot-matrix-container', false);
    $response->assertDontSee('avatar-container', false);
    $response->assertSee('grid w-full max-w-7xl gap-px border-t border-zinc-200 bg-zinc-200 lg:grid-cols-[minmax(0,25rem)_minmax(0,1fr)]', false);
    $response->assertSee('py-12 dark:border-frame">', false);
    $response->assertSee('<p class="font-brand text-pale-night-black dark:text-pale-night-white text-2xl font-normal md:text-4xl"><span aria-hidden="true" class="text-pale-night-blue mr-2 md:mr-3">[</span>Brandon Hamm', false);
    $response->assertSee('terminal-window relative overflow-hidden border-t', false);
    $response->assertDontSee('overflow-hidden rounded-3xl border border-pale-night-black/10', false);
    $response->assertSee('--logo-tone: 0.75', false);
    $response->assertSee('--logo-tone: 1.25', false);
    $response->assertSee('dark:opacity-[calc(0.55*var(--logo-tone))]', false);
    $response->assertSee('md:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]', false);
    $response->assertSeeInOrder(['id="app"', 'max-w-7xl -translate-x-1/2 border-x', 'id="expertise"', '-mt-12 mb-12', 'id="experience" class="relative -mt-[calc(3rem+1px)] mb-12"', '-mt-12 mb-12', 'id="guestbook"', '-mt-12 mb-12', 'id="kit"', '-mt-12 mb-12', 'data-ship-it'], false);
    expect(file_get_contents(resource_path('css/app.css')))->toContain('scroll-padding-top: calc(4rem - 1px);');
    $response->assertSee('<img class="relative block h-auto w-full max-w-none md:h-135 md:w-auto" src="/images/me2-1024.webp"', false);
    $response->assertDontSee('Primary Stack');
    $response->assertSee('dark:bg-[radial-gradient(circle,rgba(130,170,255,0.05),rgba(130,170,255,0.015)_45%,transparent_70%)]', false);
    $response->assertDontSee('bg-clip-text text-transparent bg-[length:200%_auto]', false);
    $response->assertDontSee('rounded-4xl border border-zinc-200', false);
    $response->assertSee('top-[100vh] bottom-0', false);
    $response->assertSee('guestbook-map-container relative isolate -mx-4 overflow-hidden border-t border-zinc-200', false);
    $response->assertDontSee('round 1.5rem', false);
    $response->assertSee('style="height: 600px; clip-path: inset(0); contain: paint;"', false);
    $response->assertSee('<section id="guestbook" class="relative mx-auto mb-12 w-full', false);
    $response->assertSee('data-ship-stage class="relative mx-auto flex h-full w-full max-w-7xl items-center justify-center px-4 pt-16', false);
    $response->assertSee('<div class="relative mx-auto mb-16 w-full max-w-7xl px-4 pt-[2.2rem] sm:px-6 md:pt-[3.3rem] lg:px-8">', false);
    $response->assertSee('<div class="relative -mx-4 flex items-end justify-end overflow-hidden sm:-mx-6 md:mx-0 md:-mr-6 lg:-mr-8">', false);
    $response->assertSee('class="sticky top-0 z-50 w-full"', false);
    $response->assertSee('absolute inset-0 -z-10 border-y border-zinc-200 backdrop-blur-md dark:border-frame', false);
    $response->assertSee('absolute inset-0 hidden border-x border-zinc-200 min-[1360px]:block', false);
    $response->assertDontSee('platforms for clients');
    $response->assertSee('aria-label="Primary"', false);
    $response->assertSee('aria-label="Mobile"', false);
    $response->assertSee('x-bind:aria-pressed="darkMode"', false);
    $response->assertSee('x-bind:aria-expanded="mobileMenuOpen"', false);
    $response->assertSee('aria-label="Close map"', false);
    $response->assertSee('srcset="/images/me2-1024.webp 1024w, /images/me2.webp 2030w"', false);
    expect(file_exists(public_path('images/me2-1024.webp')))->toBeTrue();
    $response->assertDontSee('final boss');
    $response->assertDontSee('not annoying about it');
    $response->assertSee('alt="Brandon Hamm"', false);

    $response->assertStatus(200);
});

test('site copy follows the release pass', function () {
    $response = $this->get('/');

    $response->assertSee('Brandon Hamm is a Senior Product Engineer building enterprise Laravel platforms: APIs, queues, observability, and the interfaces that tie them together.', false);
    $response->assertSee("queues that don't stall", false);
    $response->assertSee('<a href="https://cloud.laravel.com" class="relative after:absolute after:inset-x-0 after:-inset-y-3', false);
    $response->assertSee('"hasOccupation":{"@type":"Occupation","name":"Senior Product Engineer","occupationalCategory":"15-1252.00 Software Developers"', false);
    $response->assertSee('"knowsAbout":["PHP","Laravel"', false);
    $response->assertSee('<circle class="api-packet" cx="25" cy="80" r="3"', false);
    $response->assertSee('<circle class="db-query text-blh-red dark:text-pale-night-red" cx="133" cy="-4" r="3"', false);
    $response->assertDontSee('<circle class="api-response text-cyan-600 dark:text-pale-night-teal" r="3"', false);
    $response->assertSee('class="relative h-svh w-full overflow-x-clip"', false);
    $response->assertSeeInOrder(['<footer', 'absolute inset-y-0 left-1/2 hidden w-full max-w-7xl -translate-x-1/2 border-x', 'href="https://github.com/blhamm"'], false);
    $response->assertSee('leading-tight text-[clamp(1.125rem,5vw,3.5rem)] font-bold"', false);
    $response->assertDontSee('never go cold');
    $response->assertSee('Apps upgraded from Laravel 5 to the latest without downtime, plus packages proven in production first.');
    $response->assertSee('TypeScript and strict PHPStan catch contract mismatches long before code review.');
    $response->assertDontSee('so the compiler catches it first');
    $response->assertSee("How It's Used</h4>", false);
    $response->assertSee('Built as a small Laravel and MapKit demo. Thanks for being part of it.');
    $response->assertDontSee('Transparency is at the core of this project.');
    $response->assertSee('In Midnight, for heads-down focus and team calls.');
    $response->assertSee('Extra model access, handy for a second opinion on a tricky change.');

    expect(file_get_contents(resource_path('js/app.js')))
        ->toContain('"I build things people rely on.",')
        ->not->toContain('I write, test and ship code.')
        ->and(file_get_contents(resource_path('js/guestbook-map.js')))
        ->toContain("'Stopped by to say hi.'")
        ->not->toContain("'Thanks for stopping by!'")
        ->and(file_get_contents(resource_path('views/livewire/guestbook-form.blade.php')))
        ->toContain('Posting…');
});
