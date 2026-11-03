@extends('layouts.app')

@php
    $gallery = $product->gallery_urls;
    $category = $product->category;
    $isOut = $product->stock <= 0;
    $saving = $product->old_price ? (float) $product->old_price - (float) $product->price : 0;

    $waText = "Assalam o Alaikum! I want to order: {$product->name} ({$product->formatted_price}). " . url()->current();
    $waLink = 'https://wa.me/' . config('store.whatsapp') . '?text=' . rawurlencode($waText);

    $metaDescription = \Illuminate\Support\Str::limit(
        "Buy {$product->name}" .
        ($product->unit ? " ({$product->unit})" : '') .
        " online from Khan Super Store, Karachi for {$product->formatted_price}. " .
        $product->description,
        155
    );

    $ld = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => $product->description,
        'image' => $gallery ?: null,
        'category' => $category->name,
        'offers' => [
            '@type' => 'Offer',
            'url' => url()->current(),
            'priceCurrency' => 'PKR',
            'price' => number_format((float) $product->price, 2, '.', ''),
            'availability' => $isOut
                ? 'https://schema.org/OutOfStock'
                : 'https://schema.org/InStock',
        ],
    ]);

    /*
    |--------------------------------------------------------------------------
    | Review Summary
    |--------------------------------------------------------------------------
    */

    $reviewCount = $reviews->total();





        /*
    |--------------------------------------------------------------------------
    | Review Summary
    |--------------------------------------------------------------------------
    */

    $reviewCount = $reviews->total();

    $ratingTotal = 0;

    foreach ($distribution as $rating => $total) {
        $ratingTotal += ((int) $rating * (int) $total);
    }

    $averageRating = $reviewCount > 0
        ? $ratingTotal / $reviewCount
        : 0;

        
@endphp

@section('title', 'Buy ' . $product->name . ' Online | Khan Super Store')
@section('meta_description', $metaDescription)
@section('og_type', 'product')

@if (!empty($gallery))
    @section('meta_image', $gallery[0])
@endif

@push('head')
    <script type="application/ld+json">@json($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>
@endpush

@section('content')

<section class="container pt-4 pb-5">

    @include('partials.breadcrumb', [
        'items' => [
            'Home' => route('home'),
            'Shop' => route('shop'),
            $category->name => route('categories.show', $category->slug),
            $product->name => null,
        ]
    ])

    <div class="row g-4 g-lg-5 mt-1" data-product-box>

        {{-- Gallery --}}
        <div class="col-lg-6" data-reveal="slide-right">

            <div class="kss-gallery" data-gallery>

                <div class="kss-gallery-main">

                    <x-media
                        :src="$gallery[0] ?? null"
                        :alt="$product->name"
                        :emoji="$category->icon"
                        :label="$product->name"
                        :theme="$category->slug"
                        :eager="true"
                    />

                    @if ($product->discount > 0)
                        <span class="kss-discount kss-discount--lg">
                            -{{ $product->discount }}%
                        </span>
                    @endif

                    @if ($isOut)
                        <span class="kss-soldout">
                            Sold Out
                        </span>
                    @endif

                </div>

                @if (count($gallery) > 1)

                    <div class="kss-gallery-thumbs">

                        @foreach ($gallery as $i => $url)

                            <button
                                type="button"
                                class="kss-thumb {{ $i === 0 ? 'active' : '' }}"
                                data-gallery-thumb
                                data-src="{{ $url }}"
                                aria-label="View image {{ $i + 1 }}"
                            >
                                <img
                                    src="{{ $url }}"
                                    alt="{{ $product->name }} view {{ $i + 1 }}"
                                    loading="lazy"
                                >
                            </button>

                        @endforeach

                    </div>

                @endif

            </div>

        </div>


        {{-- Product Info --}}
        <div class="col-lg-6" data-reveal="slide-left">

            <a
                href="{{ route('categories.show', $category->slug) }}"
                class="product-cat-link"
            >
                <span>{{ $category->icon }}</span>
                {{ $category->name }}
            </a>

            <h1 class="product-title">
                {{ $product->name }}
            </h1>

            @if ($product->unit)

                <span class="product-unit-pill">
                    <i class="fa-solid fa-weight-hanging"></i>
                    {{ $product->unit }}
                </span>

            @endif


            {{-- Price --}}
            <div class="product-price-block">

                <span class="product-price">
                    {{ $product->formatted_price }}
                </span>

                @if ($product->old_price)

                    <del class="kss-old-price fs-6">
                        {{ $product->formatted_old_price }}
                    </del>

                @endif

                @if ($product->discount > 0)

                    <span class="kss-discount kss-discount--inline">
                        -{{ $product->discount }}%
                    </span>

                @endif

            </div>


            @if ($saving > 0)

                <p class="product-saving">
                    <i class="fa-solid fa-tags"></i>
                    You save Rs. {{ number_format($saving, 0) }}
                </p>

            @endif


            {{-- Stock --}}
            <span class="kss-stock kss-stock--{{ $product->stock_status }} fs-6 mb-3">

                <i class="fa-solid fa-circle"></i>

                {{ $product->stock_label }}

            </span>


            @if ($product->description)

                <p class="product-desc">
                    {!! nl2br(e($product->description)) !!}
                </p>

            @endif


            {{-- Cart --}}
            <div class="product-actions">

                @include('partials.qty-stepper', [
                    'max' => $product->stock,
                    'disabled' => $isOut
                ])

                <button
                    type="button"
                    class="btn btn-kss btn-lg flex-grow-1"
                    data-add-to-cart="{{ $product->id }}"
                    @disabled($isOut)
                >

                    <i class="fa-solid fa-cart-plus"></i>

                    {{ $isOut ? 'Out of Stock' : 'Add to Cart' }}

                </button>

            </div>


            {{-- Actions --}}
            <div class="d-flex flex-wrap gap-2 mt-3">

                <button
                    type="button"
                    class="btn btn-kss-accent"
                    data-buy-now="{{ $product->id }}"
                    @disabled($isOut)
                >

                    <i class="fa-solid fa-bolt"></i>
                    Buy Now

                </button>


                @php
                    $inWishlist = in_array(
                        $product->id,
                        $wishlistIds ?? [],
                        true
                    );
                @endphp

                <button
                    type="button"
                    class="btn btn-kss-outline {{ $inWishlist ? 'active' : '' }}"
                    data-wishlist="{{ $product->id }}"
                    aria-pressed="{{ $inWishlist ? 'true' : 'false' }}"
                >

                    <i class="{{ $inWishlist ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>

                    <span data-wishlist-label>
                        {{ $inWishlist ? 'In your Wishlist' : 'Add to Wishlist' }}
                    </span>

                </button>


                <a
                    href="{{ $waLink }}"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-kss-outline"
                >

                    <i class="fa-brands fa-whatsapp"></i>
                    Ask on WhatsApp

                </a>

            </div>


            {{-- Trust --}}
            <ul class="product-trust list-unstyled">

                <li>
                    <i class="fa-solid fa-truck-fast"></i>
                    Delivered to your door
                </li>

                <li>
                    <i class="fa-solid fa-money-bill-wave"></i>
                    Cash on Delivery
                </li>

                <li>
                    <i class="fa-solid fa-shield-heart"></i>
                    Quality products
                </li>

            </ul>


            {{-- Product Facts --}}
            <dl class="product-facts">

                <div>
                    <dt>Category</dt>

                    <dd>
                        <a href="{{ route('categories.show', $category->slug) }}">
                            {{ $category->name }}
                        </a>
                    </dd>
                </div>

                @if ($product->unit)

                    <div>

                        <dt>Pack size</dt>

                        <dd>
                            {{ $product->unit }}
                        </dd>

                    </div>

                @endif

                <div>

                    <dt>Availability</dt>

                    <dd>
                        {{ $product->stock_label }}
                    </dd>

                </div>

            </dl>

        </div>

    </div>

</section>



{{-- ========================================================= --}}
{{-- REVIEWS & RATINGS --}}
{{-- ========================================================= --}}

<section
    class="container pb-5"
    id="reviews"
>

    <div
        class="mb-4"
        data-reveal="slide-up"
    >

        <span class="section-eyebrow">
            Customer feedback
        </span>

        <h2 class="section-title mb-0">
            Reviews & Ratings
        </h2>

    </div>


    <div class="row g-4">


        {{-- Rating Summary --}}
        <div class="col-lg-4">

            <div class="p-4 rounded-4 border bg-white h-100 text-center">

                <div class="display-4 fw-bold">
                    {{ number_format($averageRating, 1) }}
                </div>


                <div class="text-warning fs-4 mb-2">

                    @for ($i = 1; $i <= 5; $i++)

                        <i
                            class="{{ $i <= round($averageRating) ? 'fa-solid' : 'fa-regular' }} fa-star"
                        ></i>

                    @endfor

                </div>


                <p class="text-muted mb-4">

                    {{ $reviewCount }}

                    {{ $reviewCount === 1 ? 'review' : 'reviews' }}

                </p>


                {{-- Rating Distribution --}}
                @for ($rating = 5; $rating >= 1; $rating--)

                    @php

                        $count = (int) (
                            $distribution[$rating] ?? 0
                        );

                        $percentage = $reviewCount > 0
                            ? ($count / $reviewCount) * 100
                            : 0;

                    @endphp


                    <div class="d-flex align-items-center gap-2 mb-2">

                        <span class="small text-nowrap">

                            {{ $rating }}

                            <i class="fa-solid fa-star text-warning"></i>

                        </span>


                        <div
                            class="progress flex-grow-1"
                            style="height: 8px;"
                        >

                            <div
                                class="progress-bar bg-warning"
                                role="progressbar"
                                style="width: {{ $percentage }}%;"
                            ></div>

                        </div>


                        <span
                            class="small text-muted"
                            style="width: 25px;"
                        >
                            {{ $count }}
                        </span>

                    </div>

                @endfor

            </div>

        </div>



        {{-- Review Form --}}
        <div class="col-lg-8">

            @auth

                {{-- Existing Review --}}
                @if ($mine)

                    <div class="alert alert-light border rounded-4">

                        <div class="d-flex justify-content-between align-items-start gap-3">

                            <div>

                                <strong>
                                    Your review
                                </strong>


                                <div class="text-warning my-1">

                                    @for ($i = 1; $i <= 5; $i++)

                                        <i
                                            class="{{ $i <= $mine->rating ? 'fa-solid' : 'fa-regular' }} fa-star"
                                        ></i>

                                    @endfor

                                </div>


                                @if ($mine->comment)

                                    <p class="mb-0">
                                        {{ $mine->comment }}
                                    </p>

                                @endif

                            </div>


                            <div class="d-flex gap-2">

                                <a
                                    href="#review-form"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route('reviews.destroy', $mine) }}"
                                    onsubmit="return confirm('Delete your review?');"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>


                {{-- Can Review --}}
                @elseif ($canReview)

                    <div
                        class="p-4 rounded-4 border bg-white"
                        id="review-form"
                    >

                        <h4 class="mb-3">
                            Write a Review
                        </h4>


                        <form
                            method="POST"
                            action="{{ route('reviews.save', $product) }}"
                        >

                            @csrf


                            {{-- Rating --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Your Rating
                                </label>


                                <div class="d-flex gap-2">

                                    @for ($i = 1; $i <= 5; $i++)

                                        <label style="cursor:pointer;">

                                            <input
                                                type="radio"
                                                name="rating"
                                                value="{{ $i }}"
                                                class="d-none"
                                                {{ old('rating', 5) == $i ? 'checked' : '' }}
                                            >

                                            <span class="fs-3 text-warning">

                                                <i class="fa-solid fa-star"></i>

                                            </span>

                                        </label>

                                    @endfor

                                </div>


                                @error('rating')

                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Comment --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Your Review
                                </label>


                                <textarea
                                    name="comment"
                                    rows="4"
                                    class="form-control"
                                    placeholder="Share your experience with this product..."
                                    required
                                >{{ old('comment') }}</textarea>


                                @error('comment')

                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            <button
                                type="submit"
                                class="btn btn-kss"
                            >

                                <i class="fa-solid fa-paper-plane"></i>

                                Submit Review

                            </button>

                        </form>

                    </div>


                {{-- Not Eligible --}}
                @else

                    <div class="alert alert-info rounded-4">

                        <i class="fa-solid fa-circle-info"></i>

                        You can review this product after completing an order for it.

                    </div>

                @endif


            @else

                {{-- Guest --}}
                <div class="alert alert-light border rounded-4">

                    <i class="fa-solid fa-right-to-bracket"></i>

                    Please

                    <a href="{{ route('login') }}">
                        login
                    </a>

                    to write a review.

                </div>

            @endauth

        </div>

    </div>



    {{-- Customer Reviews List --}}
    <div class="mt-5">

        @if ($reviews->count())

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="mb-0">
                    Customer Reviews
                </h4>

            </div>


            <div class="row g-3">

                @foreach ($reviews as $review)

                    <div class="col-12">

                        <div class="p-4 rounded-4 border bg-white">

                            <div class="d-flex justify-content-between gap-3">

                                <div>

                                    <strong>
                                        {{ $review->user->name ?? 'Customer' }}
                                    </strong>


                                    <div class="text-warning mt-1">

                                        @for ($i = 1; $i <= 5; $i++)

                                            <i
                                                class="{{ $i <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star"
                                            ></i>

                                        @endfor

                                    </div>

                                </div>


                                <small class="text-muted">

                                    {{ $review->created_at->format('d M Y') }}

                                </small>

                            </div>


                            @if ($review->comment)

                                <p class="mb-0 mt-3">

                                    {{ $review->comment }}

                                </p>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- Pagination --}}
            @if ($reviews->hasPages())

                <div class="mt-4">

                    {{ $reviews->links() }}

                </div>

            @endif


        @else

            <div class="text-center py-4">

                <div class="text-warning fs-2 mb-2">

                    @for ($i = 1; $i <= 5; $i++)

                        <i class="fa-regular fa-star"></i>

                    @endfor

                </div>


                <h4>
                    No reviews yet
                </h4>


                <p class="text-muted mb-0">

                    Be the first customer to review this product.

                </p>

            </div>

        @endif

    </div>

</section>



{{-- ========================================================= --}}
{{-- RELATED PRODUCTS --}}
{{-- ========================================================= --}}

@if ($related->isNotEmpty())

    <section class="container pb-4">

        <div
            class="mb-4"
            data-reveal="slide-up"
        >

            <span class="section-eyebrow">
                More to explore
            </span>

            <h2 class="section-title mb-0">
                You May Also Like
            </h2>

        </div>


        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">

            @foreach ($related as $item)

                <div
                    class="col"
                    data-reveal="zoom-in"
                    data-delay="{{ $loop->index * 90 }}"
                >

                    @include(
                        'partials.product-card',
                        ['product' => $item]
                    )

                </div>

            @endforeach

        </div>

    </section>

@endif

@endsection


@push('scripts')

    @include('partials.temp-actions')

@endpush