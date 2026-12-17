@extends('layouts.app')

@section('title', 'Khan Super Store | Online Grocery & General Store in Karachi')

@push('head')
    <link href="{{ asset('css/home.css') }}?v={{ @filemtime(public_path('css/home.css')) }}" rel="stylesheet">
@endpush

@push('late')
    <link href="{{ asset('css/home-premium.css') }}?v={{ @filemtime(public_path('css/home-premium.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $waReady = \App\Support\WhatsApp::isConfigured();
    $waLink = \App\Support\WhatsApp::url('Assalam o Alaikum! I would like to order from Khan Super Store.');
    $freeFrom = (float) config('store.free_delivery_above');

    // The product shelf only shows tabs that have products
    $shelves = collect([
        ['id' => 'featured', 'label' => 'Featured', 'items' => $featured],
        ['id' => 'bestsellers', 'label' => 'Best sellers', 'items' => $bestSellers],
        ['id' => 'new', 'label' => 'New arrivals', 'items' => $newArrivals],
    ])->filter(fn ($shelf) => $shelf['items']->isNotEmpty())->values();

    $offers = [
        ['green', '🛒', 'Weekend Grocery Sale', 'Stock up your kitchen for the weekend with our most popular essentials.', route('shop', ['featured' => 1]), 'Shop featured'],
        ['orange', '🔥', 'Fresh Deals Every Day', 'New products and discounts are added regularly. Check back daily.', route('shop', ['sort' => 'newest']), 'See what is new'],
        ['blue', '🏷️', 'Special Discounts', $maxDiscount > 0 ? "Save up to {$maxDiscount}% on selected products." : 'Hand-picked products at reduced prices.', route('shop', ['discount' => 1]), 'Shop discounts'],
        ['brown', '📦', 'Buy More, Save More', $freeFrom > 0 ? 'Order Rs. ' . number_format($freeFrom, 0) . ' or more and your delivery is free.' : 'Fill your cart with monthly essentials and make the most of every order.', route('offers'), 'See all offers'],
    ];
@endphp

{{-- ===================== HERO ===================== --}}
<section class="hero">
    <span class="hero-blob hero-blob--1" data-parallax="0.12"></span>
    <span class="hero-blob hero-blob--2" data-parallax="-0.08"></span>

    <div class="container position-relative">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="hero-eyebrow" data-reveal="slide-up"><i class="fa-solid fa-leaf"></i> Khan Super Store &middot; Karachi</span>

                <h1 class="mt-3 mb-3" data-reveal="slide-up" data-delay="100">Fresh Groceries Delivered to <span class="text-gradient">Your Door</span></h1>

                <p class="hero-lead mb-4" data-reveal="slide-up" data-delay="200">Shop groceries, snacks, chocolates and everyday essentials from Khan Super Store.</p>

                <div class="d-flex flex-wrap gap-3 mb-4" data-reveal="slide-up" data-delay="300">
                    <a href="{{ route('shop') }}" class="btn btn-kss btn-lg">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#featured-products" class="btn btn-kss-outline btn-lg">Explore Products</a>
                </div>

                <ul class="hero-points list-unstyled" data-reveal="fade-in" data-delay="450">
                    <li><i class="fa-solid fa-circle-check"></i> Easy online ordering</li>
                    <li><i class="fa-solid fa-circle-check"></i> Cash on Delivery</li>
                    <li><i class="fa-solid fa-circle-check"></i> Quality products</li>
                </ul>

                @if ($categories->isNotEmpty())
                    <div class="hero-cats" data-reveal="fade-in" data-delay="550">
                        <span class="hero-cats-label">Popular</span>
                        @foreach ($categories->take(5) as $category)
                            <a href="{{ route('categories.show', $category->slug) }}" class="hero-cat"><span aria-hidden="true">{{ $category->icon }}</span> {{ $category->name }}</a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-6" data-reveal="zoom-in" data-delay="200">
                <div class="hero-stage" id="heroStage" aria-hidden="true">
                    <div class="hero-stage-inner">
                        <div class="hero-disc"></div>
                        <div class="hero-ring" style="inset:0"></div>
                        <div class="hero-ring" style="inset:14%;animation-direction:reverse"></div>

                        @include('partials.hero-art')

                        <div class="hero-item d-none d-sm-block" style="left:-3%;top:10%;--depth:64;--z:9;--delay:.3s">
                            <div class="hero-float hero-chip glass"><i class="fa-solid fa-truck-fast"></i><span>Delivered to Your Door</span></div>
                        </div>
                        <div class="hero-item d-none d-sm-block" style="left:60%;top:84%;--depth:52;--z:9;--delay:1.2s">
                            <div class="hero-float hero-chip glass"><i class="fa-solid fa-tags"></i><span>{{ $stats['products'] }}+ Products</span></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="hero-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path d="M0 40 C240 90 480 0 720 30 C960 60 1200 90 1440 30 V80 H0 Z" fill="#faf8f3"/></svg>
    </div>
</section>

{{-- ===================== FEATURES ===================== --}}
<section class="feature-strip">
    <div class="container">
        <div class="row g-3">
            @foreach ([
                ['fa-truck-fast', 'Home Delivery', 'Groceries delivered to your door'],
                ['fa-seedling', 'Quality Products', 'Everyday essentials you can trust'],
                ['fa-tags', 'Great Prices', 'Fair prices and regular discounts'],
                ['fa-headset', 'Easy Support', $waReady ? 'Order online or on WhatsApp' : 'Order online, we are here to help'],
            ] as $i => [$icon, $title, $text])
                <div class="col-6 col-lg-3" data-reveal="slide-up" data-delay="{{ $i * 90 }}">
                    <div class="feature-card">
                        <span class="feature-icon"><i class="fa-solid {{ $icon }}"></i></span>
                        <div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== CATEGORIES ===================== --}}
@if ($categories->isNotEmpty())
<section class="kss-section" id="categories">
    <div class="container">
        <div class="section-head" data-reveal="slide-up">
            <div>
                <span class="section-eyebrow">Browse by category</span>
                <h2 class="section-title">Shop by Category</h2>
                <p class="section-subtitle mb-0">From daily staples to sweet treats and household essentials, everything for your home in one place.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="section-link">All categories <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 g-lg-4">
            @foreach ($categories as $category)
                <div class="col" data-reveal="slide-up" data-delay="{{ $loop->index * 90 }}">
                    @include('partials.category-card', ['category' => $category])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== PRODUCT SHELF ===================== --}}
@if ($shelves->isNotEmpty())
<section class="kss-section pt-0" id="featured-products">
    <div class="container">
        <div class="section-head" data-reveal="slide-up">
            <div>
                <span class="section-eyebrow">Our picks</span>
                <h2 class="section-title">Products You Will Love</h2>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <ul class="nav nav-pills shelf-tabs" role="tablist">
                    @foreach ($shelves as $shelf)
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}"
                                    id="shelf-tab-{{ $shelf['id'] }}" role="tab"
                                    data-bs-toggle="pill" data-bs-target="#shelf-{{ $shelf['id'] }}"
                                    aria-controls="shelf-{{ $shelf['id'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $shelf['label'] }}</button>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('shop') }}" class="section-link">View all <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="tab-content">
            @foreach ($shelves as $shelf)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="shelf-{{ $shelf['id'] }}" role="tabpanel" aria-labelledby="shelf-tab-{{ $shelf['id'] }}" tabindex="0">
                    <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
                        @foreach ($shelf['items'] as $product)
                            <div class="col">
                                @include('partials.product-card', ['product' => $product])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== OFFERS ===================== --}}
<section class="kss-section pt-0" id="offers">
    <div class="container">
        <div class="section-head" data-reveal="slide-up">
            <div>
                <span class="section-eyebrow">Offers &amp; deals</span>
                <h2 class="section-title mb-0">Save More on Everyday Shopping</h2>
            </div>
            <a href="{{ route('offers') }}" class="section-link">All offers <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="row g-3 g-lg-4">
            @foreach ($offers as $i => [$tone, $emoji, $title, $text, $url, $cta])
                <div class="col-md-6 col-lg-3" data-reveal="slide-up" data-delay="{{ $i * 100 }}">
                    <a href="{{ $url }}" class="offer-card offer--{{ $tone }} kss-tilt" data-tilt="6">
                        <span class="offer-emoji" aria-hidden="true">{{ $emoji }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                        <span class="offer-link">{{ $cta }} <i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            @endforeach
        </div>

        @if ($deals->isNotEmpty())
            <div class="section-head deals-head" data-reveal="slide-up">
                <h3 class="h4 mb-0">Hot Deals</h3>
                <a href="{{ route('shop', ['discount' => 1]) }}" class="section-link">See all deals <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
                @foreach ($deals as $product)
                    <div class="col" data-reveal="zoom-in" data-delay="{{ $loop->index * 90 }}">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ===================== CHOCOLATES ===================== --}}
@if ($chocolates->isNotEmpty())
<section class="choco-section">
    <span class="choco-float" style="left:4%;top:12%" data-parallax="0.1" aria-hidden="true">🍫</span>
    <span class="choco-float" style="right:6%;top:46%;animation-delay:1.5s" data-parallax="-0.08" aria-hidden="true">🍫</span>
    <span class="choco-float" style="left:44%;bottom:4%;animation-delay:3s;font-size:2.2rem" aria-hidden="true">🍬</span>

    <div class="container position-relative">
        <div class="section-head" data-reveal="slide-up">
            <div>
                <span class="section-eyebrow text-lime">Sweet treats</span>
                <h2 class="section-title text-white mb-1">Chocolate Paradise</h2>
                <p class="mb-0 text-white-50">Your favourite chocolate bars, ready for gifting, sharing or a little self-care.</p>
            </div>
            <a href="{{ route('categories.show', 'chocolates') }}" class="btn btn-kss-accent">Shop Chocolates <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            @foreach ($chocolates as $product)
                <div class="col" data-reveal="slide-up" data-delay="{{ $loop->index * 100 }}">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== STATS ===================== --}}
<section class="stats-band">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-4" data-reveal="zoom-in">
                <div class="stat"><span class="stat-number"><span data-counter="{{ $stats['products'] }}">0</span>+</span><span class="stat-label">Products</span></div>
            </div>
            <div class="col-4" data-reveal="zoom-in" data-delay="120">
                <div class="stat"><span class="stat-number"><span data-counter="{{ $stats['categories'] }}">0</span></span><span class="stat-label">Categories</span></div>
            </div>
            <div class="col-4" data-reveal="zoom-in" data-delay="240">
                <div class="stat"><span class="stat-number"><span data-counter="24">0</span>/7</span><span class="stat-label">Online Ordering</span></div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== ABOUT ===================== --}}
<section class="kss-section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-reveal="slide-right">
                <div class="about-visual">
                    <div class="about-tile about-tile--1 kss-tilt" data-tilt="8">🌾<span>Aata &amp; Daal</span></div>
                    <div class="about-tile about-tile--2 kss-tilt" data-tilt="8">🛒<span>Groceries</span></div>
                    <div class="about-tile about-tile--3 kss-tilt" data-tilt="8">🍫<span>Chocolates</span></div>
                    <div class="about-tile about-tile--4 kss-tilt" data-tilt="8">🧴<span>Household</span></div>
                </div>
            </div>

            <div class="col-lg-6" data-reveal="slide-left">
                <span class="section-eyebrow">About us</span>
                <h2 class="section-title">Your Neighbourhood Store, Now Online</h2>
                <p class="text-muted">Khan Super Store gives you convenient online access to everything your home needs, so you can order from your phone and have it delivered to your door.</p>

                <ul class="about-list list-unstyled">
                    @foreach (['Grocery', 'Daal', 'Aata', 'Rice', 'Cooking essentials', 'Snacks', 'Chocolates', 'Household products', 'Personal care products'] as $item)
                        <li><i class="fa-solid fa-circle-check"></i> {{ $item }}</li>
                    @endforeach
                </ul>

                <div class="about-address">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <strong>Khan Super Store</strong><br>
                        {{ config('store.address') }}
                    </div>
                </div>

                <a href="{{ route('about') }}" class="section-link mt-3">More about us <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ===================== CTA ===================== --}}
<section class="container pb-2">
    <div class="cta-band" data-reveal="zoom-in">
        <div>
            <h2>Ready to fill your basket?</h2>
            <p class="mb-0">Browse the full range and get your groceries delivered to your door.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('shop') }}" class="btn btn-kss-accent btn-lg">Shop Now</a>
            @if ($waReady)
                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-kss-outline btn-lg"><i class="fa-brands fa-whatsapp"></i> Order on WhatsApp</a>
            @endif
        </div>
    </div>
</section>
@endsection