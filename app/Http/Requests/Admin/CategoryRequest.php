<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // the "admin" middleware already protects these routes
    }

    protected function prepareForValidation(): void
    {
        $slug = trim((string) $this->input('slug'));

        $this->merge(['slug' => $slug !== '' ? Str::slug($slug) : null]);
    }

    public function rules(): array
    {
        $id = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($id)],
            'icon' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:min_width=200,min_height=200,max_width=8000,max_height=8000'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sort_order' => 'sort order',
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Another category already uses this URL name (slug). Please choose a different one.',
            'image.max' => 'The image must not be larger than 8 MB.',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file.',
            'image.image' => 'Please upload a valid image file.',
            'image.dimensions' => 'The image must be between 200 and 8000 pixels wide and high.',
        ];
    }
}