<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductImagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // the "admin" middleware already protects these routes
    }

    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:min_width=200,min_height=200,max_width=8000,max_height=8000'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.required' => 'Please choose at least one image.',
            'images.max' => 'You can upload at most 5 images at a time.',
            'images.*.image' => 'Every file must be a valid image.',
            'images.*.mimes' => 'Every image must be a JPG, PNG or WebP file.',
            'images.*.max' => 'Every image must not be larger than 8 MB.',
            'images.*.dimensions' => 'Every image must be between 200 and 8000 pixels wide and high.',
        ];
    }
}