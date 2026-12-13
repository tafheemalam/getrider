<?php

namespace App\Models\Concerns;

use App\Services\SiteContent;

/**
 * Clears the cached public payload whenever a content model changes,
 * so admin edits appear on the website immediately.
 */
trait FlushesSiteCache
{
    public static function bootFlushesSiteCache(): void
    {
        static::saved(fn () => SiteContent::flush());
        static::deleted(fn () => SiteContent::flush());
    }
}
