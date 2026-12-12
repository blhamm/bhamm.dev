<?php

/**
 * @return list<string>
 */
function tagsIn(string $html, string $tag): array
{
    preg_match_all('/<'.$tag.'\b[^>]*>/s', $html, $matches);

    return $matches[0];
}

it('has exactly one top-level heading', function () {
    expect(tagsIn($this->get('/')->getContent(), 'h1'))->toHaveCount(1);
});

it('gives every image alt text, empty when it is decoration', function () {
    expect(tagsIn($this->get('/')->getContent(), 'img'))
        ->not->toBeEmpty()
        ->each->toMatch('/\salt="[^"]*"/');
});

it('opens outside links in a new tab without handing over the opener', function () {
    $newTabLinks = array_filter(
        tagsIn($this->get('/')->getContent(), 'a'),
        fn (string $link) => str_contains($link, 'target="_blank"'),
    );

    expect($newTabLinks)->not->toBeEmpty()
        ->each->toMatch('/rel="[^"]*noopener/');
});

it('serves every local image the page asks for', function () {
    preg_match_all('/(?:src|srcset)="([^"]+)"/', $this->get('/')->getContent(), $attributes);

    $paths = collect($attributes[1])
        ->flatMap(fn (string $value) => explode(',', $value))
        ->map(fn (string $candidate) => strtok(trim($candidate), ' '))
        ->filter(fn (string $url) => str_starts_with($url, '/images/'))
        ->unique();

    expect($paths)->not->toBeEmpty();

    foreach ($paths as $path) {
        expect(public_path(ltrim($path, '/')))->toBeReadableFile();
    }
});

it('opens the map with a real button, so a keyboard can reach it', function () {
    $this->get('/')
        ->assertSeeInOrder(['<button type="button" x-show="!isActivated"', 'Explore the map'], false)
        ->assertSee('aria-label="Close map"', false);
});

it('respects reduced motion in every scripted animation', function (string $script) {
    expect(file_get_contents(resource_path($script)))->toContain('prefers-reduced-motion: reduce');
})->with([
    'hero typewriter and scroll scenes' => 'js/app.js',
    'deploy finale' => 'js/ship-it.js',
    'expertise art' => 'js/expertise-animations.js',
]);

it('lets a keyboard skip past the hero and header to the content', function () {
    $this->get('/')->assertSeeInOrder(['<body', '<a href="#about"', 'Skip to content', '<main'], false);
});

it('nests the privacy policy headings under its title', function () {
    $this->get('/')->assertSeeInOrder(['<h2', 'Privacy Policy', '<h3', 'What I Collect', '<h3', 'Cookies'], false);
});
