<?php

namespace App\Support;

use Illuminate\Support\Str;

class CmsHtml
{
    private const ALLOWED_TAGS = '<p><br><br/><strong><b><em><i><u><ul><ol><li><h1><h2><h3><h4><h5><h6><a><span><div><blockquote><hr>';

    public static function render(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html = strip_tags($html, self::ALLOWED_TAGS);
        $html = preg_replace('/\shref=["\']javascript:[^"\']*["\']/i', ' href="#"', $html);
        $html = preg_replace('/\son\w+=["\'][^"\']*["\']/i', '', $html);

        return trim($html);
    }

    public static function plain(?string $html, int $limit = 0): string
    {
        $text = trim(strip_tags(html_entity_decode((string) $html, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $text = preg_replace('/\s+/', ' ', $text);

        return $limit > 0 ? Str::limit($text, $limit) : $text;
    }
}
