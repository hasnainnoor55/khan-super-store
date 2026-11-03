@php
    $category = $product->category;
    $isOut = $product->stock <= 0;
@endphp

<div class="row g-0 qv" data-product-box>
    <div class="col-md-5">
        <x-media class="qv-media"
                 :src="$product->image ? $product->image_url : null"
                 :alt="$product->name"
                 :emoji="$category?->icon"
                 :label="$product->name"
                 :theme="$category?->slug"
                 :eager="true" />
    </div>
    <div class="col-md-7">
        <div class="qv-info">
            @if ($category)
                <span class="kss-product-cat">{{ $category->name }}</span>
            @endif
            <h2 class="h3 mt-1 mb-1" id="quickViewTitle">{{ $product->name }}</h2>
            @if ($product->unit)
                <span class="kss-product-unit">{{ $product->unit }}</span>
            @endif
            <div class="kss-price-row mt-3">
                <span class="product-price">{{ $product->formatted_price }}</span>
                @if ($product->old_price)
                    <del class="kss-old-price">{{ $product->formatted_old_price }}</del>
                @endif
                @if ($product->discount > 0)
                    <span class="kss-discount kss-discount--inline">-{{ $product->discount }}%</span>
                @endif
            </div>
            <span class="kss-stock kss-stock--{{ $product->stock_status }} mt-2">
                <i class="fa-solid fa-circle"></i> {{ $product->stock_label }}
            </span>
            @if ($product->description)
                <p class="text-muted mt-3 mb-3">{{ \Illuminate\Support\Str::limit($product->description, 150) }}</p>
            @endif
            <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                @include('partials.qty-stepper', ['max' => $product->stock, 'disabled' => $isOut])
                <button type="button" class="btn btn-kss flex-grow-1" data-add-to-cart="{{ $product->id }}" @disabled($isOut)>
                    <i class="fa-solid fa-cart-plus"></i> {{ $isOut ? 'Out of Stock' : 'Add to Cart' }}
                </button>
            </div>
            <a href="{{ route('products.show', $product->slug) }}" class="qv-link">
                View full details <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>