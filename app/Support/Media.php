<?php

namespace App\Support;

class Media
{
    public const FALLBACKS = [
        'hero' => 'dashboard_files/img/saudi/01-hero-riyadh-palms.jpg',
        'about' => 'dashboard_files/img/saudi/02-about-neom-palms.jpg',
        'story' => 'dashboard_files/img/saudi/03-about-jeddah-palms.jpg',
        'service' => 'dashboard_files/img/saudi/15-service-landscape.jpg',
        'project' => 'dashboard_files/img/saudi/17-project-riyadh.jpg',
        'project_b' => 'dashboard_files/img/saudi/18-project-jeddah.jpg',
        'project_c' => 'dashboard_files/img/saudi/19-project-khobar.jpg',
        'gallery' => 'dashboard_files/img/saudi/07-gallery-riyadh-palms.jpg',
        'contact' => 'dashboard_files/img/saudi/07-gallery-riyadh-palms.jpg',
        'partner' => 'dashboard_files/img/saudi/28-service-design.jpg',
    ];

    public static function fallback(string $key = 'hero'): string
    {
        $path = self::FALLBACKS[$key] ?? self::FALLBACKS['hero'];

        return asset($path);
    }

    public static function fallbackPath(string $key = 'hero'): string
    {
        return self::FALLBACKS[$key] ?? self::FALLBACKS['hero'];
    }

    public static function url(?string $path, string $fallbackKey = 'hero'): string
    {
        if (filled($path)) {
            $normalized = ltrim(str_replace('\\', '/', $path), '/');

            if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
                return $normalized;
            }

            if (is_file(public_path($normalized))) {
                return asset($normalized);
            }
        }

        return self::fallback($fallbackKey);
    }

    public static function exists(?string $path): bool
    {
        if (! filled($path)) {
            return false;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return true;
        }

        return is_file(public_path($normalized));
    }
}
