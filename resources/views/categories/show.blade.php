@extends('layouts.app')

@section(
    'title',
    $category->name .
    ($products->currentPage() > 1
        ? ' (Page ' . $products->currentPage() . ')'
        : ''
    ) .
    ' | Khan Super Store'
)

@section(
    'meta_description',
    \Illuminate\Support\Str::limit(
        $category->description
            ?: 'Shop ' . $category->name . ' online at Khan Super Store, Karachi.',
        155
    )
)

@if ($category->image)
    @section('meta_image', $category->image_url)
@endif

@section('content')

{{-- Category Banner --}}
<section class="cat-hero kss-art--{{ $category->slug }}">

    <div class="container position-relative">

        @include('partials.breadcrumb', [
            'items' => [
                'Home' => route('home'),
                'Categories' => route('categories.index'),
                $category->name => null,
            ]
        ])

        <div class="row align-items-center g-4">

            {{-- Category Information --}}
            <div
                class="col-lg-7"
                data-reveal="slide-right"
            >

                <div class="cat-hero-card glass">

                    <span class="cat-hero-emoji">
                        {{ $category->icon }}
                    </span>

                    <h1>
                        {{ $category->name }}
                    </h1>

                    @if ($category->description)

                        <p>
                            {{ $category->description }}
                        </p>

                    @endif

                    <span class="cat-count-pill">

                        <i class="fa-solid fa-box-open"></i>

                        {{ $products->total() }} Products

                    </span>

                </div>

            </div>


            {{-- Category Image --}}
            <div
                class="col-lg-5 d-none d-lg-block"
                data-reveal="slide-left"
            >

                <x-media
                    class="cat-hero-media kss-tilt"
                    data-tilt="8"
                    :src="$category->image ? $category->image_url : null"
                    :alt="$category->name"
                    :emoji="$category->icon"
                    :theme="$category->slug"
                    :eager="true"
                />

            </div>

        </div>

    </div>

</section>


{{-- Category Switcher --}}
<section class="container pb-4">

    <div
        class="cat-chips"
        aria-label="Categories"
    >

        @foreach ($categories as $chip)

            <a
                href="{{ route('categories.show', $chip->slug) }}"
                class="cat-chip {{ $chip->id === $category->id ? 'active' : '' }}"

                @if ($chip->id === $category->id)
                    aria-current="page"
                @endif
            >

                <span>
                    {{ $chip->icon }}
                </span>

                {{ $chip->name }}

            </a>

        @endforeach

    </div>


    {{-- Products --}}
    @if ($products->isEmpty())

        <div
            class="kss-card p-5 text-center mt-4"
            data-reveal="zoom-in"
        >

            <i
                class="fa-solid fa-basket-shopping fs-1 text-muted mb-3"
            ></i>

            <h4>
                No products here yet
            </h4>

            <p class="text-muted mb-4">
                We are adding new products to this category.
                Please check back soon.
            </p>

            <a
                href="{{ route('categories.index') }}"
                class="btn btn-kss"
            >
                Browse other categories
            </a>

        </div>

    @else

        <p class="text-muted small mt-3 mb-3">

            Showing
            {{ $products->firstItem() }}
            to
            {{ $products->lastItem() }}
            of
            {{ $products->total() }}
            products

        </p>


        <div
            class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-lg-4"
        >

            @foreach ($products as $product)

                <div
                    class="col"
                    data-reveal="zoom-in"
                    data-delay="{{ ($loop->index % 4) * 80 }}"
                >

                    @include('partials.product-card', [
                        'product' => $product
                    ])

                </div>

            @endforeach

        </div>


        {{-- Pagination --}}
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