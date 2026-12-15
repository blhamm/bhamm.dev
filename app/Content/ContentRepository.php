<?php

namespace App\Content;

use InvalidArgumentException;
use Symfony\Component\Finder\SplFileInfo;

final class ContentRepository
{
    /** @var list<ContentDocument>|null */
    private ?array $documents = null;

    public function __construct(
        private readonly string $directory,
        private readonly ContentType $type,
        private readonly MarkdownRenderer $markdown,
    ) {}

    /**
     * Every file in the directory, including drafts, newest first.
     *
     * @return list<ContentDocument>
     */
    public function all(): array
    {
        if ($this->documents !== null) {
            return $this->documents;
        }

        if (! is_dir($this->directory)) {
            throw new InvalidArgumentException("Content directory [{$this->directory}] does not exist.");
        }

        $documents = [];

        foreach ($this->markdownFiles() as $file) {
            $contents = file_get_contents($file->getPathname());

            if ($contents === false) {
                throw new InvalidArgumentException("Could not read [{$file->getPathname()}].");
            }

            $documents[] = $this->markdown->document($contents, $file->getBasename('.md'), $this->type);
        }

        usort($documents, function (ContentDocument $left, ContentDocument $right): int {
            $byDate = $right->date->getTimestamp() <=> $left->date->getTimestamp();

            return $byDate !== 0 ? $byDate : $left->slug <=> $right->slug;
        });

        return $this->documents = $documents;
    }

    /**
     * @return list<ContentDocument>
     */
    public function published(): array
    {
        return array_values(array_filter(
            $this->all(),
            fn (ContentDocument $document): bool => $document->published,
        ));
    }

    public function find(string $slug): ?ContentDocument
    {
        foreach ($this->all() as $document) {
            if ($document->slug === $slug) {
                return $document;
            }
        }

        return null;
    }

    public function findPublished(string $slug): ?ContentDocument
    {
        $document = $this->find($slug);

        return $document !== null && $document->published ? $document : null;
    }

    /**
     * @return list<SplFileInfo>
     */
    private function markdownFiles(): array
    {
        $files = [];

        foreach (scandir($this->directory) ?: [] as $name) {
            if ($name === '.' || $name === '..' || str_starts_with($name, '.') || ! str_ends_with(strtolower($name), '.md')) {
                continue;
            }

            $path = $this->directory.DIRECTORY_SEPARATOR.$name;

            if (is_file($path)) {
                $files[] = new SplFileInfo($path, '', $name);
            }
        }

        return $files;
    }
}
