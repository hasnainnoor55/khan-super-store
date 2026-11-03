@extends('layouts.app')

@section('title', 'My Account | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, nofollow">
    <link href="{{ asset('css/auth.css') }}?v={{ @filemtime(public_path('css/auth.css')) }}" rel="stylesheet">
@endpush

@section('content')
<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'My Account' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">My Account</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            Hello, {{ \Illuminate\Support\Str::before($user->name, ' ') }}! Manage your details and password here.
        </p>
    </div>
</section>

<section class="container py-4 pb-5">
    <div class="row g-4">

        {{-- ============ Sidebar ============ --}}
        <div class="col-lg-3">
            <aside class="account-side kss-card">
                <div class="account-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <h2 class="h6 mb-0">{{ $user->name }}</h2>
                <p class="small text-muted text-break mb-3">{{ $user->email }}</p>

                <nav class="account-nav">
                    <a href="{{ route('account') }}" class="active"><i class="fa-regular fa-id-badge"></i> Account details</a>
                    <a href="{{ route('orders.index') }}">
                        <i class="fa-solid fa-box-open"></i> My Orders
                        <span class="account-badge">{{ $ordersCount }}</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}"><i class="fa-regular fa-heart"></i> Wishlist</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="account-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                    </form>
                </nav>
            </aside>
        </div>

        {{-- ============ Forms ============ --}}
        <div class="col-lg-9">

            {{-- Profile --}}
            <div class="kss-card p-4 p-lg-5 mb-4" data-reveal="slide-up">
                <h2 class="h5 mb-1">Account details</h2>
                <p class="text-muted small mb-4">This information is used to fill in your delivery details at checkout.</p>

                <form method="POST" action="{{ route('account.profile') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required maxlength="255">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror" required inputmode="tel" maxlength="20">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="email_display" class="form-label">Email address</label>
                            <input type="email" id="email_display" value="{{ $user->email }}" class="form-control" disabled>
                            <div class="form-text">Your email is your login and cannot be changed here.</div>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Complete address</label>
                            <textarea id="address" name="address" rows="2" maxlength="500"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="House / street / landmark">{{ old('address', $user->address) }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="area" class="form-label">Area</label>
                            <input type="text" id="area" name="area" value="{{ old('area', $user->area) }}"
                                   class="form-control @error('area') is-invalid @enderror" maxlength="100" placeholder="e.g. Musharaf Colony">
                            @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}"
                                   class="form-control @error('city') is-invalid @enderror" maxlength="100" placeholder="Karachi">
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-kss mt-4"><i class="fa-solid fa-floppy-disk"></i> Save changes</button>
                </form>
            </div>

            {{-- Password --}}
            <div class="kss-card p-4 p-lg-5" data-reveal="slide-up">
                <h2 class="h5 mb-1">Change password</h2>
                <p class="text-muted small mb-4">Use at least 8 characters with letters and numbers.</p>

                <form method="POST" action="{{ route('account.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="current_password" class="form-label">Current password</label>
                            <div class="kss-password">
                                <input type="password" id="current_password" name="current_password"
                                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                       required autocomplete="current-password">
                                <button type="button" class="kss-password-toggle" data-toggle-password aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                                @error('current_password', 'updatePassword') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="new_password" class="form-label">New password</label>
                            <div class="kss-password">
                                <input type="password" id="new_password" name="password"
                                       class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                       required autocomplete="new-password" data-password-strength="#strengthMeter">
                                <button type="button" class="kss-password-toggle" data-toggle-password aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                                @error('password', 'updatePassword') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="kss-strength" id="strengthMeter">
                                <div class="kss-strength-track"><span class="kss-strength-bar"></span></div>
                                <small class="kss-strength-label"></small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="new_password_confirmation" class="form-label">Confirm new password</label>
                            <div class="kss-password">
                                <input type="password" id="new_password_confirmation" name="password_confirmation"
                                       class="form-control" required autocomplete="new-password">
                                <button type="button" class="kss-password-toggle" data-toggle-password aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-kss-outline mt-4"><i class="fa-solid fa-lock"></i> Update password</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}?v={{ @filemtime(public_path('js/auth.js')) }}"></script>
@endpush