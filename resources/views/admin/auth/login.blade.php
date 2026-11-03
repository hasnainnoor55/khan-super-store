@extends('layouts.admin')

@section('title', 'Admin Login | Khan Super Store')
@section('bare', true)

@section('content')

<div class="admin-login">
    <div class="admin-login-card">

        <div class="admin-login-icon">
            <i class="fa-solid fa-lock"></i>
        </div>

        <h1 class="h3 text-center mb-1">Admin Login</h1>

        <p class="text-muted text-center mb-4">
            Khan Super Store management panel
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">

                <label for="email" class="form-label fw-semibold">
                    Email address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                    placeholder="admin@khansuperstore.com"
                    required
                    autofocus
                    autocomplete="username"
                >

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Password --}}
            <div class="mb-3">

                <label for="adminPassword" class="form-label fw-semibold">
                    Password
                </label>

                <div class="position-relative">

                    <input
                        type="password"
                        id="adminPassword"
                        name="password"
                        class="form-control form-control-lg pe-5 @error('password') is-invalid @enderror"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        id="toggleAdminPassword"
                        class="btn position-absolute top-50 end-0 translate-middle-y me-1 border-0"
                        aria-label="Show password"
                        title="Show password"
                    >
                        <i class="fa-regular fa-eye"></i>
                    </button>

                </div>

                @error('password')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Remember me --}}
            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                    @checked(old('remember'))
                >

                <label class="form-check-label" for="remember">
                    Keep me logged in on this device
                </label>

            </div>

            <button
                type="submit"
                class="btn btn-kss btn-lg w-100"
            >
                Login to Admin
                <i class="fa-solid fa-arrow-right ms-1"></i>
            </button>

        </form>

        <a
            href="{{ route('home') }}"
            class="admin-back"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Back to store
        </a>

    </div>
</div>

@endsection

@push('head')

<link
    href="{{ asset('css/auth.css') }}?v={{ @filemtime(public_path('css/auth.css')) }}"
    rel="stylesheet"
>

<style>
    #toggleAdminPassword {
        z-index: 10;
        color: #6c757d;
    }

    #toggleAdminPassword:hover {
        color: #198754;
    }

    #toggleAdminPassword:focus {
        box-shadow: none;
    }
</style>

@endpush

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const password = document.getElementById('adminPassword');
    const toggle = document.getElementById('toggleAdminPassword');

    if (!password || !toggle) {
        return;
    }

    toggle.addEventListener('click', function () {

        if (password.type === 'password') {

            password.type = 'text';

            toggle.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';

            toggle.setAttribute('aria-label', 'Hide password');

            toggle.setAttribute('title', 'Hide password');

        } else {

            password.type = 'password';

            toggle.innerHTML = '<i class="fa-regular fa-eye"></i>';

            toggle.setAttribute('aria-label', 'Show password');

            toggle.setAttribute('title', 'Show password');
        }

    });

});
</script>

@endpush