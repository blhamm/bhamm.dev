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

it('dates every sitemap entry and lists the llms files', function () {
    $sitemap = simplexml_load_file(public_path('sitemap.xml'));

    $urls = [];
    foreach ($sitemap->url as $url) {
        $urls[] = (string) $url->loc;
    }

    expect($urls)->toBe([
        'https://bhamm.dev/',
        'https://bhamm.dev/llms.txt',
        'https://bhamm.dev/llms-full.txt',
        'https://bhamm.dev/blog',
        'https://bhamm.dev/blog/the-measure-of-a-line',
        'https://bhamm.dev/blog/a-spinner-for-the-margin',
        'https://bhamm.dev/case-studies',
        'https://bhamm.dev/case-studies/a-page-that-reads',
    ]);

    foreach ($sitemap->url as $url) {
        expect((string) $url->lastmod)->toMatch('/^\d{4}-\d{2}-\d{2}$/');
    }
});
