<?php

it('lists the kit from the daily driver down', function () {
    $this->get('/')->assertSeeInOrder([
        'id="kit"',
        'My Tool Kit',
        'Daily Driver',
        '14" MacBook Pro M5',
        'Zed',
        'JetBrains',
        'AI Companions',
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
});

it('gives each AI companion a card that links out', function (string $name, string $href, string $line) {
    $this->get('/')->assertSeeInOrder(['href="'.$href.'"', $name, $line], false);
})->with([
    'cursor' => ['Cursor', 'https://cursor.com', 'For quick multi-file changes when I want AI right in the editor.'],
    'claude' => ['Claude', 'https://claude.com/claude-code', 'Claude Code in my terminal, from refactors to copy edits.'],
    'paraframe' => ['Paraframe', 'https://paraframe.app', 'Design frames I can hand straight to Claude to build.'],
    'junie' => ['Junie', 'https://junie.jetbrains.com', 'Extra model access, handy for a second opinion on a tricky change.'],
]);
