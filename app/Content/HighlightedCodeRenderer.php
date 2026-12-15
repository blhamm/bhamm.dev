<?php

namespace App\Content;

use Highlight\Highlighter;
use League\CommonMark\Exception\InvalidArgumentException;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\IndentedCode;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

final class HighlightedCodeRenderer implements NodeRendererInterface
{
    private Highlighter $highlighter;

    public function __construct()
    {
        $this->highlighter = new Highlighter;
    }

    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        if (! $node instanceof FencedCode && ! $node instanceof IndentedCode) {
            throw new InvalidArgumentException('Expected a code block.');
        }

        $literal = $node->getLiteral();
        $info = $node instanceof FencedCode ? $node->getInfo() : null;
        [$label, $language] = $this->languages($info);
        $code = $language === null ? e($literal) : $this->highlighted($language, $literal);
        $class = $language === null ? 'hljs' : 'hljs language-'.$language;
        $caption = $label === null ? '' : '<figcaption class="code-label">'.e($label).'</figcaption>';

        return '<figure class="code-block">'.$caption.'<pre class="terminal-scrollbar"><code class="'.$class.'">'.$code.'</code></pre></figure>';
    }

    /**
     * @return array{0: ?string, 1: ?string} The visible label, then the highlighter name.
     */
    private function languages(?string $info): array
    {
        $token = strtolower(trim((string) preg_replace('/\s+.*/', '', trim((string) $info))));

        if ($token === '' || preg_match('/^[a-z0-9#+.-]+$/', $token) !== 1) {
            return [null, null];
        }

        $language = match ($token) {
            'js', 'jsx', 'node' => 'javascript',
            'ts', 'tsx' => 'typescript',
            'sh', 'shell', 'zsh', 'console', 'bash' => 'bash',
            'yml' => 'yaml',
            'md' => 'markdown',
            'html', 'svg' => 'xml',
            'py' => 'python',
            'rb' => 'ruby',
            'plaintext', 'text', 'txt' => 'plaintext',
            default => $token,
        };

        return [$token, $language];
    }

    private function highlighted(string $language, string $code): string
    {
        try {
            $result = $this->highlighter->highlight($language, $code);
        } catch (\DomainException) {
            return e($code);
        }

        $value = get_object_vars($result)['value'] ?? null;

        return is_string($value) && $value !== '' ? $value : e($code);
    }
}
