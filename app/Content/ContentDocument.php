<?php

namespace App\Content;

use Illuminate\Support\Carbon;

final readonly class ContentDocument
{
    /**
     * @param  list<string>  $tags
     * @param  array{role: ?string, stack: list<string>, outcome: ?string, related: list<string>}  $meta
     */
    public function __construct(
        public ContentType $type,
        public string $slug,
        public string $title,
        public string $description,
        public Carbon $date,
        public string $html,
        public int $readingMinutes,
        public array $tags,
        public bool $published,
        public bool $sample,
        public array $meta,
    ) {}

    public function readingLabel(bool $withRead = false): string
    {
        $label = $this->readingMinutes.' min';

        return $withRead ? $label.' read' : $label;
    }

    public function isoDate(): string
    {
        return $this->date->toDateString();
    }

    public function dateLabel(): string
    {
        return $this->date->format('j M Y');
    }

    public function url(): string
    {
        return match ($this->type) {
            ContentType::Blog => route('blog.show', $this->slug),
            ContentType::CaseStudy => route('case-studies.show', $this->slug),
        };
    }

    /**
     * @return array<string, mixed>
     */
    public function schema(): array
    {
        $origin = rtrim((string) config('app.url'), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => $this->type === ContentType::Blog ? 'BlogPosting' : 'Article',
            'headline' => $this->title,
            'description' => $this->description,
            'datePublished' => $this->isoDate(),
            'inLanguage' => 'en',
            'image' => $origin.'/images/og.png',
            'author' => [
                '@type' => 'Person',
                'name' => 'Brandon Hamm',
                'url' => $origin.'/',
            ],
            'mainEntityOfPage' => $this->url(),
        ];
    }
}
