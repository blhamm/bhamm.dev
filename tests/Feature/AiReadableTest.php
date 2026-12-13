<?php

it('serves llms.txt correctly', function () {
    $response = $this->get('/llms.txt');

    $response->assertSuccessful();
    $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');
    $response->assertSee('Brandon Hamm', false);
    $response->assertSeeInOrder(['## Profile', 'Senior Product Engineer', '18+ years', 'Leadership:', 'Industries:', 'agency and enterprise client work', 'Cloud and infrastructure: Laravel Cloud is the default for shipping', 'AWS and Google Cloud are for mission-critical services and control planes', 'Linux is baseline DevOps', 'DigitalOcean', 'some Azure', 'Laravel Forge (account disabled)', 'Apple Developer Program for app distribution, not hosting', 'Selected impact:', 'Currently deepening: Go and Kubernetes', 'learning Rust', 'Availability: Not actively looking', 'Forward Deployed Engineer', 'Remote preferred', 'Contact: LinkedIn', '## About'], false);
    $response->assertDontSee('Junie', false);
    $response->assertDontSee('mailto:', false);
    $response->assertDontSee('Open to:', false);
});

it('serves llms-full.txt correctly', function () {
    $response = $this->get('/llms-full.txt');

    $response->assertSuccessful();
    $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');
    $response->assertSee('Brandon Hamm: Senior Product Engineer', false);
    $response->assertDontSee('Senior Software Engineer', false);
    $response->assertDontSee('#work', false);
    $response->assertSeeInOrder(['## Summary', '18+ years', 'Availability:** Not actively looking', '## Selected Impact', 'millions of records a day', '## Skills', 'Laravel Cloud is the default for shipping', 'AWS and Google Cloud are for mission-critical services and control planes', 'Linux is baseline DevOps', 'some Azure', 'Laravel Forge (account disabled)', 'Apple Developer Program for app distribution, not hosting'], false);
    $response->assertDontSee('Junie', false);
});

it('serves only the two llms files from the root', function () {
    $this->get('/robots-full.txt')->assertNotFound();
    $this->get('/llms-extra.txt')->assertNotFound();
});

it('includes the llms.txt discovery link in head', function () {
    $response = $this->get('/');

    $response->assertSuccessful();
    $response->assertSee('href="/llms.txt"', false);
    $response->assertSee('rel="help"', false);
    $response->assertSee('type="text/markdown"', false);
});

it('negotiates markdown content for AI crawlers', function () {
    $response = $this->withHeaders([
        'Accept' => 'text/markdown',
    ])->get('/');

    $response->assertSuccessful();
    $response->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');
    $response->assertSee('Brandon Hamm: Senior Product Engineer', false);

    $responseBot = $this->withHeaders([
        'User-Agent' => 'Mozilla/5.0 (compatible; GPTBot/1.0; +https://openai.com/gptbot)',
    ])->get('/');

    $responseBot->assertStatus(200);
    $responseBot->assertHeader('Content-Type', 'text/markdown; charset=UTF-8');
    $responseBot->assertSee('Brandon Hamm: Senior Product Engineer', false);
});
