<?php

namespace App\Models;

use App\Models\Concerns\FlushesSiteCache;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'designation', 'message', 'rating', 'photo', 'sort_order', 'is_active'])]
class Testimonial extends Model
{
    use FlushesSiteCache;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'rating' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->latest('id');
    }

    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'designation' => $this->designation,
            'message' => $this->message,
            'rating' => $this->rating,
            'photo' => Media::url($this->photo),
        ];
    }
}
