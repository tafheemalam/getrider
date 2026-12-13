<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        // Features are entered one per line in the admin.
        $features = collect(preg_split('/\r\n|\r|\n/', (string) $this->input('features_text')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $this->merge([
            'features' => $features,
            'is_active' => $this->boolean('is_active'),
            'sort_order' => $this->input('sort_order', 0) ?: 0,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'icon' => ['nullable', Rule::in(array_keys(config('getrider.icons')))],
            'image' => ['nullable', 'image', 'mimes:'.config('getrider.uploads.image_mimes'), 'max:'.config('getrider.uploads.image_max_kb')],
            'remove_image' => ['nullable', 'boolean'],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'short_description' => ['required', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:3000'],
            'features' => ['array', 'max:12'],
            'features.*' => ['string', 'max:150'],
            'button_label' => ['nullable', 'string', 'max:40'],
            'whatsapp_message' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }
}
