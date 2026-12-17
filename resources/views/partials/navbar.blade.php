@php
    $cartCount = array_sum(array_map('intval', (array) session('cart', [])));
    $navCategories = $navCategories ?? collect();
    $wishlistTotal = count($wishlistIds ?? []);
    $user = auth()->user();
    $isAdmin = $user && $user->role === \App\Models\User::ROLE_ADMIN;

    $freeFrom = (float) config('store.free_delivery_above');
    $phone = (string) config('store.phone');
    $phoneReal = $phone !== '' && ! str_contains($phone, 'X');
    $waReady = \App\Support\WhatsApp::isConfigured();
    $waLink = \App\Support\WhatsApp::url('Assalam o Alaikum! I would like to order from Khan Super Store.');
    $searchValue = is_string(request()->query('search')) ? request()->query('search') : '';
@endphp

{{-- ============ Announcement bar ============ --}}
<div class="kss-announce" id="kssAnnounce" role="region" aria-label="Store announcements">
    <div class="container kss-announce-inner">
        <span class="kss-announce-side d-none d-xl-flex">
            <i class="fa-solid fa-location-dot"></i> {{ config('store.address') }}
        </span>

        <p class="kss-announce-promo">
            <i class="fa-solid fa-truck-fast"></i>
            @if ($freeFrom > 0)
                <span>Free delivery on orders of <strong>Rs. {{ number_format($freeFrom, 0) }}</strong> or more</span>
            @else
                <span>Groceries delivered to your door</span>
            @endif
            <span class="kss-announce-extra d-none d-sm-inline"><span class="kss-announce-sep">&bull;</span> Cash on Delivery</span>
        </p>

        <span class="kss-announce-side kss-announce-links d-none d-md-flex">
            @if ($phoneReal)
                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}"><i class="fa-solid fa-phone"></i> {{ $phone }}</a>
            @endif
            @if ($waReady)
                <a href="{{ $waLink }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Order on WhatsApp</a>
            @endif
        </span>

        <button type="button" class="kss-announce-close" id="announceClose" aria-label="Close announcement">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>

{{-- ============ Sticky header ============ --}}
<header class="kss-header sticky-top" id="kssHeader">

    {{-- Row 1: menu button, logo, search, account, wishlist, cart --}}
    <div class="container kss-header-main">

        <button class="navbar-toggler kss-icon-btn kss-toggler d-lg-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <a class="navbar-brand kss-brand" href="{{ route('home') }}" aria-label="Khan Super Store, home">
            <span class="kss-brand-mark"><i class="fa-solid fa-basket-shopping"></i></span>
            <span class="kss-brand-text">
                <strong>Khan Super Store</strong>
                <small>{{ config('store.tagline', 'Grocery & General Store') }}</small>
            </span>
        </a>

        {{-- Search: always open on desktop, drops down on phones (search icon) --}}
        <div class="kss-search-panel" id="searchPanel">
            <form action="{{ route('shop') }}" method="GET" role="search" class="kss-search-form" data-suggest-url="{{ route('search.suggest') }}">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="search" id="searchInput" value="{{ $searchValue }}" maxlength="80"
                       placeholder="Search for aata, rice, chocolates, detergent..." autocomplete="off" aria-label="Search products">
                <button type="submit" class="btn btn-kss">Search</button>
            </form>
            <div id="searchResults" class="kss-search-results"></div>
        </div>

        <div class="kss-header-actions">
            <button class="kss-icon-btn d-lg-none" id="searchToggle" type="button" aria-label="Search products" aria-expanded="false" aria-controls="searchPanel">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

            @guest
                <a href="{{ route('login') }}" class="kss-action d-none d-md-inline-flex"><i class="fa-regular fa-user"></i><span>Login</span></a>
                <a href="{{ route('register') }}" class="btn btn-kss btn-sm d-none d-xl-inline-flex">Register</a>
                <a href="{{ route('login') }}" class="kss-icon-btn d-md-none" aria-label="Login"><i class="fa-regular fa-user"></i></a>
            @endguest

            @auth
                <div class="dropdown">
                    <button class="kss-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="My account menu">
                        <i class="fa-regular fa-user"></i>
                        <span class="d-none d-md-inline">{{ \Illuminate\Support\Str::before($user->name, ' ') }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end kss-dropdown">
                        <li class="dropdown-header">Signed in as <strong class="text-body">{{ $user->name }}</strong></li>
                        <li><a class="dropdown-item" href="{{ route('account') }}"><i class="fa-regular fa-id-badge me-2"></i>My Account</a></li>
                        <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="fa-solid fa-box-open me-2"></i>My Orders</a></li>
                        <li><a class="dropdown-item" href="{{ route('wishlist.index') }}"><i class="fa-regular fa-heart me-2"></i>Wishlist</a></li>
                        @if ($isAdmin)
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high me-2"></i>Admin Panel</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

            <a class="kss-icon-btn d-none d-sm-inline-grid" href="{{ route('wishlist.index') }}" aria-label="Wishlist">
                <i class="fa-regular fa-heart"></i>
                <span class="kss-badge" id="wishlistCount" @if ($wishlistTotal < 1) hidden @endif>{{ $wishlistTotal }}</span>
            </a>

            <a class="kss-icon-btn" href="{{ route('cart.index') }}" aria-label="Shopping cart">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="kss-badge" id="cartCount" @if ($cartCount < 1) hidden @endif>{{ $cartCount }}</span>
            </a>
        </div>
    </div>

    {{-- Row 2: main menu (a card on phones) --}}
    <nav class="navbar navbar-expand-lg kss-navbar kss-mainnav" aria-label="Main navigation">
        <div class="container">
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop', 'products.*') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categories</a>
                        <ul class="dropdown-menu kss-dropdown">
                            @foreach ($navCategories as $navCategory)
                                <li>
                                    <a class="dropdown-item" href="{{ route('categories.show', $navCategory->slug) }}">
                                        <span class="me-2">{{ $navCategory->icon }}</span>{{ $navCategory->name }}
                                    </a>
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item fw-semibold" href="{{ route('categories.index') }}">View all categories</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('offers') ? 'active' : '' }}" href="{{ route('offers') }}">Offers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                {{-- Phones only: account links inside the menu --}}
                <div class="kss-auth kss-mobile-auth d-lg-none">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-kss-outline">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-kss">Create account</a>
                    @else
                        <a href="{{ route('account') }}" class="kss-mobile-link"><i class="fa-regular fa-id-badge"></i> My Account</a>
                        <a href="{{ route('orders.index') }}" class="kss-mobile-link"><i class="fa-solid fa-box-open"></i> My Orders</a>
                        <a href="{{ route('wishlist.index') }}" class="kss-mobile-link"><i class="fa-regular fa-heart"></i> Wishlist</a>
                        @if ($isAdmin)
                            <a href="{{ route('admin.dashboard') }}" class="kss-mobile-link"><i class="fa-solid fa-gauge-high"></i> Admin Panel</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="kss-mobile-link text-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</header>