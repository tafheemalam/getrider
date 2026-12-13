<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'title', 'slug', 'icon', 'image', 'image_alt', 'short_description', 'description',
    'features', 'button_label', 'whatsapp_message', 'sort_order', 'is_active',
])]
class Service extends Model
{
    use FlushesSiteCache;

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Service $service) {
            if (blank($service->slug) || $service->isDirty('title')) {
                $service->slug = static::uniqueSlug($service->title, $service->id);
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'service';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'icon' => $this->icon,
            'image' => Media::url($this->image),
            'image_alt' => $this->image_alt ?: $this->title.' in Karachi',
            'short_description' => $this->short_description,
            'description' => $this->description,
            'features' => array_values($this->features ?? []),
            'button_label' => $this->button_label,
            'whatsapp_message' => $this->whatsapp_message,
        ];
    }
}
