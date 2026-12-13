<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'page', 'meta_title', 'meta_description', 'meta_keywords', 'og_title',
    'og_description', 'og_image', 'canonical_url', 'robots',
])]
class SeoSetting extends Model
{
    use FlushesSiteCache;

    public const PAGES = [
        'home' => 'Home page',
    ];

    public static function forPage(string $page = 'home'): self
    {
        return static::firstOrNew(['page' => $page]);
    }
}
