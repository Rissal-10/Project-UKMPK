<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class RichHtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'strike',
        'a', 'span', 'h2', 'h3', 'ul', 'ol', 'li', 'img',
    ];

    private const GLOBAL_ATTRS = ['class'];

    private const ATTRS_BY_TAG = [
        'a' => ['href', 'target', 'rel'],
        'p' => ['style'],
        'span' => ['style'],
        'strong' => ['style'],
        'b' => ['style'],
        'em' => ['style'],
        'i' => ['style'],
        'img' => ['src', 'alt', 'loading'],
    ];

    private const ALLOWED_FONT_SIZES_PX = [11, 12, 14, 16, 18, 20, 24];

    private const FONT_SIZE_CLASSES = [
        11 => 'article-fs-11',
        12 => 'article-fs-12',
        14 => 'article-fs-14',
        16 => 'article-fs-16',
        18 => 'article-fs-18',
        20 => 'article-fs-20',
        24 => 'article-fs-24',
    ];

    private const SAFE_CLASSES = [
        'article-link', 'ql-size-small', 'ql-size-large', 'ql-size-huge',
        'ql-align-center', 'ql-align-right', 'ql-align-justify',
        'article-fs-11', 'article-fs-12', 'article-fs-14', 'article-fs-16',
        'article-fs-18', 'article-fs-20', 'article-fs-24',
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $doc = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>'
            .$html
            .'</body></html>';
        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $body = $doc->getElementsByTagName('body')->item(0);
        if (! $body) {
            return '';
        }

        self::sanitizeNode($body);

        $out = '';
        foreach ($body->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        if (! $node->hasChildNodes()) {
            return;
        }

        $toRemove = [];
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }

            if ($child->nodeType !== XML_ELEMENT_NODE) {
                $toRemove[] = $child;
                continue;
            }

            /** @var DOMElement $el */
            $el = $child;
            $tag = strtolower($el->tagName);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($el->firstChild) {
                    $node->insertBefore($el->firstChild, $el);
                }
                $toRemove[] = $el;
                continue;
            }

            self::sanitizeAttributes($el);
            self::sanitizeNode($el);
        }

        foreach ($toRemove as $remove) {
            if ($remove->parentNode) {
                $remove->parentNode->removeChild($remove);
            }
        }
    }

    private static function sanitizeAttributes(DOMElement $el): void
    {
        $tag = strtolower($el->tagName);
        $allowed = array_merge(self::GLOBAL_ATTRS, self::ATTRS_BY_TAG[$tag] ?? []);

        if ($el->hasAttributes()) {
            $remove = [];
            foreach ($el->attributes as $attr) {
                if (! in_array(strtolower($attr->name), $allowed, true)) {
                    $remove[] = $attr->name;
                }
            }
            foreach ($remove as $name) {
                $el->removeAttribute($name);
            }
        }

        if (in_array($tag, ['span', 'p', 'strong', 'b', 'em', 'i'], true)) {
            self::applyQuillSizeClassAsFontSize($el);
            if ($el->hasAttribute('style')) {
                self::applySanitizedFontSizeStyle($el);
            }
        }

        if ($el->hasAttribute('class')) {
            $classes = preg_split('/\s+/', $el->getAttribute('class')) ?: [];
            $classes = array_values(array_intersect($classes, self::SAFE_CLASSES));
            if ($classes === []) {
                $el->removeAttribute('class');
            } else {
                $el->setAttribute('class', implode(' ', $classes));
            }
        }

        if ($tag === 'a' && $el->hasAttribute('href')) {
            $href = trim($el->getAttribute('href'));
            if (! self::isSafeUrl($href)) {
                $el->removeAttribute('href');
            } else {
                $el->setAttribute('href', $href);
                $el->setAttribute('target', '_blank');
                $el->setAttribute('rel', 'noopener noreferrer');
            }
        }

        if ($tag === 'img') {
            if ($el->hasAttribute('src')) {
                $el->setAttribute('src', self::normalizeImageSrc($el->getAttribute('src')));
            }
            if ($el->hasAttribute('src') && self::isSafeImageSrc($el->getAttribute('src'))) {
                $el->setAttribute('loading', 'lazy');
                if ($el->hasAttribute('alt')) {
                    $el->setAttribute('alt', trim($el->getAttribute('alt')));
                } else {
                    $el->setAttribute('alt', '');
                }
            } else {
                if ($el->parentNode) {
                    $el->parentNode->removeChild($el);
                }
            }
        }
    }

    private static function applyQuillSizeClassAsFontSize(DOMElement $el): void
    {
        if ($el->hasAttribute('style') && self::extractAllowedFontSizePx($el->getAttribute('style')) !== null) {
            return;
        }

        if (! $el->hasAttribute('class')) {
            return;
        }

        $classes = preg_split('/\s+/', trim($el->getAttribute('class'))) ?: [];
        foreach ($classes as $class) {
            if (preg_match('/^ql-size-(\d{2})px$/i', $class, $m)) {
                $px = (int) $m[1];
                if (in_array($px, self::ALLOWED_FONT_SIZES_PX, true)) {
                    self::setFontSizeOnElement($el, $px);

                    return;
                }
            }
        }
    }

    private static function setFontSizeOnElement(DOMElement $el, int $px): void
    {
        $el->setAttribute('style', 'font-size: '.$px.'px;');
        $sizeClass = self::FONT_SIZE_CLASSES[$px] ?? null;
        if ($sizeClass === null) {
            return;
        }

        $classes = $el->hasAttribute('class')
            ? preg_split('/\s+/', trim($el->getAttribute('class'))) ?: []
            : [];
        if (! in_array($sizeClass, $classes, true)) {
            $classes[] = $sizeClass;
        }
        $classes = array_values(array_intersect($classes, self::SAFE_CLASSES));
        if ($classes !== []) {
            $el->setAttribute('class', implode(' ', $classes));
        }
    }

    private static function applySanitizedFontSizeStyle(DOMElement $el): void
    {
        $fontSize = self::extractAllowedFontSizePx($el->getAttribute('style'));
        if ($fontSize === null) {
            $el->removeAttribute('style');

            return;
        }

        self::setFontSizeOnElement($el, $fontSize);
    }

    private static function extractAllowedFontSizePx(string $style): ?int
    {
        $style = html_entity_decode($style, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (! preg_match('/font-size\s*:\s*(\d{2})px\b/i', $style, $m)) {
            return null;
        }

        $px = (int) $m[1];

        return in_array($px, self::ALLOWED_FONT_SIZES_PX, true) ? $px : null;
    }

    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/')) {
            return true;
        }

        return (bool) preg_match('/^https?:\/\//i', $url);
    }

    private static function normalizeImageSrc(string $src): string
    {
        $src = trim($src);
        if ($src === '') {
            return '';
        }

        if (preg_match('#^https?://[^/]+/(storage/.+)$#i', $src, $m)) {
            return '/'.$m[1];
        }

        return $src;
    }

    private static function isSafeImageSrc(string $src): bool
    {
        $src = trim($src);
        if ($src === '') {
            return false;
        }

        if (str_starts_with($src, '/') || str_starts_with($src, 'data:image/')) {
            return true;
        }

        return (bool) preg_match('/^https?:\/\//i', $src);
    }
}
