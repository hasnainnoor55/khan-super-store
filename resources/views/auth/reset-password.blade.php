@extends('layouts.app')

@section('title', 'Choose a New Password | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, nofollow">
    <link href="{{ asset('css/auth.css') }}?v={{ @filemtime(public_path('css/auth.css')) }}" rel="stylesheet">
@endpush

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-shell" data-reveal="zoom-in">

            @include('partials.auth-aside', [
                'emoji' => '🔒',
                'heading' => 'Choose a new password',
                'text' => 'Pick a strong password you have not used before.',
            ])

            <div class="auth-card">
                <h1 class="h3 mb-4">New password</h1>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               required autocomplete="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New password</label>
                        <div class="kss-password">
                            <input type="password" id="password" name="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   placeholder="At least 8 characters, letters and numbers"
                                   required autofocus autocomplete="new-password" data-password-strength="#strengthMeter">
                            <button type="button" class="kss-password-toggle" data-toggle-password aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                            @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="kss-strength" id="strengthMeter">
                            <div class="kss-strength-track"><span class="kss-strength-bar"></span></div>
                            <small class="kss-strength-label"></small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm new password</label>
                        <div class="kss-password">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control form-control-lg" required autocomplete="new-password">
                            <button type="button" class="kss-password-toggle" data-toggle-password aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-kss btn-lg w-100">Reset password</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}?v={{ @filemtime(public_path('js/auth.js')) }}"></script>
@endpush