<?php

use App\Support\CmsHtml;
use App\Support\Media;

if (! function_exists('cms_html')) {
    function cms_html(?string $html): string
    {
        return CmsHtml::render($html);
    }
}

if (! function_exists('cms_plain')) {
    function cms_plain(?string $html, int $limit = 0): string
    {
        return CmsHtml::plain($html, $limit);
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, string $fallbackKey = 'hero'): string
    {
        return Media::url($path, $fallbackKey);
    }
}

if (! function_exists('media_fallback')) {
    function media_fallback(string $key = 'hero'): string
    {
        return Media::fallback($key);
    }
}
