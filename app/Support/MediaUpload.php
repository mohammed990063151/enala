<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class MediaUpload
{
    /**
     * Resolve writable public web root.
     * Prefer Laravel public/ so frontend asset() and media_url() resolve the same files.
     */
    public static function root(): string
    {
        $public = public_path();
        if (is_dir($public) && is_writable($public)) {
            return $public;
        }

        $publicHtml = base_path('../public_html');
        if (is_dir($publicHtml) && is_writable($publicHtml)) {
            return $publicHtml;
        }

        return $public;
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $directory = trim($directory, '/');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = time() . '_' . uniqid() . '.' . $ext;
        $dir = self::root() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $directory);

        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $file->move($dir, $filename);

        return $directory . '/' . $filename;
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $full = self::root() . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath);
        if (is_file($full)) {
            @unlink($full);
        }

        // Also try public_path in case file was stored there previously
        $local = public_path(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath));
        if ($local !== $full && is_file($local)) {
            @unlink($local);
        }
    }

    public static function isVideo(?string $path): bool
    {
        if (! $path) {
            return false;
        }
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($ext, ['mp4', 'webm', 'ogg', 'mov'], true);
    }
}
