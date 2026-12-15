<?php

use App\Content\ContentCatalog;
use App\Content\ContentType;
use App\Content\MarkdownRenderer;
use App\Content\ReadingTime;
use Illuminate\Support\Facades\File;

it('loads published posts from markdown files and keeps drafts off the index', function () {
    $blog = app(ContentCatalog::class)->blog();
    $published = collect($blog->published());

    expect($blog->all())->toHaveCount(3)
        ->and($published->map->slug->all())->toBe([
            'the-measure-of-a-line',
            'a-spinner-for-the-margin',
        ])
        ->and($blog->find('unpublished-note')?->published)->toBeFalse()
        ->and($published->firstWhere('slug', 'the-measure-of-a-line'))
        ->title->toBe('The measure of a line')
        ->description->toStartWith('A sample note')
        ->tags->toBe(['typography', 'reading'])
        ->sample->toBeTrue();

    $post = $published->firstWhere('slug', 'the-measure-of-a-line');
    $body = preg_replace('/\A---\R.*?\R---\R/s', '', File::get(base_path('content/blog/the-measure-of-a-line.md'))) ?? '';

    expect($post->readingMinutes)->toBe(ReadingTime::minutes($body))
        ->and($post->readingMinutes)->toBeGreaterThan(1);

    $this->get('/blog')
        ->assertOk()
        ->assertSee('Field notes')
        ->assertSee('The measure of a line')
        ->assertSee('A spinner for the margin')
        ->assertSee($post->readingLabel(), false)
        ->assertDontSee('A note that is not ready');
});

it('parses front matter, renders markdown, and ignores the front matter in the reading time', function () {
    $description = str_repeat('word ', 400);
    $document = app(MarkdownRenderer::class)->document(<<<MD
---
title: Custom title
description: {$description}
date: "2026-04-01"
slug: custom-slug
draft: true
tags:
  - one
  - two
---

Hello there friend.

```php
echo "hi";
```

<script>alert(1)</script>
MD, 'ignored-file', ContentType::Blog);

    expect($document->slug)->toBe('custom-slug')
        ->and($document->title)->toBe('Custom title')
        ->and($document->date->toDateString())->toBe('2026-04-01')
        ->and($document->tags)->toBe(['one', 'two'])
        ->and($document->published)->toBeFalse()
        ->and($document->readingMinutes)->toBe(1)
        ->and($document->html)->toContain('hljs')
        ->and($document->html)->toContain('echo')
        ->and($document->html)->not->toContain('<script>alert(1)</script>');
});

it('rejects a post that is missing a title', function () {
    expect(fn () => app(MarkdownRenderer::class)->document(<<<'MD'
---
description: No title here.
date: "2026-01-01"
---

Hello.
MD, 'bad-file', ContentType::Blog))->toThrow(InvalidArgumentException::class);
});

it('renders a post with meta tags, a styled body, and a reading chrome', function () {
    $post = app(ContentCatalog::class)->blog()->findPublished('the-measure-of-a-line');
    $response = $this->get('/blog/the-measure-of-a-line');

    $response->assertOk()
        ->assertSee('<title>The measure of a line | Brandon Hamm</title>', false)
        ->assertSee('<meta name="description" content="'.$post->description.'"', false)
        ->assertSee('<meta property="og:type" content="article">', false)
        ->assertSee('<meta property="og:title" content="The measure of a line | Brandon Hamm">', false)
        ->assertSee('<meta property="og:description" content="'.$post->description.'"', false)
        ->assertSee('<link rel="canonical" href="'.$post->url().'">', false)
        ->assertSee('<meta property="article:published_time" content="2026-12-08">', false)
        ->assertSee('BlogPosting', false)
        ->assertSee($post->readingLabel(true), false)
        ->assertSee('A length, not a width')
        ->assertSee('<blockquote', false)
        ->assertSee('<table', false)
        ->assertSee('src="/images/og.png"', false)
        ->assertSee('role="progressbar"', false)
        ->assertSee('defer="true"', false)
        ->assertSee('livewire', false)
        ->assertSee('aria-label="Reading font"', false)
        ->assertSee('reading-spinner', false)
        ->assertSee("localStorage.getItem('reading-progress')", false)
        ->assertSee("localStorage.getItem('reading-font')", false)
        ->assertSee('href="/blog/a-spinner-for-the-margin"', false)
        ->assertSee('target="_blank"', false)
        ->assertSee('rel="noopener noreferrer"', false);

    expect($response->getContent())
        ->toMatch('/<a href="\/blog\/a-spinner-for-the-margin">/');

    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain('@media (prefers-reduced-motion: no-preference)')
        ->toContain('.reading-spinner.is-scrolling::before')
        ->toContain('content: "⠋"')
        ->toContain('content: "⠙"');
});

it('returns 404 for a missing post, a draft, and a missing case study', function () {
    $this->get('/blog/not-a-real-post')->assertNotFound();
    $this->get('/blog/unpublished-note')->assertNotFound();
    $this->get('/case-studies/not-a-real-study')->assertNotFound();
});

it('renders a case study with its own metadata and links back to notes', function () {
    $study = app(ContentCatalog::class)->caseStudies()->findPublished('a-page-that-reads');

    expect($study)->not->toBeNull()
        ->and($study->meta['role'])->toBe('Design and engineering')
        ->and($study->meta['stack'])->toContain('Laravel', 'Iosevka')
        ->and($study->meta['outcome'])->toBe('A placeholder. No client, no launch, no metric.')
        ->and($study->meta['related'])->toBe([
            'the-measure-of-a-line',
            'a-spinner-for-the-margin',
        ]);

    $this->get('/case-studies')
        ->assertOk()
        ->assertSee('Selected work')
        ->assertSee('A page that reads')
        ->assertSee('Design and engineering')
        ->assertDontSee('A note that is not ready');

    $this->get('/case-studies/a-page-that-reads')
        ->assertOk()
        ->assertSee('<title>A page that reads | Brandon Hamm</title>', false)
        ->assertSee('The brief')
        ->assertSee('lg:col-span-4', false)
        ->assertSee('Design and engineering')
        ->assertSee('Iosevka')
        ->assertSee('The measure of a line')
        ->assertSee('/blog/the-measure-of-a-line', false)
        ->assertSee('href="/blog/a-spinner-for-the-margin"', false);
});

it('links the blog and case studies from the home page and keeps section links working elsewhere', function () {
    $home = $this->get('/')->assertOk()->getContent();

    expect(substr_count($home, 'href="'.route('blog.index').'"'))->toBe(2)
        ->and(substr_count($home, 'href="'.route('case-studies.index').'"'))->toBe(2)
        ->and(substr_count($home, 'href="#hero"'))->toBeGreaterThanOrEqual(2)
        ->and($home)->not->toContain('Field notes');

    $this->get('/blog')
        ->assertOk()
        ->assertSee('href="/#about"', false)
        ->assertSee('href="/#kit"', false)
        ->assertSee('href="'.route('blog.index').'"', false);
});
