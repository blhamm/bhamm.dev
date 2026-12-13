<?php

it('lists the kit from the daily driver down', function () {
    $this->get('/')->assertSeeInOrder([
        'id="kit"',
        'My Tool Kit',
        'Daily Driver',
        '14" MacBook Pro M5',
        'Zed',
        'JetBrains',
        'Cursor',
        'Claude',
        'Paraframe',
        'Junie',
        'Laravel Cloud',
        'AWS',
        'Google Cloud',
        'Linux',
        'Ghostty',
        'Iosevka',
        'HTTPie',
        'Bear &amp; Obsidian',
        'Creative Stack',
        'Pakt Everyday 22L',
        'AirPods Max',
        'LG 5K UltraFine',
        'Magic Keyboard',
    ], false);

    expect($this->get('/')->getContent())->not->toContain('>Tool Kit</h3>');
});

it('gives each AI companion a card that links out', function (string $name, string $href, string $line) {
    $this->get('/')->assertSeeInOrder(['href="'.$href.'"', $name, $line], false);
})->with([
    'cursor' => ['Cursor', 'https://cursor.com', 'For quick multi-file changes when I want AI right in the editor.'],
    'claude' => ['Claude', 'https://claude.com/claude-code', 'Claude Code in my terminal, from refactors to copy edits.'],
    'paraframe' => ['Paraframe', 'https://paraframe.app', 'Design frames I can hand straight to Claude to build.'],
    'junie' => ['Junie', 'https://junie.jetbrains.com', 'Extra model access, handy for a second opinion on a tricky change.'],
    'laravel cloud' => ['Laravel Cloud', 'https://cloud.laravel.com', 'My go-to for shipping most things.'],
    'aws' => ['AWS', 'https://aws.amazon.com/', 'For mission-critical services and control planes.'],
    'google cloud' => ['Google Cloud', 'https://cloud.google.com/', 'Same job as AWS, when the stack lives there.'],
    'linux' => ['Linux', 'https://www.kernel.org/', 'Baseline DevOps: servers, shells, and what\'s under them.'],
]);
