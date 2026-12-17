@extends('layouts.app')

@php
    $hasSearch = $filters['search'] !== '';
    $hasFilters = count($activeFilters) > 0;

    // The category chips keep every other filter the visitor chose
    $chipQuery = request()->except(['page', 'category']);
@endphp

@section('title', ($hasSearch ? 'Search results for "' . $filters['search'] . '"' : 'Shop Groceries & Household Essentials Online') . ($products->currentPage() > 1 ? ' (Page ' . $products->currentPage() . ')' : '') . ' | Khan Super Store')
@section('meta_description', 'Shop daal, aata, rice, cooking oil, ghee, sugar, sauces, tea, chocolates and household products online from Khan Super Store, Karachi.')

@if ($hasFilters || $filters['sort'] !== '')
    @push('head')
        <meta name="robots" content="noindex, follow">
    @endpush
@endif

@section('content')

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Shop' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">
            @if ($hasSearch)
                Results for “{{ $filters['search'] }}”
            @else
                Shop All Products
            @endif
        </h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            Groceries, snacks, chocolates and everyday essentials, all in one place.
        </p>
    </div>
</section>

<section class="container pb-4 pt-4">

    {{-- Category quick switch --}}
    <div class="cat-chips" aria-label="Categories">
        <a href="{{ route('shop', $chipQuery) }}" class="cat-chip {{ $filters['category'] === '' ? 'active' : '' }}" {!! $filters['category'] === '' ? 'aria-current="true"' : '' !!}>
            <span aria-hidden="true">🛍️</span> All
        </a>
        @foreach ($categories as $chip)
            <a href="{{ route('shop', array_merge($chipQuery, ['category' => $chip->slug])) }}"
               class="cat-chip {{ $filters['category'] === $chip->slug ? 'active' : '' }}"
               {!! $filters['category'] === $chip->slug ? 'aria-current="true"' : '' !!}>
                <span aria-hidden="true">{{ $chip->icon }}</span> {{ $chip->name }}
            </a>
        @endforeach
    </div>

    <div class="row g-4">

        {{-- ================= Filters (sidebar on desktop, drawer on mobile) ================= --}}
        <div class="col-lg-3">
            <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filterPanel" aria-labelledby="filterPanelTitle">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="filterPanelTitle"><i class="fa-solid fa-sliders me-2"></i>Filters</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filterPanel" aria-label="Close"></button>
                </div>

                <div class="offcanvas-body">
                    <div class="kss-filter-card">
                        <form action="{{ route('shop') }}" method="GET" data-filter-form>

                            @if ($filters['sort'] !== '')
                                <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                            @endif

                            <div class="kss-filter-group">
                                <h3 class="kss-filter-title">Search</h3>
                                <input type="search" name="search" class="form-control" placeholder="Search products..." maxlength="80" value="{{ $filters['search'] }}" aria-label="Search products">
                            </div>

                            <div class="kss-filter-group">
                                <h3 class="kss-filter-title">Category</h3>
                                <label class="kss-filter-option">
                                    <span class="d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="radio" name="category" value="" @checked($filters['category'] === '')>
                                        All categories
                                    </span>
                                </label>
                                @foreach ($categories as $category)
                                    <label class="kss-filter-option">
                                        <span class="d-flex align-items-center gap-2">
                                            <input class="form-check-input mt-0" type="radio" name="category" value="{{ $category->slug }}" @checked($filters['category'] === $category->slug)>
                                            <span>{{ $category->icon }} {{ $category->name }}</span>
                                        </span>
                                        <span class="kss-filter-count">{{ $category->products_count }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="kss-filter-group">
                                <h3 class="kss-filter-title">Price range (Rs.)</h3>
                                <div class="kss-price-inputs">
                                    <input type="number" name="min_price" class="form-control" min="0" step="1" inputmode="numeric" placeholder="Min" value="{{ $filters['min_price'] }}" aria-label="Minimum price">
                                    <span class="text-muted">to</span>
                                    <input type="number" name="max_price" class="form-control" min="0" step="1" inputmode="numeric" placeholder="Max" value="{{ $filters['max_price'] }}" aria-label="Maximum price">
                                </div>
                                <small class="text-muted d-block mt-2">Prices range from Rs. {{ number_format($priceRange['min']) }} to Rs. {{ number_format($priceRange['max']) }}</small>
                            </div>

                            <div class="kss-filter-group">
                                <h3 class="kss-filter-title">Offers</h3>
                                <label class="kss-filter-option">
                                    <span class="d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="checkbox" name="discount" value="1" @checked($filters['discount'])>
                                        On discount
                                    </span>
                                </label>
                                <label class="kss-filter-option">
                                    <span class="d-flex align-items-center gap-2">
                                        <input class="form-check-input mt-0" type="checkbox" name="featured" value="1" @checked($filters['featured'])>
                                        Featured products
                                    </span>
                                </label>
                            </div>

                            <div class="kss-filter-group">
                                <h3 class="kss-filter-title">Availability</h3>
                                @foreach (['' => 'All', 'in_stock' => 'In stock', 'out_of_stock' => 'Out of stock'] as $value => $label)
                                    <label class="kss-filter-option">
                                        <span class="d-flex align-items-center gap-2">
                                            <input class="form-check-input mt-0" type="radio" name="availability" value="{{ $value }}" @checked($filters['availability'] === $value)>
                                            {{ $label }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="d-grid gap-2 mt-2">
                                <button type="submit" class="btn btn-kss"><i class="fa-solid fa-filter"></i> Apply Filters</button>
                                <a href="{{ route('shop') }}" class="btn btn-kss-outline">Clear all</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= Results ================= --}}
        <div class="col-lg-9">

            <div class="shop-toolbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-kss-outline btn-sm d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#filterPanel" aria-controls="filterPanel">
                                               <i class="fa-solid fa-sliders"></i> Filters{{ $hasFilters ? ' (' . count($activeFilters) . ')' : '' }}
                    </button>

                    <span class="text-muted small">
                        @if ($products->total() > 0)
                            Showing <strong>{{ $products->firstItem() }}-{{ $products->lastItem() }}</strong> of <strong>{{ $products->total() }}</strong> products
                        @else
                            0 products found
                        @endif
                    </span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label for="sortSelect" class="small text-muted mb-0 d-none d-sm-block">Sort by</label>
                    <select id="sortSelect" class="form-select kss-sort" data-sort-select>
                        @foreach ($sorts as $value => $label)
                            <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($hasFilters)
                <div class="filter-chips">
                    @foreach ($activeFilters as $chip)
                        <a href="{{ $chip['url'] }}" class="filter-chip" title="Remove this filter">{{ $chip['label'] }} <i class="fa-solid fa-xmark"></i></a>
                    @endforeach
                    <a href="{{ route('shop') }}" class="filter-chip filter-chip--clear">Clear all</a>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="kss-card shop-empty" data-reveal="zoom-in">
                    <span class="shop-empty-icon" aria-hidden="true">🔎</span>
                    <h4>No products found</h4>
                    <p class="text-muted mb-4">
                        @if ($hasSearch)
                            We could not find anything for “{{ $filters['search'] }}”. Try a different word or remove some filters.
                        @else
                            No products match your filters. Try removing some of them.
                        @endif
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                        <a href="{{ route('shop') }}" class="btn btn-kss">Clear all filters</a>
                        <a href="{{ route('categories.index') }}" class="btn btn-kss-outline">Browse categories</a>
                    </div>
                    @if ($categories->isNotEmpty())
                        <div class="shop-empty-cats">
                            <span class="small text-muted">Or try a category:</span>
                            @foreach ($categories as $chip)
                                <a href="{{ route('categories.show', $chip->slug) }}" class="cat-chip"><span aria-hidden="true">{{ $chip->icon }}</span> {{ $chip->name }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="row row-cols-2 row-cols-md-3 g-3 g-lg-4">
                    @foreach ($products as $product)
                        <div class="col" data-reveal="zoom-in" data-delay="{{ ($loop->index % 3) * 80 }}">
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
        </div>
    </div>
</section>
@endsection

@push('scripts')
    @include('partials.temp-actions')
@endpush