<?php

it('lists the kit from the daily driver down', function () {
    $this->get('/')->assertSeeInOrder([
        'id="kit"',
        'My Tool Kit',
        'Daily Driver',
        '14" MacBook Pro M5',
        'Zed',
        'JetBrains',
        'Cloud & Infrastructure',
        'Ghostty',
        'Iosevka',
        'HTTPie',
        'AirPods Max',
        'LG 5K UltraFine',
        'Magic Keyboard',
        'Bear &amp; Obsidian',
        'Creative Stack',
        'Pakt Everyday 22L',
    ], false);

    expect($this->get('/')->getContent())->not->toContain('>Tool Kit</h3>');
});

it('gives each AI companion a card that links out', function (string $name, string $href, string $line) {
    $this->get('/')->assertSeeInOrder(['href="'.$href.'"', $name, $line], false);
})->with([
    'cursor' => ['Cursor', 'https://cursor.com', 'For quick multi-file changes when I want AI right in the editor.'],
    'claude' => ['Claude', 'https://claude.com/claude-code', 'Claude Code in my terminal, from refactors to copy edits.'],
    'paraframe' => ['Paraframe', 'https://paraframe.app', 'Design frames I can hand straight to Claude to build.'],
]);

it('names cloud and infrastructure in the companion row', function () {
    $this->get('/')
        ->assertDontSee('Junie', false)
        ->assertSeeInOrder([
            'aria-label="Laravel Cloud"',
            'viewBox="4 4 98 97"',
            'href="https://aws.amazon.com/"',
            'aria-label="AWS"',
            'viewBox="0 0 126.6 75.7"',
            '/images/kit/aws.svg#aws',
            'href="https://cloud.google.com/"',
            'aria-label="Google Cloud"',
            'viewBox="0 0 117.12 93.6"',
            '/images/kit/google-cloud.svg#google-cloud',
            'aria-label="Linux"',
            '/images/kit/tux-bw.svg',
            '/images/kit/tux-bw-inverted.svg',
            'Cloud & Infrastructure',
            'How I deploy and run production systems.',
        ], false);
});
