@php
    $category = $product->category;
    $isOut = $product->stock <= 0;
    $inWishlist = in_array($product->id, $wishlistIds ?? [], true);
    $saving = ($product->old_price && (float) $product->old_price > (float) $product->price)
        ? (float) $product->old_price - (float) $product->price
        : 0;
    $reviews = (int) ($product->reviews_count ?? 0);
@endphp

<article class="kss-product kss-tilt {{ $isOut ? 'is-out' : '' }}" data-tilt="5">
    <div class="kss-product-media">
        <a href="{{ route('products.show', $product->slug) }}" aria-label="{{ $product->name }}" tabindex="-1">
            <x-media :src="$product->image ? $product->image_url : null"
                     :alt="$product->name"
                     :emoji="$category?->icon"
                     :label="$product->name"
                     :theme="$category?->slug" />
        </a>

        @if ($product->discount > 0)
            <span class="kss-discount">-{{ $product->discount }}%</span>
        @endif
        @if ($isOut)
            <span class="kss-soldout">Sold Out</span>
        @endif

        <div class="kss-card-actions">
            <button type="button" class="kss-card-action {{ $inWishlist ? 'active' : '' }}" data-wishlist="{{ $product->id }}"
                    aria-pressed="{{ $inWishlist ? 'true' : 'false' }}"
                    aria-label="{{ $inWishlist ? 'Remove' : 'Add' }} {{ $product->name }} {{ $inWishlist ? 'from' : 'to' }} wishlist">
                <i class="{{ $inWishlist ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
            </button>
            <button type="button" class="kss-card-action kss-card-action--quick" data-quick-view="{{ route('products.quick', $product->slug) }}" aria-label="Quick view {{ $product->name }}">
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="kss-product-body">
        @if ($category)
            <a href="{{ route('categories.show', $category->slug) }}" class="kss-product-cat">{{ $category->name }}</a>
        @endif

        <h3 class="kss-product-name">
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        <div class="kss-product-meta">
            @if ($product->unit)
                <span class="kss-product-unit">{{ $product->unit }}</span>
            @endif
            @if ($reviews > 0)
                <x-stars :rating="(float) $product->rating_avg" :count="$reviews" class="kss-card-rating" />
            @endif
        </div>

        <span class="kss-stock kss-stock--{{ $product->stock_status }}">
            <i class="fa-solid fa-circle"></i> {{ $product->stock_label }}
        </span>

        <div class="kss-price-row">
            <span class="kss-price">{{ $product->formatted_price }}</span>
            @if ($product->old_price)
                <del class="kss-old-price">{{ $product->formatted_old_price }}</del>
            @endif
            @if ($saving > 0)
                <span class="kss-save">Save Rs. {{ number_format($saving, 0) }}</span>
            @endif
        </div>

        <button type="button" class="btn btn-kss btn-sm w-100 mt-2" data-add-to-cart="{{ $product->id }}" @disabled($isOut)>
            <i class="fa-solid fa-cart-plus"></i> {{ $isOut ? 'Out of Stock' : 'Add to Cart' }}
        </button>
    </div>
</article>