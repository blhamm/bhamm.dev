<?php

it('names every brand shipped for, in a labelled section', function () {
    $this->get('/')
        ->assertSee('aria-labelledby="experience-label"', false)
        ->assertSeeInOrder([
            "Brands I've Shipped For",
            'Travel, finance &amp; hospitality',
            'alt="American Express"',
            'alt="Starbucks"',
            'alt="Uber"',
            'alt="Chase"',
            'alt="United Airlines"',
            'alt="Emirates"',
            'alt="Marriott"',
            'alt="Lufthansa"',
            'alt="Air Canada"',
            'alt="Singapore Airlines"',
            'alt="Cathay Pacific"',
        ], false);
});

it('lets the moving logos be paused', function () {
    $this->get('/')
        ->assertSee('x-bind:aria-pressed="paused"', false)
        ->assertSee('aria-label="Pause the logos"', false)
        ->assertSee('x-bind:data-paused="paused"', false);

    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain(".marquee[data-paused] > .marquee-track {\n  animation-play-state: paused;");
});

it('keeps the logos still for reduced motion', function () {
    expect(file_get_contents(resource_path('views/components/marquee.blade.php')))
        ->toContain("if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;");
});
