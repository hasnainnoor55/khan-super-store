@extends('layouts.app')

@section('title', 'Shop by Category | Khan Super Store')

@section('meta_description', 'Browse all categories at Khan Super Store: daal, aata & grains, oil, ghee & sugar, kitchen & food items, chocolates and household essentials.')

@section('content')

@php
    $waLink = 'https://wa.me/' . config('store.whatsapp') .
        '?text=' . rawurlencode(
            'Assalam o Alaikum! I need help finding a product at Khan Super Store.'
        );
@endphp

{{-- Hero Section --}}
<section class="page-hero">

    <div class="container position-relative">

        @include('partials.breadcrumb', [
            'items' => [
                'Home' => route('home'),
                'Categories' => null
            ]
        ])

        <h1
            class="display-6 fw-bold mb-2"
            data-reveal="slide-up"
        >
            Shop by Category
        </h1>

        <p
            class="mb-0 text-white-50"
            data-reveal="slide-up"
            data-delay="120"
        >
            Everything for your home, from daily staples to sweet treats
            and household essentials.
        </p>

    </div>

</section>


{{-- Categories --}}
<section class="kss-section">

    <div class="container">

        @if ($categories->isEmpty())

            <div class="kss-card p-5 text-center">

                <i class="fa-solid fa-box-open fs-1 text-muted mb-3"></i>

                <h4>No categories yet</h4>

                <p class="text-muted mb-0">
                    Please check back soon.
                </p>

            </div>

        @else

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 justify-content-center">

                @foreach ($categories as $category)

                    <div
                        class="col"
                        data-reveal="slide-up"
                        data-delay="{{ ($loop->index % 3) * 100 }}"
                    >

                        @include('partials.category-card', [
                            'category' => $category,
                            'detailed' => true
                        ])

                    </div>

                @endforeach

            </div>

        @endif


        {{-- CTA --}}
        <div
            class="cta-band mt-5"
            data-reveal="zoom-in"
        >

            <div>

                <h2>
                    Can't find what you need?
                </h2>

                <p class="mb-0">
                    Search our full catalog or message us on WhatsApp
                    and we will help you.
                </p>

            </div>


            <div class="d-flex flex-wrap gap-2">

                <button
                    type="button"
                    class="btn btn-kss-accent btn-lg"
                    onclick="document.getElementById('searchToggle').click()"
                >
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Search Products
                </button>


                <a
                    href="{{ $waLink }}"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-kss-outline btn-lg"
                >
                    <i class="fa-brands fa-whatsapp"></i>
                    WhatsApp Us
                </a>

            </div>

        </div>

    </div>

</section>

@endsection