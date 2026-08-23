<?php

use App\Support\CmsHtml;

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
