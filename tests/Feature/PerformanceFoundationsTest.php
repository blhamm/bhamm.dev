<?php

use App\Models\Signee;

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
