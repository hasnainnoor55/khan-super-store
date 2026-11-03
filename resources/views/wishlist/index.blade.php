@extends('layouts.app')

@section('title', 'My Wishlist | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'My Account' => route('account'), 'Wishlist' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">My Wishlist</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            @if ($products->total() > 0)
                {{ $products->total() }} saved {{ \Illuminate\Support\Str::plural('product', $products->total()) }}
            @else
                Save the products you love and find them here later.
            @endif
        </p>
    </div>
</section>

<section class="container py-4 pb-5" data-wishlist-page>

    @if ($products->isEmpty())

        <div class="kss-card p-5 text-center mx-auto" style="max-width: 640px;" data-reveal="zoom-in">
            <div class="display-1 mb-2">💚</div>
            <h2 class="h3 mb-2">Your wishlist is empty</h2>
            <p class="text-muted mb-4">Tap the heart on any product to save it here.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('shop') }}" class="btn btn-kss btn-lg">Start Shopping</a>
                <a href="{{ route('categories.index') }}" class="btn btn-kss-outline btn-lg">Browse Categories</a>
            </div>
        </div>

    @else

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <p class="text-muted small mb-0">
                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }}
            </p>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-kss btn-sm" data-wishlist-add-all>
                    <i class="fa-solid fa-cart-plus"></i> {{ $products->hasPages() ? 'Add this page to cart' : 'Add all to cart' }}
                </button>
                <button type="button" class="btn btn-kss-outline btn-sm" data-wishlist-clear>
                    <i class="fa-regular fa-trash-can"></i> Clear wishlist
                </button>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-lg-4">
            @foreach ($products as $product)
                <div class="col" data-wishlist-item data-reveal="zoom-in" data-delay="{{ ($loop->index % 4) * 80 }}">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>

        @if ($products->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links() }}
            </div>
        @endif

    @endif
</section>
@endsection