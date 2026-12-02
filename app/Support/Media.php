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

    /**
     * Normalize a DB path to a public-relative path.
     */
    public static function normalize(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        $normalized = str_replace('\\', '/', trim($path));

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return $normalized;
        }

        $normalized = ltrim($normalized, '/');
        $normalized = preg_replace('#^(public/|public_html/)#', '', $normalized) ?? $normalized;

        // storage disk paths saved without "storage/" prefix
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        return $normalized;
    }

    /**
     * Resolve media URL for frontend/admin.
     * Prefers the real dashboard file; only falls back when nothing usable exists.
     */
    public static function url(?string $path, string $fallbackKey = 'hero'): string
    {
        $normalized = self::normalize($path);

        if (! $normalized) {
            return self::fallback($fallbackKey);
        }

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return $normalized;
        }

        foreach (self::candidateFiles($normalized) as $candidate) {
            if (is_file($candidate['file'])) {
                return $candidate['url'];
            }
        }

        // Trust dashboard/upload paths even if local file check fails
        // (shared hosting: public_path may differ from the live web root).
        if (self::isTrustedUploadPath($normalized)) {
            return asset($normalized);
        }

        return self::fallback($fallbackKey);
    }

    public static function exists(?string $path): bool
    {
        $normalized = self::normalize($path);

        if (! $normalized) {
            return false;
        }

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return true;
        }

        foreach (self::candidateFiles($normalized) as $candidate) {
            if (is_file($candidate['file'])) {
                return true;
            }
        }

        // On production, uploaded DB paths are considered present
        return self::isTrustedUploadPath($normalized);
    }

    /**
     * @return array<int, array{file: string, url: string}>
     */
    protected static function candidateFiles(string $normalized): array
    {
        $candidates = [
            [
                'file' => public_path($normalized),
                'url' => asset($normalized),
            ],
            [
                'file' => public_path('storage/'.$normalized),
                'url' => asset('storage/'.$normalized),
            ],
            [
                'file' => storage_path('app/public/'.$normalized),
                'url' => asset('storage/'.$normalized),
            ],
        ];

        // Shared hosting: files may live in sibling public_html
        $publicHtml = base_path('../public_html/'.$normalized);
        if ($publicHtml !== public_path($normalized)) {
            $candidates[] = [
                'file' => $publicHtml,
                'url' => asset($normalized),
            ];
        }

        return $candidates;
    }

    protected static function isTrustedUploadPath(string $normalized): bool
    {
        return (bool) preg_match(
            '#^(dashboard_files/|uploads/|projects/|branches/|avatars/|images/)#i',
            $normalized
        );
    }
}
