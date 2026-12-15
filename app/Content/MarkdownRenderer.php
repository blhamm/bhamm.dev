<?php

namespace App\Content;

use Illuminate\Support\Carbon;
use InvalidArgumentException;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Exception\CommonMarkException;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\IndentedCode;
use League\CommonMark\Extension\FrontMatter\Exception\InvalidFrontMatterException;
use League\CommonMark\Extension\FrontMatter\FrontMatterExtension;
use League\CommonMark\Extension\FrontMatter\Output\RenderedContentWithFrontMatter;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;
use League\CommonMark\Output\RenderedContentInterface;

final class MarkdownRenderer
{
    private MarkdownConverter $converter;

    public function __construct()
    {
        $environment = new Environment([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);
        $environment->addExtension(new FrontMatterExtension);
        $environment->addRenderer(FencedCode::class, new HighlightedCodeRenderer, 10);
        $environment->addRenderer(IndentedCode::class, new HighlightedCodeRenderer, 10);

        $this->converter = new MarkdownConverter($environment);
    }

    /**
     * @throws InvalidArgumentException When the file is missing a title, description, date, or a usable slug.
     */
    public function document(string $markdown, string $fallbackSlug, ContentType $type): ContentDocument
    {
        try {
            $result = $this->converter->convert($markdown);
        } catch (InvalidFrontMatterException|CommonMarkException $exception) {
            throw new InvalidArgumentException("Could not read [{$fallbackSlug}]: {$exception->getMessage()}", 0, $exception);
        }

        $front = $this->frontMatter($result, $fallbackSlug);
        $slug = $this->slug($front, $fallbackSlug);
        $title = $this->requiredString($front, 'title', $slug);
        $description = $this->requiredString($front, 'description', $slug);
        $body = preg_replace('/\A---\R.*?\R---\R/s', '', $markdown) ?? $markdown;
        $draft = ($front['draft'] ?? false) === true;

        return new ContentDocument(
            type: $type,
            slug: $slug,
            title: $title,
            description: $description,
            date: $this->date($front['date'] ?? null, $slug),
            html: HtmlDocument::enhance($result->getContent()),
            readingMinutes: ReadingTime::minutes($body),
            tags: $this->stringList($front['tags'] ?? null),
            published: array_key_exists('published', $front) ? $front['published'] === true : ! $draft,
            sample: ($front['sample'] ?? false) === true,
            meta: [
                'role' => $this->optionalString($front['role'] ?? null),
                'stack' => $this->stringList($front['stack'] ?? null),
                'outcome' => $this->optionalString($front['outcome'] ?? null),
                'related' => $this->stringList($front['related'] ?? null),
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function frontMatter(RenderedContentInterface $result, string $slug): array
    {
        $parsed = $result instanceof RenderedContentWithFrontMatter ? $result->getFrontMatter() : [];

        if ($parsed === null) {
            $parsed = [];
        }

        if (! is_array($parsed)) {
            throw new InvalidArgumentException("Front matter in [{$slug}] must be a map.");
        }

        $front = [];

        foreach ($parsed as $key => $value) {
            if (is_string($key)) {
                $front[$key] = $value;
            }
        }

        return $front;
    }

    /**
     * @param  array<string, mixed>  $front
     */
    private function slug(array $front, string $fallbackSlug): string
    {
        $explicit = $front['slug'] ?? null;
        $slug = is_string($explicit) && trim($explicit) !== '' ? trim($explicit) : $fallbackSlug;

        if (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) !== 1) {
            throw new InvalidArgumentException("Content [{$fallbackSlug}] has an invalid slug [{$slug}]. Use lowercase words separated by hyphens.");
        }

        return $slug;
    }

    /**
     * @param  array<string, mixed>  $front
     */
    private function requiredString(array $front, string $key, string $slug): string
    {
        $value = $front[$key] ?? null;

        if (! is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException("Content [{$slug}] is missing a {$key}.");
        }

        return trim($value);
    }

    private function optionalString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }

    private function date(mixed $value, string $slug): Carbon
    {
        if (! is_string($value) && ! $value instanceof \DateTimeInterface) {
            throw new InvalidArgumentException("Content [{$slug}] is missing a date.");
        }

        try {
            return Carbon::parse($value)->startOfDay();
        } catch (\Exception $exception) {
            throw new InvalidArgumentException("Content [{$slug}] has an invalid date.", 0, $exception);
        }
    }

    /**
     * @return list<string>
     */
    private function stringList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $strings = [];

        foreach ($value as $item) {
            if (is_string($item) && trim($item) !== '') {
                $strings[] = trim($item);
            }
        }

        return $strings;
    }
}
