<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // login and "has this customer received the product" are checked in the controller
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Please choose a star rating.',
            'rating.integer' => 'Please choose a star rating.',
            'rating.between' => 'Please choose a star rating from 1 to 5.',
            'comment.max' => 'Your review can have at most 1000 characters.',
        ];
    }

    /** After an error, come back to the review form (not the top of the page). */
    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl() . '#review-form';
    }
}