<?php

it('lists the home page in the sitemap', function () {
    $sitemap = simplexml_load_file(public_path('sitemap.xml'));

    expect($sitemap)->not->toBeFalse()
        ->and((string) $sitemap->url[0]->loc)->toBe('https://bhamm.dev/');
});

it('points crawlers at the sitemap from robots.txt', function () {
    expect(file_get_contents(public_path('robots.txt')))
        ->toContain('Sitemap: https://bhamm.dev/sitemap.xml')
        ->toContain("Disallow:\n");
});
