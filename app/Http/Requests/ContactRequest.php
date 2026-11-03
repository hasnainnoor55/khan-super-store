<?php

namespace App\Http\Requests;

use App\Http\Controllers\ContactController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Str::lower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{10,20}$/'],
            'subject' => ['required', 'string', Rule::in(ContactController::SUBJECTS)],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'string', 'max:255'],   // hidden trap field for bots
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number, for example 0300 1234567.',
            'subject.required' => 'Please choose what your message is about.',
            'subject.in' => 'Please choose what your message is about.',
            'message.min' => 'Please write at least 10 characters so we can help you.',
        ];
    }
}