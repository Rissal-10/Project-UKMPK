<?php

namespace App\Support;

class ArticleContentFormatter
{
    public static function toHtml(string $content): string
    {
        $content = trim(str_replace(["\r\n", "\r"], "\n", $content));
        if ($content === '') {
            return '';
        }

        if (self::looksLikeRichOrLegacyHtml($content)) {
            return self::formatRichHtml($content);
        }

        return self::formatPlainText($content);
    }

    private static function looksLikeRichOrLegacyHtml(string $content): bool
    {
        return (bool) preg_match('/<(?:p|br|strong|em|ul|ol|li|h[1-6]|span|div|b|i|u|img)\b/i', $content);
    }

    private static function formatRichHtml(string $html): string
    {
        $html = RichHtmlSanitizer::clean($html);
        if ($html === '') {
            return '';
        }

        $html = preg_replace_callback(
            '/<p>\s*((?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?[^\s<]*v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)[^\s<]*)\s*<\/p>/i',
            function (array $m) {
                $id = self::extractYoutubeVideoId($m[1]);

                return $id ? self::youtubeEmbed($id) : $m[0];
            },
            $html
        ) ?? $html;

        return $html;
    }

    private static function formatPlainText(string $content): string
    {
        $content = self::normalizeLegacyHtmlToPlain($content);
        $content = trim($content);
        if ($content === '') {
            return '';
        }

        $blocks = preg_split('/\n\s*\n/', $content) ?: [];
        $html = [];

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }

            $lines = explode("\n", $block);
            $paragraphLines = [];

            $flushParagraph = static function () use (&$paragraphLines, &$html) {
                if ($paragraphLines === []) {
                    return;
                }
                $parts = array_map([self::class, 'formatInlineLine'], $paragraphLines);
                $html[] = '<p>'.implode("<br>\n", $parts).'</p>';
                $paragraphLines = [];
            };

            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '') {
                    continue;
                }

                $videoId = self::extractYoutubeVideoId($trimmed);
                if ($videoId !== null && self::lineIsOnlyYoutube($trimmed, $videoId)) {
                    $flushParagraph();
                    $html[] = self::youtubeEmbed($videoId);
                    continue;
                }

                $paragraphLines[] = $line;
            }

            $flushParagraph();
        }

        return implode("\n", $html);
    }

    private static function normalizeLegacyHtmlToPlain(string $content): string
    {
        $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if (! preg_match('/<[^>]+>/', $content)) {
            return $content;
        }

        $content = preg_replace('/<\s*br\s*\/?>/i', "\n", $content);
        $content = preg_replace('/<\s*\/\s*p\s*>/i', "\n\n", $content);
        $content = preg_replace('/<\s*\/\s*div\s*>/i', "\n\n", $content);
        $content = strip_tags($content ?? '');

        return trim(preg_replace("/\n{3,}/", "\n\n", $content) ?? $content);
    }

    private static function formatInlineLine(string $line): string
    {
        $pattern = '/(https?:\/\/[^\s<]+|(?:www\.)[^\s<]+|(?:youtube\.com|youtu\.be)\/[^\s<]+)/i';
        $parts = preg_split($pattern, $line, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        if ($parts === false || count($parts) === 0) {
            return e($line);
        }

        $out = '';
        foreach ($parts as $part) {
            if (preg_match($pattern, $part)) {
                $trimmed = rtrim($part, ".;:!?)\\]}'\"");
                $suffix = substr($part, strlen($trimmed));
                $href = $trimmed;
                if (! preg_match('/^https?:\/\//i', $href)) {
                    $href = 'https://'.$href;
                }
                $out .= '<a href="'.e($href).'" class="article-link text-brand-600 underline decoration-brand-600/40 underline-offset-2 hover:text-brand-700" target="_blank" rel="noopener noreferrer">'
                    .e($trimmed).'</a>'.e($suffix);
            } else {
                $out .= e($part);
            }
        }

        return $out;
    }

    public static function extractYoutubeVideoId(string $text): ?string
    {
        if (preg_match('/(?:youtube\.com\/watch\?(?:[^\s&]*&)*v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/i', $text, $m)) {
            return $m[1];
        }

        return null;
    }

    private static function lineIsOnlyYoutube(string $line, string $videoId): bool
    {
        if (! preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
            return false;
        }

        $normalized = trim($line);

        return self::extractYoutubeVideoId($normalized) === $videoId
            && preg_match('/^(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?[^\s]*v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)[^\s]*$/i', $normalized) === 1;
    }

    private static function youtubeEmbed(string $videoId): string
    {
        if (! preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
            return '';
        }

        $src = 'https://www.youtube-nocookie.com/embed/'.htmlspecialchars($videoId, ENT_QUOTES, 'UTF-8');

        return '<div class="article-youtube my-6 overflow-hidden rounded-lg border border-neutral-200 bg-neutral-900 shadow-sm">'
            .'<div class="aspect-video w-full">'
            .'<iframe class="h-full w-full border-0" src="'.$src.'" title="Video YouTube" '
            .'loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" '
            .'referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>'
            .'</div>'
            .'</div>';
    }
}
