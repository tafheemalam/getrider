<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'sort_order' => $this->input('sort_order', 0) ?: 0,
            'rating' => $this->input('rating') ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'designation' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:1000'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'photo' => ['nullable', 'image', 'mimes:'.config('getrider.uploads.image_mimes'), 'max:'.config('getrider.uploads.image_max_kb')],
            'remove_photo' => ['nullable', 'boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }
}
