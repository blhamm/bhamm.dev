<?php

dataset('expertise areas', [
    'laravel' => ['laravel', 'Laravel &amp; PHP'],
    'api' => ['api', 'API &amp; Backend System Design'],
    'database' => ['database', 'Databases &amp; Data Layer'],
    'observability' => ['observability', 'Observability &amp; System Reliability'],
    'devops' => ['devops', 'Deployment &amp; Infrastructure'],
    'engineering' => ['engineering', 'Engineering Standards &amp; Craft'],
    'frontend' => ['frontend', 'Frontend Architecture &amp; Design Systems'],
]);

it('pairs each area tab with its panel', function (string $key, string $title) {
    $this->get('/')
        ->assertSee('id="expertise-tab-'.$key.'"', false)
        ->assertSee('id="expertise-panel-'.$key.'"', false)
        ->assertSee($title, false);
})->with('expertise areas');

it('labels the area list for screen readers and keeps a heading for the section', function () {
    $this->get('/')
        ->assertSee('<h2 id="expertise-heading" class="sr-only">Expertise</h2>', false)
        ->assertSee('aria-label="Expertise areas"', false)
        ->assertSee('7 areas');
});

it('can be driven by keyboard, swipe and the back button', function () {
    $this->get('/')
        ->assertSee('x-on:keydown.down.prevent="focusArea(1)"', false)
        ->assertSee('aria-label="Back to all areas"', false)
        ->assertSee('x-on:touchstart.passive="swipeStart($event)"', false)
        ->assertSee('aria-label="Next area: API &amp; Backend System Design"', false)
        ->assertSee('x-data="expertiseExplorer(', false);

    expect(file_get_contents(resource_path('js/expertise-explorer.js')))
        ->toContain("history.pushState({ expertise: key }, '', next)")
        ->toContain("window.addEventListener('popstate'");
});

it('walks through the laravel area in order', function () {
    $this->get('/')->assertSeeInOrder([
        'Since Laravel 3.2',
        'Eloquent &amp; Query Tuning',
        'Queues &amp; Horizon',
        'Testing with Pest',
        'Upgrades &amp; Packages',
        'Tenancy',
    ], false);
});

it('shows what is being learned now, with a link to Laravel for Go', function () {
    $this->get('/')
        ->assertSee('Currently Exploring')
        ->assertSee('Go, Kubernetes, and Rust')
        ->assertSee('href="https://pkg.go.dev/go.laravel.com"', false);
});

it('starts every moving dot at a real position, so reverting a scene restores a valid one', function () {
    $html = $this->get('/')->getContent();

    preg_match_all('/<circle class="(?:api-packet|api-response|db-query)[^"]*"[^>]*>/', $html, $dots);

    expect($dots[0])->toHaveCount(5)
        ->each(fn ($dot) => $dot->toMatch('/ cx="-?\d+" cy="-?\d+"/'));
});
