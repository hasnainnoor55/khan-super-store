@extends('layouts.app')

@section('title', 'Khan Super Store | Online Grocery & General Store in Karachi')

@push('head')
    <link href="{{ asset('css/home.css') }}?v={{ @filemtime(public_path('css/home.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $waLink = 'https://wa.me/' . config('store.whatsapp') . '?text=' . rawurlencode('Assalam o Alaikum! I would like to order from Khan Super Store.');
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
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path d="M0 40 C240 90 480 0 720 30 C960 60 1200 90 1440 30 V80 H0 Z" fill="#f6faf7"/></svg>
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
                ['fa-headset', 'Easy Support', 'Order online or on WhatsApp'],
            ] as $i => [$icon, $title, $text])
                <div class="col-6 col-lg-3" data-reveal="slide-up" data-delay="{{ $i * 90 }}">
                    <div class="feature-card glass">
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
        <div class="text-center mb-5" data-reveal="slide-up">
            <span class="section-eyebrow">Browse by category</span>
            <h2 class="section-title">Shop by Category</h2>
            <p class="section-subtitle mx-auto">From daily staples to sweet treats and household essentials, everything for your home in one place.</p>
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

{{-- ===================== FEATURED PRODUCTS ===================== --}}
@if ($featured->isNotEmpty())
<section class="kss-section pt-0" id="featured-products">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal="slide-up">
            <div>
                <span class="section-eyebrow">Our picks</span>
                <h2 class="section-title mb-0">Featured Products</h2>
            </div>
            <a href="{{ route('shop', ['featured' => 1]) }}" class="btn btn-kss-outline btn-sm">View all <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            @foreach ($featured as $product)
                <div class="col" data-reveal="zoom-in" data-delay="{{ ($loop->index % 4) * 90 }}">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===================== OFFERS ===================== --}}
<section class="kss-section pt-0" id="offers">
    <div class="container">
        <div class="text-center mb-5" data-reveal="slide-up">
            <span class="section-eyebrow">Offers &amp; deals</span>
            <h2 class="section-title">Save More on Everyday Shopping</h2>
        </div>

        <div class="row g-3 g-lg-4">
            @foreach ([
                ['green', '🛒', 'Weekend Grocery Sale', 'Stock up your kitchen for the weekend with great savings on daily essentials.'],
                ['orange', '🔥', 'Fresh Deals Every Day', 'New discounted items are added regularly. Check back daily for fresh deals.'],
                ['blue', '🏷️', 'Special Discounts', 'Hand-picked products at reduced prices, ready to add to your cart.'],
                ['brown', '📦', 'Buy More, Save More', 'Fill your cart with monthly essentials and make the most of every order.'],
            ] as $i => [$tone, $emoji, $title, $text])
                <div class="col-md-6 col-lg-3" data-reveal="slide-up" data-delay="{{ $i * 100 }}">
                    <a href="{{ route('shop', ['discount' => 1]) }}" class="offer-card offer--{{ $tone }} kss-tilt" data-tilt="6">
                        <span class="offer-emoji">{{ $emoji }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                        <span class="offer-link">Shop deals <i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            @endforeach
        </div>

        @if ($deals->isNotEmpty())
            <div class="d-flex justify-content-between align-items-end mt-5 mb-4" data-reveal="slide-up">
                <h3 class="h4 mb-0">Hot Deals</h3>
                <a href="{{ route('shop', ['discount' => 1]) }}" class="small fw-semibold">See all deals <i class="fa-solid fa-arrow-right"></i></a>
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
    <span class="choco-float" style="left:4%;top:12%" data-parallax="0.1">🍫</span>
    <span class="choco-float" style="right:6%;top:46%;animation-delay:1.5s" data-parallax="-0.08">🍫</span>
    <span class="choco-float" style="left:44%;bottom:4%;animation-delay:3s;font-size:2.2rem">🍬</span>

    <div class="container position-relative">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal="slide-up">
            <div>
                <span class="section-eyebrow text-warning">Sweet treats</span>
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
<section class="kss-section">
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
<section class="kss-section pt-0" id="about">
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
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-kss-outline btn-lg"><i class="fa-brands fa-whatsapp"></i> Order on WhatsApp</a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    @include('partials.temp-actions')
@endpush