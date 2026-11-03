@extends('layouts.app')

@section('title', 'Forgot Password | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, follow">
    <link href="{{ asset('css/auth.css') }}?v={{ @filemtime(public_path('css/auth.css')) }}" rel="stylesheet">
@endpush

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-shell" data-reveal="zoom-in">

            @include('partials.auth-aside', [
                'emoji' => '🔑',
                'heading' => 'Forgot your password?',
                'text' => 'No problem. Enter your email and we will send you a link to choose a new one.',
            ])

            <div class="auth-card">
                <h1 class="h3 mb-1">Reset password</h1>
                <p class="text-muted mb-4">Remembered it? <a href="{{ route('login') }}" class="fw-semibold">Back to login</a></p>

                @if (session('status'))
                    <div class="alert alert-success d-flex gap-2" role="alert">
                        <i class="fa-solid fa-circle-check mt-1"></i>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               placeholder="you@example.com" required autofocus autocomplete="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-kss btn-lg w-100"><i class="fa-regular fa-paper-plane"></i> Send reset link</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection