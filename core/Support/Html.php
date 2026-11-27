<?php

declare(strict_types=1);

namespace Gl\Support;

/**
 * Allowlist-based HTML sanitizer for blog bodies (no external deps).
 */
final class Html
{
    /** @var array<string, string[]> */
    private const ALLOWED = [
        'p' => ['class'],
        'br' => [],
        'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [],
        'ul' => [], 'ol' => [], 'li' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'blockquote' => ['class'],
        'span' => ['class'],
        'div' => ['class'],
        'small' => [],
        'hr' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => [], 'td' => [],
        'figure' => [], 'figcaption' => [],
    ];

    public static function sanitize(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        if (!class_exists(\DOMDocument::class)) {
            return strip_tags($html, '<p><br><h2><h3><h4><strong><b><em><i><ul><ol><li><a><img><blockquote>');
        }

        $doc = new \DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__root');
        if ($root === null) {
            return strip_tags($html);
        }

        self::clean($root, $doc);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        return trim($out);
    }

    private static function clean(\DOMNode $node, \DOMDocument $doc): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof \DOMComment) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'link', 'meta'], true)) {
                $node->removeChild($child);
                continue;
            }

            if (!isset(self::ALLOWED[$tag])) {
                // Unwrap: keep children, drop the tag
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            $allowedAttrs = self::ALLOWED[$tag];
            $attrs = [];
            foreach ($child->attributes as $attr) {
                $attrs[] = $attr->name;
            }
            foreach ($attrs as $name) {
                $lname = strtolower($name);
                if (!in_array($lname, $allowedAttrs, true) || str_starts_with($lname, 'on')) {
                    $child->removeAttribute($name);
                    continue;
                }
                if ($lname === 'href' || $lname === 'src') {
                    $val = trim($child->getAttribute($name));
                    if (!self::safeUrl($val)) {
                        $child->removeAttribute($name);
                    }
                }
            }
            if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                $child->setAttribute('rel', 'noopener');
            }

            self::clean($child, $doc);
        }
    }

    private static function safeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }
        $lower = strtolower($url);
        if (str_starts_with($lower, 'javascript:') || str_starts_with($lower, 'data:') || str_starts_with($lower, 'vbscript:')) {
            return false;
        }
        return true;
    }
}
