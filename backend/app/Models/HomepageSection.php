<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key', 'name', 'eyebrow', 'heading', 'content', 'image', 'image_alt',
    'primary_button_label', 'secondary_button_label', 'items', 'is_active', 'sort_order',
])]
class HomepageSection extends Model
{
    use FlushesSiteCache;

    /**
     * Which optional fields each section uses in the admin form.
     * Keeps the editor focused on what that section actually displays.
     */
    public const FIELDS = [
        'hero' => ['eyebrow', 'heading', 'content', 'image', 'primary_button_label', 'secondary_button_label'],
        'about' => ['eyebrow', 'heading', 'content', 'image', 'items'],
        'services' => ['eyebrow', 'heading', 'content'],
        'how_it_works' => ['eyebrow', 'heading', 'content', 'items'],
        'why_choose_us' => ['eyebrow', 'heading', 'content', 'items'],
        'testimonials' => ['eyebrow', 'heading', 'content'],
        'cta' => ['eyebrow', 'heading', 'content', 'primary_button_label', 'secondary_button_label'],
        'contact' => ['eyebrow', 'heading', 'content'],
    ];

    /** Sections that cannot be hidden. */
    public const REQUIRED = ['hero', 'contact'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function uses(string $field): bool
    {
        return in_array($field, self::FIELDS[$this->key] ?? [], true);
    }

    public function toPublicArray(): array
    {
        return [
            'eyebrow' => $this->eyebrow,
            'heading' => $this->heading,
            'content' => $this->content,
            'image' => Media::url($this->image),
            'image_alt' => $this->image_alt ?: $this->heading,
            'primary_button_label' => $this->primary_button_label,
            'secondary_button_label' => $this->secondary_button_label,
            'items' => array_values($this->items ?? []),
            'is_active' => $this->is_active,
        ];
    }
}
