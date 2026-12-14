<?php

use App\Models\Signee;

it('renders the hero name and opening line in the initial html', function () {
    $html = $this->get('/')->getContent();

    expect($html)->toContain('Brandon Hamm')
        ->and($html)->toContain("Hey, glad you're here.")
        ->and($html)->toContain('Senior Product Engineer')
        ->and($html)->toContain('id="hero-typing"');

    preg_match('/<h1\b[^>]*id="hero-typing"[^>]*>/s', $html, $hero);
    preg_match('/class="hero-identity[^"]*"/', $html, $identity);
    preg_match('/class="terminal-window[^"]*"/', $html, $terminal);

    expect($hero[0] ?? '')->not->toContain('opacity-0')
        ->and($identity[0] ?? '')->not->toContain('opacity-0')
        ->and($terminal[0] ?? '')->toContain('terminal-window')
        ->and($terminal[0] ?? '')->not->toContain('opacity-0');
});

it('defers livewire and flux and loads the app script as a module', function () {
    $html = $this->get('/')->getContent();

    expect($html)->toContain('type="module"')
        ->and($html)->toMatch('/<script[^>]*livewire[^>]*defer="true"/')
        ->and($html)->toMatch('/<script defer src="[^"]*\/flux\/flux(?:\.min)?\.js/');
});

it('preloads the subset brand face and does not request a third-party font stylesheet', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertDontSee('fonts.bunny.net', false);
    $response->assertSee('rel="preload"', false);
    $response->assertSee('as="font"', false);
    $response->assertSee('type="font/woff2"', false);
    $response->assertSee('Iosevka-Latin', false);

    $brand = file_get_contents(resource_path('fonts/Iosevka-Latin.woff2'));
    $sans = file_get_contents(resource_path('fonts/InstrumentSans-Latin.woff2'));

    expect(strlen($brand))->toBeLessThan(100 * 1024)
        ->and(strlen($sans))->toBeLessThan(100 * 1024);

    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)->toContain('Iosevka-Latin.woff2')
        ->and($css)->toContain('InstrumentSans-Latin.woff2')
        ->and($css)->toContain('size-adjust: 85%')
        ->and($css)->toContain('--font-sans: "Instrument Sans"')
        ->and($css)->not->toContain('Iosevka-Regular.woff2');
});

it('documents a year-long immutable cache for hashed build assets', function () {
    $htaccess = file_get_contents(public_path('.htaccess'));

    expect($htaccess)->toContain('build/assets/')
        ->and($htaccess)->toContain('max-age=31536000, immutable');
});

it('lets an anonymous home page use the back-forward cache', function () {
    $response = $this->get('/');

    $cache = (string) $response->headers->get('Cache-Control');

    expect($cache)->toContain('private')
        ->and($cache)->not->toContain('no-store');
});

it('keeps a signed-in guestbook page out of the back-forward cache', function () {
    $signee = Signee::create([
        'name' => 'Cache User',
        'email' => 'cache@example.com',
        'social_auth_type' => 'github',
    ]);

    $response = $this->actingAs($signee, 'signee')->get('/');

    expect((string) $response->headers->get('Cache-Control'))->toContain('no-store');
});

it('caps hero particles on small or low-power devices and pauses them while hidden', function () {
    $source = file_get_contents(resource_path('js/particles.js'));

    expect($source)->toContain('PARTICLE_MAX_SMALL = 48')
        ->and($source)->toContain('PARTICLE_MAX_LOW = 64')
        ->and($source)->toContain('!tabVisible')
        ->and($source)->toContain("visibilityState !== 'hidden'")
        ->and($source)->toContain('!isHeroVisible || !tabVisible');
});

it('starts MapKit when the guestbook is on screen or clicked, not a viewport early', function () {
    $source = file_get_contents(resource_path('js/guestbook-map.js'));

    expect($source)->toContain("rootMargin: '0px'")
        ->and($source)->toContain('if (active) start();')
        ->and($source)->not->toContain("rootMargin: '100% 0px'");
});

it('reveals the hero line by transform alone, with no paint per keystroke', function () {
    $app = file_get_contents(resource_path('js/app.js'));
    $css = file_get_contents(resource_path('css/app.css'));

    expect($app)
        ->toContain('typingWindow.animate(slide(-lineWidth, 0), timing)')
        ->toContain('glyphs.animate(slide(lineWidth, 0), timing)')
        ->toContain('easing: `steps(${Math.max(charCount, 1)}, jump-start)`')
        ->not->toContain('style.visibility')
        ->not->toContain('clipPath')
        ->not->toContain("setProperty('--typed'")
        ->and($css)
        ->toContain(".typing-window,\n.typing-glyphs {\n  display: inline-block;\n  will-change: transform;")
        ->toContain(".typing-caret {\n  position: absolute;")
        ->not->toContain('var(--typed');
});

it('cycles the hero name brackets and title with the header .dev colors', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)
        ->toContain(".header-dev,\n.hero-bracket,\n.hero-title {\n  color: var(--color-ink-blue);\n  animation: header-dev-cycle 12s linear infinite;")
        ->toContain("html.dark .header-dev,\nhtml.dark .hero-bracket,\nhtml.dark .hero-title {")
        ->toContain("  .hero-bracket,\n  .hero-title,\n")
        ->and($this->get('/')->getContent())
        ->toContain('<span aria-hidden="true" class="hero-bracket mr-2 md:mr-3">[</span>')
        ->toContain('<p class="hero-title font-brand mt-2 text-sm font-medium md:text-base">Senior Product Engineer</p>');
});

it('runs the hero terminal parallax on a scroll timeline where the browser has one', function () {
    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain('animation-timeline: scroll(root block);')
        ->toContain('@keyframes hero-terminal-rise')
        ->and(file_get_contents(resource_path('js/app.js')))
        ->toContain("if (terminalWrapper && !reduceMotionQuery.matches && !CSS.supports('animation-timeline: scroll()')) {");
});

it('holds screen-height sections steady while the browser toolbar shows and hides', function () {
    $html = $this->get('/')->getContent();

    expect($html)
        ->toContain("root.style.setProperty('--stable-svh', height + 'px');")
        ->toContain('if (width === lastWidth && !finePointer.matches) return;')
        ->toContain('<section id="hero" class="relative flex h-(--stable-svh)')
        ->toContain('class="relative h-(--stable-svh) w-full overflow-x-clip"')
        ->not->toContain('h-svh')
        ->and(file_get_contents(resource_path('css/app.css')))
        ->toContain('animation-range: 0 var(--stable-svh);')
        ->not->toContain('100svh;\n  z-index')
        ->and(file_get_contents(resource_path('js/ship-it.js')))
        ->toContain('stableViewportHeight() * (window.innerWidth < 768 ? 1.3 : 1.5)')
        ->not->toContain('window.innerHeight * (');
});

it('keeps the frame trace overlay off unless the build allows it', function () {
    expect(file_get_contents(resource_path('js/app.js')))
        ->toContain("const frameTraceAllowed = import.meta.env.VITE_FRAME_TRACE === 'true';")
        ->toContain("if (frameTraceAllowed && new URLSearchParams(window.location.search).get('debug') === 'trace') {")
        ->and(file_get_contents(base_path('.env.example')))
        ->toContain('VITE_FRAME_TRACE=false');
});

it('hops the footer bubble with a css animation once it has popped up', function () {
    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain('animation: footer-bubble-cycle 12s linear infinite, footer-bubble-hop 3s ease-in-out 0.8s 3;')
        ->toContain('animation-name: footer-bubble-cycle-dark, footer-bubble-hop;')
        ->toContain('.footer-bubble.footer-bubble-chatty { animation: none; }')
        ->and(file_get_contents(resource_path('js/ship-it.js')))
        ->toContain("bubble.classList.add('footer-bubble-chatty');")
        ->toContain("bubble?.classList.remove('footer-bubble-chatty');");
});
