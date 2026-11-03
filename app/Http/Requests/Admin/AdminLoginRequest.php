<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminLoginRequest extends FormRequest
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 300;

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
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Logs in ONLY accounts whose role is "admin".
     * A customer with the right password gets the very same generic error.
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = [
            'email' => $this->input('email'),
            'password' => $this->input('password'),
            'role' => User::ROLE_ADMIN,
        ];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey(), self::LOCK_SECONDS);

            $this->ensureIsNotRateLimited();

            $left = RateLimiter::retriesLeft($this->throttleKey(), self::MAX_ATTEMPTS);

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our admin records. '
                    . $left . ' ' . Str::plural('attempt', $left) . ' left.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        event(new Lockout($this));

        $minutes = max(1, (int) ceil(RateLimiter::availableIn($this->throttleKey()) / 60));

        throw ValidationException::withMessages([
            'email' => "Too many failed login attempts. Please try again in {$minutes} " . Str::plural('minute', $minutes) . '.',
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate('admin|' . Str::lower((string) $this->input('email')) . '|' . $this->ip());
    }
}