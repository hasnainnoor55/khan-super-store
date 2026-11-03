
@php

    $cartCount = array_sum(array_map('intval', (array) session('cart', [])));

    $navCategories = $navCategories ?? collect();

    $waLink = 'https://wa.me/' . config('store.whatsapp') . '?text=' .
        rawurlencode('Assalam o Alaikum! I would like to order from Khan Super Store.');

@endphp


{{-- Top Bar --}}
<div class="kss-topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">

        <span>
            <i class="fa-solid fa-location-dot me-2"></i>
            {{ config('store.address') }}
        </span>

        <span class="d-flex gap-4">

            <a href="tel:{{ preg_replace('/\s+/', '', config('store.phone')) }}">
                <i class="fa-solid fa-phone me-2"></i>
                {{ config('store.phone') }}
            </a>

            <a href="{{ $waLink }}"
               target="_blank"
               rel="noopener">

                <i class="fa-brands fa-whatsapp me-2"></i>
                Order on WhatsApp

            </a>

        </span>

    </div>
</div>


{{-- Sticky Header --}}
<header class="kss-header sticky-top" id="kssHeader">

    <nav class="navbar navbar-expand-lg kss-navbar"
         aria-label="Main navigation">

        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand kss-brand"
               href="{{ route('home') }}">

                <span class="kss-brand-mark">
                    <i class="fa-solid fa-basket-shopping"></i>
                </span>

                <span class="kss-brand-text">

                    <strong>Khan Super Store</strong>

                    <small>
                        Grocery &amp; General Store
                    </small>

                </span>

            </a>


            {{-- Icons --}}
            <div class="d-flex align-items-center gap-2 ms-auto order-lg-3">

                {{-- Search --}}
                <button class="kss-icon-btn"
                        id="searchToggle"
                        type="button"
                        aria-label="Search products"
                        aria-expanded="false"
                        aria-controls="searchPanel">

                    <i class="fa-solid fa-magnifying-glass"></i>

                </button>


                {{-- Wishlist --}}
                <a class="kss-icon-btn d-none d-sm-inline-grid"
                   href="{{ route('wishlist.index') }}"
                   aria-label="Wishlist">

                    <i class="fa-regular fa-heart"></i>

                    <span class="kss-badge"
                          id="wishlistCount"
                          @if (count($wishlistIds ?? []) < 1) hidden @endif>

                        {{ count($wishlistIds ?? []) }}

                    </span>

                </a>


                {{-- Cart --}}
                <a class="kss-icon-btn"
                   href="{{ route('cart.index') }}"
                   aria-label="Shopping cart">

                    <i class="fa-solid fa-cart-shopping"></i>

                    <span class="kss-badge"
                          id="cartCount"
                          @if ($cartCount < 1) hidden @endif>

                        {{ $cartCount }}

                    </span>

                </a>


                {{-- Mobile Menu --}}
                <button class="navbar-toggler kss-icon-btn kss-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mainNav"
                        aria-controls="mainNav"
                        aria-expanded="false"
                        aria-label="Toggle menu">

                    <i class="fa-solid fa-bars"></i>

                </button>

            </div>


            {{-- Navigation Links --}}
            <div class="collapse navbar-collapse order-lg-2"
                 id="mainNav">

                <ul class="navbar-nav mx-lg-auto mb-2 mb-lg-0">

                    {{-- Home --}}
                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">

                            Home

                        </a>

                    </li>


                    {{-- Shop --}}
                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}"
                           href="{{ route('shop') }}">

                            Shop

                        </a>

                    </li>


                    {{-- Categories --}}
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">

                            Categories

                        </a>


                        <ul class="dropdown-menu kss-dropdown">

                            @foreach ($navCategories as $navCategory)

                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('categories.show', $navCategory->slug) }}">

                                        <span class="me-2">
                                            {{ $navCategory->icon }}
                                        </span>

                                        {{ $navCategory->name }}

                                    </a>

                                </li>

                            @endforeach


                            <li>
                                <hr class="dropdown-divider">
                            </li>


                            <li>

                                <a class="dropdown-item fw-semibold"
                                   href="{{ route('categories.index') }}">

                                    View all categories

                                </a>

                            </li>

                        </ul>

                    </li>


                    {{-- Offers --}}
                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('offers') ? 'active' : '' }}"
                           href="{{ route('offers') }}">

                            Offers

                        </a>

                    </li>


                    {{-- About --}}
                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                           href="{{ route('about') }}">

                            About

                        </a>

                    </li>


                    {{-- Contact --}}
                    <li class="nav-item">

                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                           href="{{ route('contact') }}">

                            Contact

                        </a>

                    </li>

                </ul>


                {{-- Login / Register --}}
                <div class="kss-auth d-flex align-items-center gap-2 mb-2 mb-lg-0 me-lg-3">

                    @guest

                        <a href="{{ route('login') }}"
                           class="btn btn-kss-outline btn-sm">

                            Login

                        </a>


                        <a href="{{ route('register') }}"
                           class="btn btn-kss btn-sm">

                            Register

                        </a>

                    @endguest


                    @auth

                        <div class="dropdown">

                            <button class="btn btn-kss-outline btn-sm dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                <i class="fa-regular fa-user"></i>

                                {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}

                            </button>


                            <ul class="dropdown-menu dropdown-menu-end kss-dropdown">

                                {{-- My Account --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('account') }}">

                                        <i class="fa-regular fa-id-badge me-2"></i>

                                        My Account

                                    </a>

                                </li>


                                {{-- My Orders --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('orders.index') }}">

                                        <i class="fa-solid fa-box-open me-2"></i>

                                        My Orders

                                    </a>

                                </li>


                                {{-- Wishlist --}}
                                <li>

                                    <a class="dropdown-item"
                                       href="{{ route('wishlist.index') }}">

                                        <i class="fa-regular fa-heart me-2"></i>

                                        Wishlist

                                    </a>

                                </li>


                                {{-- Admin Panel --}}
                                @if (auth()->user()->isAdmin())

                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route('admin.dashboard') }}">

                                            <i class="fa-solid fa-gauge-high me-2"></i>

                                            Admin Panel

                                        </a>

                                    </li>

                                @endif


                                <li>
                                    <hr class="dropdown-divider">
                                </li>


                                {{-- Logout --}}
                                <li>

                                    <form method="POST"
                                          action="{{ route('logout') }}">

                                        @csrf

                                        <button type="submit"
                                                class="dropdown-item text-danger">

                                            <i class="fa-solid fa-right-from-bracket me-2"></i>

                                            Logout

                                        </button>

                                    </form>

                                </li>

                            </ul>

                        </div>

                    @endauth

                </div>

            </div>

        </div>

    </nav>


    {{-- Search Panel --}}
    <div class="kss-search-panel"
         id="searchPanel"
         aria-hidden="true">

        <div class="container">

            <form action="{{ route('shop') }}"
                  method="GET"
                  role="search"
                  class="kss-search-form"
                  id="navbarSearchForm">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="search"
                       name="search"
                       id="searchInput"
                       value="{{ request('search', '') }}"
                       placeholder="Search for aata, rice, chocolates, detergent..."
                       autocomplete="off"
                       aria-label="Search products"
                       aria-controls="searchResults"
                       aria-autocomplete="list">

                <button type="submit"
                        class="btn btn-kss">

                    Search

                </button>

            </form>


            {{-- Live Search Results --}}
            <div id="searchResults"
                 class="kss-search-results"
                 role="listbox"
                 aria-label="Search suggestions"
                 hidden>
            </div>

        </div>

    </div>

</header>
