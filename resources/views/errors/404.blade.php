@extends('layouts.app')

@section('title', 'Page Not Found | Khan Super Store')

@section('content')

<section class="container py-5 my-4 text-center">

    <div
        class="kss-card p-5 mx-auto"
        style="max-width: 640px;"
        data-reveal="zoom-in"
    >

        <div class="display-1 mb-2">
            🛒
        </div>

        <h1 class="h2 mb-2">
            Page not found
        </h1>

        <p class="text-muted mb-4">
            Sorry, we could not find the page you were looking for.
            It may have moved or no longer exists.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-2">

            <a
                href="{{ route('home') }}"
                class="btn btn-kss"
            >
                Back to Home
            </a>

            <a
                href="{{ route('categories.index') }}"
                class="btn btn-kss-outline"
            >
                Browse Categories
            </a>

        </div>

    </div>

</section>

@endsection