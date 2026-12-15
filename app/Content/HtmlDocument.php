<?php

namespace App\Content;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Str;

final class HtmlDocument
{
    /**
     * Give headings anchors, open outside links safely, and let wide tables scroll.
     */
    public static function enhance(string $html): string
    {
        [$dom, $root] = self::load($html);

        if (! $root instanceof DOMElement) {
            return $html;
        }

        self::anchorHeadings($root);
        self::guardLinks($root);
        self::prepareMedia($dom, $root);

        return self::innerHtml($dom, $root);
    }

    /**
     * Break a case study into a lead and one block per h2, so the heading can sit in the margin.
     *
     * @return array{lead: string, sections: list<array{id: string, title: string, html: string}>}
     */
    public static function split(string $html): array
    {
        [$dom, $root] = self::load($html);

        if (! $root instanceof DOMElement) {
            return ['lead' => $html, 'sections' => []];
        }

        $lead = '';
        $sections = [];
        $current = null;

        foreach ($root->childNodes as $child) {
            if ($child instanceof DOMElement && strtolower($child->tagName) === 'h2') {
                if (is_array($current)) {
                    $sections[] = $current;
                }

                $title = trim($child->textContent);
                $id = $child->getAttribute('id');

                if ($id === '') {
                    $id = Str::slug($title) ?: 'section';
                }

                $current = [
                    'id' => $id,
                    'title' => $title,
                    'html' => '',
                ];

                continue;
            }

            $chunk = $dom->saveHTML($child);

            if (! is_string($chunk)) {
                continue;
            }

            if (is_array($current)) {
                $current['html'] .= $chunk;
            } else {
                $lead .= $chunk;
            }
        }

        if (is_array($current)) {
            $sections[] = $current;
        }

        return [
            'lead' => trim($lead),
            'sections' => $sections,
        ];
    }

    /**
     * @return array{0: DOMDocument, 1: ?DOMElement}
     */
    private static function load(string $html): array
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $encoded = mb_encode_numericentity(
            '<div id="content-root">'.$html.'</div>',
            [0x80, 0x10FFFF, 0, 0x1FFFFF],
            'UTF-8',
        );
        $dom->loadHTML('<?xml encoding="UTF-8">'.$encoded, LIBXML_NOERROR | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $found = (new DOMXPath($dom))->query('//*[@id="content-root"]');
        $root = $found instanceof \DOMNodeList ? $found->item(0) : null;

        return [$dom, $root instanceof DOMElement ? $root : null];
    }

    private static function innerHtml(DOMDocument $dom, DOMElement $root): string
    {
        $html = '';

        foreach ($root->childNodes as $child) {
            $chunk = $dom->saveHTML($child);

            if (is_string($chunk)) {
                $html .= $chunk;
            }
        }

        return $html;
    }

    private static function anchorHeadings(DOMElement $root): void
    {
        $seen = [];
        $headings = array_merge(
            self::elements($root, 'h1'),
            self::elements($root, 'h2'),
            self::elements($root, 'h3'),
            self::elements($root, 'h4'),
        );

        foreach ($headings as $heading) {
            $base = Str::slug(trim($heading->textContent)) ?: 'section';
            $id = $base;
            $suffix = 2;

            while (isset($seen[$id])) {
                $id = $base.'-'.$suffix;
                $suffix++;
            }

            $seen[$id] = true;
            $heading->setAttribute('id', $id);
        }
    }

    private static function guardLinks(DOMElement $root): void
    {
        foreach (self::elements($root, 'a') as $link) {
            $href = $link->getAttribute('href');

            if (! self::isExternal($href)) {
                continue;
            }

            $link->setAttribute('target', '_blank');
            $link->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function prepareMedia(DOMDocument $dom, DOMElement $root): void
    {
        foreach (self::elements($root, 'img') as $image) {
            $image->setAttribute('loading', 'lazy');
            $image->setAttribute('decoding', 'async');
        }

        foreach (self::elements($root, 'table') as $table) {
            $parent = $table->parentNode;

            if (! $parent instanceof DOMNode || ($parent instanceof DOMElement && $parent->getAttribute('class') === 'table-scroll')) {
                continue;
            }

            $wrap = $dom->createElement('div');
            $wrap->setAttribute('class', 'table-scroll');
            $parent->insertBefore($wrap, $table);
            $wrap->appendChild($table);
        }
    }

    /**
     * @return list<DOMElement>
     */
    private static function elements(DOMElement $root, string $name): array
    {
        $found = [];

        foreach ($root->getElementsByTagName($name) as $element) {
            $found[] = $element;
        }

        return $found;
    }

    private static function isExternal(string $href): bool
    {
        if (
            $href === ''
            || str_starts_with($href, '#')
            || str_starts_with($href, 'mailto:')
            || (str_starts_with($href, '/') && ! str_starts_with($href, '//'))
        ) {
            return false;
        }

        $host = parse_url($href, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return false;
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

        return ! is_string($appHost) || strcasecmp($host, $appHost) !== 0;
    }
}
