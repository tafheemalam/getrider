<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    /** Public URL for a stored upload path; null when empty. */
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk(config('getrider.uploads.disk'))->url($path);
    }

    /** Absolute URL (for Open Graph / structured data). */
    public static function absoluteUrl(?string $path): ?string
    {
        $url = static::url($path);

        return $url ? url($url) : null;
    }
}
