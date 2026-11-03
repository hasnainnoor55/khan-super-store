@extends('layouts.app')

@section('title', 'Create Account | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, follow">
    <link href="{{ asset('css/auth.css') }}?v={{ @filemtime(public_path('css/auth.css')) }}" rel="stylesheet">
@endpush

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-shell" data-reveal="zoom-in">

            @include('partials.auth-aside', [
                'emoji' => '🌾',
                'heading' => 'Join Khan Super Store',
                'text' => 'Create a free account and get your groceries delivered to your door.',
            ])

            <div class="auth-card">
                <h1 class="h3 mb-1">Create account</h1>
                <p class="text-muted mb-4">Already registered? <a href="{{ route('login') }}" class="fw-semibold">Login</a></p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Full name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control form-control-lg @error('name') is-invalid @enderror"
                               placeholder="Your full name" required autofocus autocomplete="name" maxlength="255">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                                   placeholder="you@example.com" required autocomplete="email">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                   class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                   placeholder="0300 1234567" required autocomplete="tel" inputmode="tel" maxlength="20">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="kss-password">
                            <input type="password" id="password" name="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   placeholder="At least 8 characters, letters and numbers"
                                   required autocomplete="new-password" data-password-strength="#strengthMeter">
                            <button type="button" class="kss-password-toggle" data-toggle-password aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                            @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="kss-strength" id="strengthMeter">
                            <div class="kss-strength-track"><span class="kss-strength-bar"></span></div>
                            <small class="kss-strength-label"></small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <div class="kss-password">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control form-control-lg" placeholder="Type the password again"
                                   required autocomplete="new-password">
                            <button type="button" class="kss-password-toggle" data-toggle-password aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" required @checked(old('terms'))>
                        <label class="form-check-label small" for="terms">
                            I agree to the <a href="{{ route('terms') }}" target="_blank" rel="noopener">Terms &amp; Conditions</a>
                            and <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>
                        </label>
                        @error('terms') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-kss btn-lg w-100">Create Account <i class="fa-solid fa-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}?v={{ @filemtime(public_path('js/auth.js')) }}"></script>
@endpush