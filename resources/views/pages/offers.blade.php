@extends('layouts.app')

@section('title', 'Offers & Deals' . ($deals->currentPage() > 1 ? ' (Page ' . $deals->currentPage() . ')' : '') . ' | Khan Super Store')
@section('meta_description', 'Weekend grocery sale, daily fresh deals, special discounts and more at Khan Super Store, Karachi. Shop discounted groceries and household essentials online.')

@push('head')
    <link href="{{ asset('css/pages.css') }}?v={{ @filemtime(public_path('css/pages.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $offers = [
        [
            'tone' => 'green', 'emoji' => '🛒', 'title' => 'Weekend Grocery Sale',
            'text' => 'Stock up your kitchen for the weekend with our most popular essentials.',
            'products' => $groups['weekend'], 'url' => route('shop', ['featured' => 1]), 'cta' => 'Shop featured',
        ],
        [
            'tone' => 'orange', 'emoji' => '🔥', 'title' => 'Fresh Deals Every Day',
            'text' => 'New products and discounted items are added regularly. Check back every day.',
            'products' => $groups['fresh'], 'url' => route('shop', ['sort' => 'newest']), 'cta' => 'See what is new',
        ],
        [
            'tone' => 'blue', 'emoji' => '🏷️', 'title' => 'Special Discounts',
            'text' => $maxDiscount > 0 ? "Save up to {$maxDiscount}% on selected products." : 'Hand-picked products at reduced prices.',
            'products' => $groups['special'], 'url' => route('shop', ['discount' => 1]), 'cta' => 'Shop discounts',
        ],
        [
            'tone' => 'brown', 'emoji' => '📦', 'title' => 'Buy More, Save More',
            'text' => $freeFrom > 0 ? 'Order Rs. ' . number_format($freeFrom, 0) . ' or more and your delivery is free.' : 'Fill your cart with monthly essentials and make the most of every order.',
            'products' => $groups['bulk'], 'url' => route('shop', ['sort' => 'popular']), 'cta' => 'Shop best sellers',
        ],
    ];
@endphp

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Offers' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">Offers &amp; Deals</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            @if ($maxDiscount > 0)
                Save up to {{ $maxDiscount }}% on selected groceries and household essentials.
            @else
                Fresh offers on groceries and household essentials.
            @endif
        </p>
    </div>
</section>

{{-- ============ Offer cards ============ --}}
<section class="pg-section pb-0">
    <div class="container">
        <div class="row g-3 g-lg-4">
            @foreach ($offers as $offer)
                <div class="col-md-6 col-xl-3" data-reveal="slide-up" data-delay="{{ $loop->index * 100 }}">
                    <a href="{{ $offer['url'] }}" class="offer-big tone-{{ $offer['tone'] }} kss-tilt" data-tilt="6">
                        <span class="offer-emoji">{{ $offer['emoji'] }}</span>
                        <h2>{{ $offer['title'] }}</h2>
                        <p>{{ $offer['text'] }}</p>

                        <div class="offer-thumbs">
                            @foreach ($offer['products'] as $product)
                                <span class="offer-thumb" title="{{ $product->name }}">
                                    <x-media :src="$product->image ? $product->thumb_url : null"
                                             :alt="$product->name"
                                             :emoji="$product->category?->icon"
                                             :theme="$product->category?->slug" />
                                </span>
                            @endforeach
                        </div>

                        <span class="offer-cta">{{ $offer['cta'] }} <i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ Discounted products ============ --}}
<section class="pg-section" id="deals">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal="slide-up">
            <div>
                <span class="section-eyebrow">Hot deals</span>
                <h2 class="section-title mb-0">Discounted products</h2>
            </div>
            @if ($deals->total() > 0)
                <a href="{{ route('shop', ['discount' => 1]) }}" class="btn btn-kss-outline btn-sm">Filter in shop <i class="fa-solid fa-arrow-right"></i></a>
            @endif
        </div>

        @if ($deals->isEmpty())
            <div class="kss-card p-5 text-center" data-reveal="zoom-in">
                <div class="display-4 mb-2">🏷️</div>
                <h3 class="h5">No discounted products right now</h3>
                <p class="text-muted mb-3">Please check back soon, new deals are added regularly.</p>
                <a href="{{ route('shop') }}" class="btn btn-kss">Browse the shop</a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-lg-4">
                @foreach ($deals as $product)
                    <div class="col" data-reveal="zoom-in" data-delay="{{ ($loop->index % 4) * 80 }}">
                        @include('partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>

            @if ($deals->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $deals->fragment('deals')->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
@endsection