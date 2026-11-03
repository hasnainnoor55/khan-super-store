<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        $id = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($id)],
            'unit' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:1', 'max:9999999'],
            'old_price' => ['nullable', 'numeric', 'gt:price', 'max:9999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:min_width=200,min_height=200,max_width=8000,max_height=8000'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'category',
            'old_price' => 'old price',
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Another product already uses this URL name (slug). Please choose a different one.',
            'old_price.gt' => 'The old price must be higher than the current price (it is shown struck through).',
            'image.max' => 'The image must not be larger than 8 MB.',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file.',
            'image.image' => 'Please upload a valid image file.',
            'image.dimensions' => 'The image must be between 200 and 8000 pixels wide and high.',
        ];
    }
}