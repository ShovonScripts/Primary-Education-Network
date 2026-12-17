<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'pre', 'code', 'a', 'img', 'table', 'thead',
        'tbody', 'tr', 'th', 'td', 'hr', 'span', 'div',
    ];

    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        '*' => ['class'],
    ];

    /**
     * Sanitize user-submitted HTML to prevent stored XSS while preserving formatting.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $allowed = '<' . implode('><', self::ALLOWED_TAGS) . '>';
        $stripped = strip_tags($html, $allowed);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrorState = libxml_use_internal_errors(true);

        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div>' . $stripped . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorState);

        $root = $dom->getElementsByTagName('div')->item(0);
        if (! $root) {
            return e($html);
        }

        self::sanitizeNode($root);

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $dom->saveHTML($child);
        }

        return $result;
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        if ($node instanceof DOMElement) {
            $tag = strtolower($node->tagName);
            $tagAllowed = self::ALLOWED_ATTRS[$tag] ?? [];
            $globalAllowed = self::ALLOWED_ATTRS['*'] ?? [];
            $allowedAttrs = array_merge($tagAllowed, $globalAllowed);

            $toRemove = [];
            foreach ($node->attributes as $attr) {
                $name = strtolower($attr->nodeName);
                $value = trim($attr->nodeValue);

                if (str_starts_with($name, 'on') || ! in_array($name, $allowedAttrs, true)) {
                    $toRemove[] = $attr->nodeName;
                    continue;
                }

                if (in_array($name, ['href', 'src'], true) && self::isUnsafeUrl($value)) {
                    $toRemove[] = $attr->nodeName;
                }
            }

            foreach ($toRemove as $attrName) {
                $node->removeAttribute($attrName);
            }

            if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
                $node->setAttribute('rel', 'noopener noreferrer');
            }
        }

        foreach (iterator_to_array($node->childNodes) as $child) {
            self::sanitizeNode($child);
        }
    }

    private static function isUnsafeUrl(string $url): bool
    {
        $normalized = preg_replace('/[\x00-\x20]+/', '', strtolower($url)) ?? '';

        return str_starts_with($normalized, 'javascript:')
            || str_starts_with($normalized, 'vbscript:')
            || str_starts_with($normalized, 'data:');
    }
}
