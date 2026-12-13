<?php

namespace App\Http\Requests\Admin;

use App\Models\HomepageSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HomepageSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        // Drop completely empty repeater rows.
        $items = collect($this->input('items', []))
            ->filter(fn ($item) => is_array($item) && (filled($item['title'] ?? null) || filled($item['description'] ?? null)))
            ->values()
            ->all();

        $this->merge(['items' => $items, 'is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        /** @var HomepageSection $section */
        $section = $this->route('section');
        $isHero = $section->key === 'hero';

        return [
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'heading' => [$isHero ? 'required' : 'nullable', 'string', 'max:200'],
            'content' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:'.config('getrider.uploads.image_mimes'), 'max:'.config('getrider.uploads.image_max_kb')],
            'remove_image' => ['nullable', 'boolean'],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'primary_button_label' => ['nullable', 'string', 'max:60'],
            'secondary_button_label' => ['nullable', 'string', 'max:60'],
            'items' => ['nullable', 'array', 'max:12'],
            'items.*.icon' => ['nullable', Rule::in(array_keys(config('getrider.icons')))],
            'items.*.title' => ['required', 'string', 'max:120'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'items.*.title' => 'item title',
            'items.*.description' => 'item description',
            'items.*.icon' => 'item icon',
        ];
    }
}
