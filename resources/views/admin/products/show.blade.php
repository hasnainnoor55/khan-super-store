@extends('layouts.app')

@php
    $gallery = $product->gallery_urls;
    $category = $product->category;
    $isOut = $product->stock <= 0;
    $saving = $product->old_price ? (float) $product->old_price - (float) $product->price : 0;
    $reviewsCount = (int) $product->reviews_count;
    $ratingAverage = (float) $product->rating_avg;

    $waText = "Assalam o Alaikum! I want to order: {$product->name} ({$product->formatted_price}). " . url()->current();
    $waLink = 'https://wa.me/' . config('store.whatsapp') . '?text=' . rawurlencode($waText);

    $metaDescription = \Illuminate\Support\Str::limit(
        "Buy {$product->name}" . ($product->unit ? " ({$product->unit})" : '') . " online from Khan Super Store, Karachi for {$product->formatted_price}. " . $product->description,
        155
    );

    // Structured data for search engines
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
            'availability' => $isOut ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock',
        ],
    ]);

    if ($reviewsCount > 0) {
        $ld['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => number_format($ratingAverage, 1, '.', ''),
            'reviewCount' => $reviewsCount,
        ];
    }
@endphp

@section('title', 'Buy ' . $product->name . ' Online | Khan Super Store')
@section('meta_description', $metaDescription)
@section('og_type', 'product')
@if (! empty($gallery))
    @section('meta_image', $gallery[0])
@endif

@push('head')
    <script type="application/ld+json">@json($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)</script>
@endpush

@section('content')
<section class="container pt-4 pb-5">

    @include('partials.breadcrumb', ['items' => [
        'Home' => route('home'),
        'Shop' => route('shop'),
        $category->name => route('categories.show', $category->slug),
        $product->name => null,
    ]])

    <div class="row g-4 g-lg-5 mt-1" data-product-box>

        {{-- ============ Gallery ============ --}}
        <div class="col-lg-6" data-reveal="slide-right">
            <div class="kss-gallery" data-gallery>
                <div class="kss-gallery-main">
                    <x-media :src="$gallery[0] ?? null"
                             :alt="$product->name"
                             :emoji="$category->icon"
                             :label="$product->name"
                             :theme="$category->slug"
                             :eager="true" />

                    @if ($product->discount > 0)
                        <span class="kss-discount kss-discount--lg">-{{ $product->discount }}%</span>
                    @endif
                    @if ($isOut)
                        <span class="kss-soldout">Sold Out</span>
                    @endif
                </div>

                @if (count($gallery) > 1)
                    <div class="kss-gallery-thumbs">
                        @foreach ($gallery as $i => $url)
                            <button type="button" class="kss-thumb {{ $i === 0 ? 'active' : '' }}" data-gallery-thumb data-src="{{ $url }}" aria-label="View image {{ $i + 1 }}">
                                <img src="{{ $url }}" alt="{{ $product->name }} view {{ $i + 1 }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- ============ Info ============ --}}
        <div class="col-lg-6" data-reveal="slide-left">
            <a href="{{ route('categories.show', $category->slug) }}" class="product-cat-link">
                <span>{{ $category->icon }}</span> {{ $category->name }}
            </a>

            <h1 class="product-title">{{ $product->name }}</h1>

            {{-- Rating --}}
            @if ($reviewsCount > 0)
                <a href="#reviews" class="product-rating-link">
                    <x-stars :rating="$ratingAverage" />
                    <strong>{{ number_format($ratingAverage, 1) }}</strong>
                    <small>({{ $reviewsCount }} {{ \Illuminate\Support\Str::plural('review', $reviewsCount) }})</small>
                </a>
            @else
                <a href="#reviews" class="product-rating-link"><small class="text-muted">No reviews yet</small></a>
            @endif

            @if ($product->unit)
                <div class="mt-2">
                    <span class="product-unit-pill"><i class="fa-solid fa-weight-hanging"></i> {{ $product->unit }}</span>
                </div>
            @endif

            <div class="product-price-block">
                <span class="product-price">{{ $product->formatted_price }}</span>
                @if ($product->old_price)
                    <del class="kss-old-price fs-6">{{ $product->formatted_old_price }}</del>
                @endif
                @if ($product->discount > 0)
                    <span class="kss-discount kss-discount--inline">-{{ $product->discount }}%</span>
                @endif
            </div>

            @if ($saving > 0)
                <p class="product-saving"><i class="fa-solid fa-tags"></i> You save Rs. {{ number_format($saving, 0) }}</p>
            @endif

            <span class="kss-stock kss-stock--{{ $product->stock_status }} fs-6 mb-3">
                <i class="fa-solid fa-circle"></i> {{ $product->stock_label }}
            </span>

            @if ($product->description)
                <p class="product-desc">{!! nl2br(e($product->description)) !!}</p>
            @endif

            {{-- Quantity + actions --}}
            <div class="product-actions">
                @include('partials.qty-stepper', ['max' => $product->stock, 'disabled' => $isOut])

                <button type="button" class="btn btn-kss btn-lg flex-grow-1" data-add-to-cart="{{ $product->id }}" @disabled($isOut)>
                    <i class="fa-solid fa-cart-plus"></i> {{ $isOut ? 'Out of Stock' : 'Add to Cart' }}
                </button>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" class="btn btn-kss-accent" data-buy-now="{{ $product->id }}" @disabled($isOut)>
                    <i class="fa-solid fa-bolt"></i> Buy Now
                </button>

                @php($inWishlist = in_array($product->id, $wishlistIds ?? [], true))
                <button type="button" class="btn btn-kss-outline {{ $inWishlist ? 'active' : '' }}" data-wishlist="{{ $product->id }}" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}">
                    <i class="{{ $inWishlist ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                    <span data-wishlist-label>{{ $inWishlist ? 'In your Wishlist' : 'Add to Wishlist' }}</span>
                </button>

                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-kss-outline">
                    <i class="fa-brands fa-whatsapp"></i> Ask on WhatsApp
                </a>
            </div>

            {{-- Trust points --}}
            <ul class="product-trust list-unstyled">
                <li><i class="fa-solid fa-truck-fast"></i> Delivered to your door</li>
                <li><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</li>
                <li><i class="fa-solid fa-shield-heart"></i> Quality products</li>
            </ul>

            {{-- Details --}}
            <dl class="product-facts">
                <div><dt>Category</dt><dd><a href="{{ route('categories.show', $category->slug) }}">{{ $category->name }}</a></dd></div>
                @if ($product->unit)
                    <div><dt>Pack size</dt><dd>{{ $product->unit }}</dd></div>
                @endif
                <div><dt>Availability</dt><dd>{{ $product->stock_label }}</dd></div>
            </dl>
        </div>
    </div>
</section>

{{-- ============ Reviews ============ --}}
@include('products.partials.reviews')

{{-- ============ Related products ============ --}}
@if ($related->isNotEmpty())
    <section class="container pb-4">
        <div class="mb-4" data-reveal="slide-up">
            <span class="section-eyebrow">More to explore</span>
            <h2 class="section-title mb-0">You May Also Like</h2>
        </div>

        <div class="row row-cols-2 row-cols-lg-4 g-3 g-lg-4">
            @foreach ($related as $item)
                <div class="col" data-reveal="zoom-in" data-delay="{{ $loop->index * 90 }}">
                    @include('partials.product-card', ['product' => $item])
                </div>
            @endforeach
        </div>
    </section>
@endif
@endsection