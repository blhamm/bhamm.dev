<?php

it('names the services the site relies on and the cookies it sets', function () {
    $this->get('/')
        ->assertSee("Your IP address, so a repeat visit isn't counted twice.", false)
        ->assertSee('Cloudflare, which every request passes through on its way to the site.')
        ->assertSee('Apple MapKit, which draws the map, so your browser loads it from Apple.')
        ->assertSee('No advertising or tracking cookies')
        ->assertDontSee('be shared, sold');
});

it('loads nothing from an icon cdn', function () {
    $this->get('/')->assertDontSee('cdn.simpleicons.org', false);

    expect(public_path('images/kit/obsidian.svg'))->toBeReadableFile();
});

it('sends security headers with every page', function (string $path) {
    $this->get($path)
        ->assertHeader('Content-Security-Policy', "frame-ancestors 'self'; base-uri 'self'; object-src 'none'")
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
})->with(['home' => '/', 'llms.txt' => '/llms.txt']);
