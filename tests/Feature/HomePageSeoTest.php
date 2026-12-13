<?php

/**
 * @return array<string, mixed>
 */
function structuredData(string $html): array
{
    preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $match);

    return json_decode($match[1] ?? 'null', true) ?? [];
}

it('gives the page a title, description and canonical url', function () {
    $this->get('/')
        ->assertSee('<title>Brandon Hamm | Senior Product Engineer</title>', false)
        ->assertSee('<meta name="description" content="Brandon Hamm is a Senior Product Engineer building enterprise Laravel platforms: APIs, queues, observability, and the interfaces that tie them together.">', false)
        ->assertSee('<link rel="canonical" href="'.rtrim(config('app.url'), '/').'/">', false);
});

it('previews as a large card on social sites', function () {
    $this->get('/')
        ->assertSee('<meta property="og:type" content="profile">', false)
        ->assertSee('<meta property="og:image:width" content="1200">', false)
        ->assertSee('<meta property="og:image:height" content="630">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

    [$width, $height] = getimagesize(public_path('images/og.png'));

    expect([$width, $height])->toBe([1200, 630]);
});

it('describes the person, skills and occupation as schema.org data', function () {
    $person = structuredData($this->get('/')->getContent());

    expect($person)
        ->toMatchArray([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'Brandon Hamm',
            'jobTitle' => 'Senior Product Engineer',
            'sameAs' => ['https://github.com/blhamm', 'https://www.linkedin.com/in/blhamm/'],
        ])
        ->and($person['knowsAbout'])->toContain('PHP', 'Laravel', 'PostgreSQL', 'Terraform', 'AWS', 'Google Cloud', 'DigitalOcean', 'Laravel Cloud', 'Laravel Forge', 'Linux', 'Azure', 'Apple Developer Program')
        ->and($person['hasOccupation'])->toMatchArray([
            '@type' => 'Occupation',
            'name' => 'Senior Product Engineer',
            'occupationalCategory' => '15-1252.00 Software Developers',
        ]);
});
