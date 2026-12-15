<?php

namespace App\Content;

final class ContentCatalog
{
    public function __construct(private readonly MarkdownRenderer $markdown) {}

    public function blog(): ContentRepository
    {
        return new ContentRepository(base_path('content/blog'), ContentType::Blog, $this->markdown);
    }

    public function caseStudies(): ContentRepository
    {
        return new ContentRepository(base_path('content/case-studies'), ContentType::CaseStudy, $this->markdown);
    }
}
