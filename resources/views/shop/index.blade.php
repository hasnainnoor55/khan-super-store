@extends('layouts.app')

@section('title', 'Shop Groceries & Household Essentials Online' . ($products->currentPage() > 1 ? ' (Page ' . $products->currentPage() . ')' : '') . ' | Khan Super Store')
@section('meta_description', 'Shop daal, aata, rice, cooking oil, ghee, sugar, sauces, tea, chocolates and household products online from Khan Super Store, Karachi.')

@section('content')
<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Shop' => null]])
        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">Shop All Products</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            Groceries, snacks, chocolates and everyday essentials, all in one place.
        </p>
    </div>
</section>

<section class="container pb-4">
    <div class="cat-chips" aria-label="Categories">
        <a href="{{ route('shop') }}" class="cat-chip active" aria-current="page"><span>🛍️</span> All Products</a>
        @foreach ($categories as $chip)
            <a href="{{ route('categories.show', $chip->slug) }}" class="cat-chip"><span>{{ $chip->icon }}</span> {{ $chip->name }}</a>
        @endforeach
    </div>

    @if ($products->isEmpty())
        <div class="kss-card p-5 text-center mt-4" data-reveal="zoom-in">
            <i class="fa-solid fa-basket-shopping fs-1 text-muted mb-3"></i>
            <h4>No products found</h4>
            <p class="text-muted mb-0">Please check back soon.</p>
        </div>
    @else
        <p class="text-muted small mt-3 mb-3">
            Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
        </p>
        <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-lg-4">
            @foreach ($products as $product)
                <div class="col" data-reveal="zoom-in" data-delay="{{ ($loop->index % 4) * 80 }}">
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

@push('scripts')
    @include('partials.temp-actions')
@endpush