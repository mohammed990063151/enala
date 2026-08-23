<?php

namespace App\Support;

class MapEmbed
{
    /** Default: Riyadh, Saudi Arabia */
    public const FALLBACK = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d464966.346893456!2d46.4247!3d24.7136!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03890d489399%3A0xba974d1bf783e2!2sRiyadh%20Saudi%20Arabia!5e0!3m2!1sen!2ssa!4v1710000000000!5m2!1sen!2ssa';

    public static function resolve(?string $embed): string
    {
        $embed = trim((string) $embed);

        if ($embed === '' || self::isBroken($embed)) {
            return self::iframe(self::FALLBACK);
        }

        if (! str_contains(strtolower($embed), '<iframe')) {
            return self::iframe($embed);
        }

        return self::normalizeIframe($embed);
    }

    public static function isBroken(string $embed): bool
    {
        if (! preg_match('/src=["\']([^"\']+)["\']/', $embed, $m)) {
            return true;
        }

        $src = $m[1];

        return $src === 'https://maps.google.com'
            || $src === 'http://maps.google.com'
            || $src === 'https://maps.google.com/'
            || ! str_contains($src, 'maps/embed');
    }

    public static function iframe(string $src): string
    {
        return sprintf(
            '<iframe src="%s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe>',
            e($src)
        );
    }

    public static function normalizeIframe(string $html): string
    {
        if (! preg_match('/src=["\']([^"\']+)["\']/', $html, $m)) {
            return self::iframe(self::FALLBACK);
        }

        return self::iframe(html_entity_decode($m[1]));
    }
}
