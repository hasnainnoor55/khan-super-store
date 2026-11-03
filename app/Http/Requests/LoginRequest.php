<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /** Wrong attempts allowed inside one window */
    private const MAX_ATTEMPTS = 5;

    /** Length of the window (and of the lock) in seconds */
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

    /** Tries to log the user in. Throws a validation error when it fails. */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey(), self::LOCK_SECONDS);

            // The 5th wrong attempt shows the lock message straight away
            $this->ensureIsNotRateLimited();

            $left = RateLimiter::retriesLeft($this->throttleKey(), self::MAX_ATTEMPTS);

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records. '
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

        $seconds = RateLimiter::availableIn($this->throttleKey());
        $minutes = max(1, (int) ceil($seconds / 60));

        throw ValidationException::withMessages([
            'email' => "Too many failed login attempts. Please try again in {$minutes} " . Str::plural('minute', $minutes) . '.',
        ]);
    }

    /** Counted per email + IP address. */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->input('email')) . '|' . $this->ip());
    }
}
