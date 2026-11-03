@extends('layouts.app')

@section('title', 'Shopping Cart | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, follow">
@endpush

@section('content')

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Cart' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">Shopping Cart</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            @if ($lines->isEmpty())
                Your cart is empty.
            @else
                {{ $summary['items'] }} {{ \Illuminate\Support\Str::plural('item', $summary['items']) }} in your cart
            @endif
        </p>
    </div>
</section>

<section class="container py-4 pb-5" data-cart-page>

    @foreach ($notices as $notice)
        <div class="alert alert-warning d-flex align-items-start gap-2" role="alert">
            <i class="fa-solid fa-triangle-exclamation mt-1"></i>
            <div>{{ $notice }}</div>
        </div>
    @endforeach

    @if ($lines->isEmpty())

        <div class="kss-card p-5 text-center mx-auto" style="max-width: 640px;" data-reveal="zoom-in">
            <div class="display-1 mb-2">🛒</div>
            <h2 class="h3 mb-2">Your cart is empty</h2>
            <p class="text-muted mb-4">Looks like you have not added anything yet. Explore our groceries, snacks and household essentials.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('shop') }}" class="btn btn-kss btn-lg">Start Shopping</a>
                <a href="{{ route('categories.index') }}" class="btn btn-kss-outline btn-lg">Browse Categories</a>
            </div>
        </div>

    @else

        <div class="row g-4">

            {{-- ============ Items ============ --}}
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Cart Items</h2>
                    <button type="button" class="cart-clear" data-cart-clear><i class="fa-regular fa-trash-can"></i> Clear cart</button>
                </div>

                @foreach ($lines as $line)
                    @php($product = $line->product)
                    <article class="cart-line" data-cart-line data-id="{{ $product->id }}" data-qty="{{ $line->quantity }}">
                        <a href="{{ route('products.show', $product->slug) }}" class="cart-line-media" aria-label="{{ $product->name }}">
                            <x-media :src="$product->image ? $product->image_url : null"
                                     :alt="$product->name"
                                     :emoji="$product->category?->icon"
                                     :theme="$product->category?->slug" />
                        </a>

                        <div class="cart-line-info">
                            @if ($product->category)
                                <span class="kss-product-cat">{{ $product->category->name }}</span>
                            @endif
                            <h3 class="cart-line-name"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                            @if ($product->unit)
                                <span class="kss-product-unit">{{ $product->unit }}</span>
                            @endif
                            <span class="cart-line-price">{{ $line->price_formatted }} each</span>
                            @if ($product->stock_status === 'low_stock')
                                <span class="kss-stock kss-stock--low_stock"><i class="fa-solid fa-circle"></i> {{ $product->stock_label }}</span>
                            @endif
                        </div>

                        <div class="cart-line-qty">
                            @include('partials.qty-stepper', ['max' => $line->limit, 'value' => $line->quantity])
                        </div>

                        <div class="cart-line-total">
                            <strong data-line-total>{{ $line->total_formatted }}</strong>
                            <button type="button" class="cart-remove" data-cart-remove aria-label="Remove {{ $product->name }}">
                                <i class="fa-regular fa-trash-can"></i> Remove
                            </button>
                        </div>
                    </article>
                @endforeach

                <a href="{{ route('shop') }}" class="btn btn-kss-outline mt-2"><i class="fa-solid fa-arrow-left"></i> Continue Shopping</a>
            </div>

            {{-- ============ Summary ============ --}}
            <div class="col-lg-4">
                <aside class="cart-summary kss-card">
                    <h2 class="h5 mb-3">Order Summary</h2>

                    @if ($summary['free_delivery']['enabled'])
                        <div class="free-delivery" data-free-delivery>
                            <p class="mb-2 small" data-free-text>
                                @if ($summary['free_delivery']['qualified'])
                                    🎉 You have unlocked <strong>free delivery</strong>!
                                @else
                                    Add <strong>{{ $summary['free_delivery']['remaining_formatted'] }}</strong> more to get <strong>free delivery</strong>
                                @endif
                            </p>
                            <div class="progress" role="progressbar" aria-label="Progress to free delivery" style="height: 8px;">
                                <div class="progress-bar" data-free-bar style="width: {{ $summary['free_delivery']['percent'] }}%"></div>
                            </div>
                        </div>
                    @endif

                    <dl class="cart-totals">
                        <div><dt>Items (<span data-sum="count">{{ $summary['count'] }}</span>)</dt><dd data-sum="subtotal">{{ $summary['subtotal_formatted'] }}</dd></div>
                        <div><dt>Delivery charges</dt><dd data-sum="delivery">{{ $summary['delivery_formatted'] }}</dd></div>
                        <div class="cart-grand"><dt>Grand Total</dt><dd data-sum="total">{{ $summary['total_formatted'] }}</dd></div>
                    </dl>

                    <a href="{{ route('checkout.index') }}" class="btn btn-kss btn-lg w-100">
                        Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                    </a>



                                        <a href="{{ route('cart.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-lg order-wa w-100 mt-2">
                        <i class="fa-brands fa-whatsapp"></i> Order on WhatsApp
                    </a>
                    <p class="small text-muted text-center mt-2 mb-0">
                        We will reply on WhatsApp to confirm. For an order you can track in <em>My Orders</em>, use Checkout.
                    </p>

                    <ul class="cart-points list-unstyled">
                        <li><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</li>
                        <li><i class="fa-solid fa-truck-fast"></i> Delivered to your door</li>
                    </ul>
                </aside>
            </div>
        </div>

    @endif
</section>
@endsection