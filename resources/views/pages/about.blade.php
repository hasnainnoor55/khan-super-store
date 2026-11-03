@extends('layouts.app')

@section('title', 'About Us | Khan Super Store')
@section('meta_description', 'Khan Super Store is an online grocery and general store on Hawksbay Road, Karachi: grocery, daal, aata, rice, cooking essentials, snacks, chocolates, household and personal care products, delivered to your door.')

@push('head')
    <link href="{{ asset('css/pages.css') }}?v={{ @filemtime(public_path('css/pages.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $offers = [
        ['fa-basket-shopping', 'Grocery', 'Everyday grocery items for your kitchen, all in one place.'],
        ['fa-bowl-food', 'Daal', 'Moong, masoor, chana, mash and arhar daal.'],
        ['fa-wheat-awn', 'Aata', 'Wheat flour, maida, besan and suji.'],
        ['fa-bowl-rice', 'Rice', 'Rice, basmati, sella and broken rice.'],
        ['fa-fire-burner', 'Cooking essentials', 'Cooking oil, ghee, sugar, salt, sauces and baking needs.'],
        ['fa-cookie-bite', 'Snacks', 'Noodles, corn flakes and treats for every craving.'],
        ['fa-candy-cane', 'Chocolates', 'Your favourite chocolate bars for gifting and sharing.'],
        ['fa-broom', 'Household products', 'Detergents, cleaners, tissue and everyday home care.'],
        ['fa-spa', 'Personal care products', 'Soap, shampoo, toothpaste and daily personal care.'],
    ];

    $reasons = [
        ['fa-mobile-screen-button', 'Easy online ordering', 'Choose your products, place your order in a few taps and track it in My Orders.'],
        ['fa-money-bill-wave', 'Cash on Delivery', 'Pay in cash when your order arrives at your door.'],
        ['fa-seedling', 'Quality products', 'Everyday essentials from names you know and trust.'],
        ['fa-headset', 'Friendly support', 'Questions? Message us on WhatsApp or use the contact form.'],
    ];
@endphp

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'About' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">About Khan Super Store</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">Your neighbourhood grocery and general store, now online.</p>
    </div>
</section>

{{-- ============ Story ============ --}}
<section class="pg-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-reveal="slide-right">
                <div class="pg-tiles">
                    <div class="pg-tile pg-tile--1 kss-tilt" data-tilt="8">🌾<span>Aata &amp; Daal</span></div>
                    <div class="pg-tile pg-tile--2 kss-tilt" data-tilt="8">🛒<span>Groceries</span></div>
                    <div class="pg-tile pg-tile--3 kss-tilt" data-tilt="8">🍫<span>Chocolates</span></div>
                    <div class="pg-tile pg-tile--4 kss-tilt" data-tilt="8">🧴<span>Household</span></div>
                </div>
            </div>

            <div class="col-lg-6" data-reveal="slide-left">
                <span class="section-eyebrow">Our story</span>
                <h2 class="section-title">Everything for your home, delivered to your door</h2>
                <p class="text-muted">
                    Khan Super Store is a grocery and general store on Hawksbay Road, Karachi. We started the online store
                    so that our customers can shop for their daily needs from their phone, without the trip to the market.
                </p>
                <p class="text-muted mb-0">
                    From grocery, daal, aata and rice to cooking essentials, snacks, chocolates, household and personal care
                    products, you can find what your home needs in one place, order in a few taps and pay in cash when it arrives.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ============ What we offer ============ --}}
<section class="pg-section pt-0">
    <div class="container">
        <div class="text-center mb-5" data-reveal="slide-up">
            <span class="section-eyebrow">What we offer</span>
            <h2 class="section-title">Online access to everything you need</h2>
        </div>

        <div class="row g-3 g-lg-4">
            @foreach ($offers as [$icon, $title, $text])
                <div class="col-md-6 col-lg-4" data-reveal="slide-up" data-delay="{{ ($loop->index % 3) * 90 }}">
                    <div class="kss-card pg-item">
                        <span class="pg-icon"><i class="fa-solid {{ $icon }}"></i></span>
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

{{-- ============ Numbers ============ --}}
<section class="pg-band pg-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-4" data-reveal="zoom-in">
                <div class="pg-stat"><strong><span data-counter="{{ $stats['products'] }}">0</span>+</strong><span>Products</span></div>
            </div>
            <div class="col-4" data-reveal="zoom-in" data-delay="120">
                <div class="pg-stat"><strong><span data-counter="{{ $stats['categories'] }}">0</span></strong><span>Categories</span></div>
            </div>
            <div class="col-4" data-reveal="zoom-in" data-delay="240">
                <div class="pg-stat"><strong><span data-counter="24">0</span>/7</strong><span>Online ordering</span></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ Why us ============ --}}
<section class="pg-section">
    <div class="container">
        <div class="text-center mb-5" data-reveal="slide-up">
            <span class="section-eyebrow">Why shop with us</span>
            <h2 class="section-title">Shopping made simple</h2>
        </div>

        <div class="row g-3 g-lg-4">
            @foreach ($reasons as [$icon, $title, $text])
                <div class="col-md-6 col-lg-3" data-reveal="slide-up" data-delay="{{ $loop->index * 90 }}">
                    <div class="kss-card pg-item flex-column text-center align-items-center">
                        <span class="pg-icon"><i class="fa-solid {{ $icon }}"></i></span>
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

{{-- ============ Visit + CTA ============ --}}
<section class="container pb-2">
    <div class="pg-cta" data-reveal="zoom-in">
        <div>
            <h2>Visit us or order online</h2>
            <p class="mb-1"><i class="fa-solid fa-location-dot me-2"></i><strong>Khan Super Store</strong></p>
            <p class="mb-0">{{ config('store.address') }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('shop') }}" class="btn btn-kss-accent btn-lg">Start Shopping</a>
            <a href="{{ route('contact') }}" class="btn btn-kss-outline btn-lg">Contact Us</a>
        </div>
    </div>
</section>
@endsection