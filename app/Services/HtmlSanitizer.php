<?php

namespace App\Services;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote',
        'pre', 'code', 'a', 'hr',
    ];

    public static function sanitize(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        // Convert plain text (no HTML tags) into paragraphs safely
        if ($html === strip_tags($html)) {
            $paragraphs = preg_split("/\R{2,}/", $html) ?: [$html];

            return implode("\n", array_map(
                fn (string $p): string => '<p>' . nl2br(e(trim($p))) . '</p>',
                array_filter($paragraphs, fn (string $p): bool => trim($p) !== '')
            ));
        }

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="sanitized-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('sanitized-root');
        if (! $root) {
            return '<p>' . e(strip_tags($html)) . '</p>';
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeNode(\DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input'], true)) {
                $node->removeChild($child);
                continue;
            }

            self::sanitizeNode($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            // Strip unsafe attributes
            $attrsToRemove = [];
            foreach ($child->attributes as $attr) {
                $attrName = strtolower($attr->name);
                if ($tag === 'a' && in_array($attrName, ['href', 'title', 'target', 'rel'], true)) {
                    continue;
                }
                $attrsToRemove[] = $attr->name;
            }
            foreach ($attrsToRemove as $attrName) {
                $child->removeAttribute($attrName);
            }

            if ($tag === 'a') {
                $href = trim($child->getAttribute('href'));
                if ($href === '' || ! preg_match('#^(https?://|mailto:|/)#i', $href)) {
                    $child->removeAttribute('href');
                } elseif (str_starts_with($href, 'http')) {
                    $child->setAttribute('rel', 'noopener noreferrer');
                    if ($child->getAttribute('target') !== '_blank') {
                        $child->removeAttribute('target');
                    }
                }
            }
        }
    }
}

