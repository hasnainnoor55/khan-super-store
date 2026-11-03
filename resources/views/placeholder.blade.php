@extends('layouts.app')

@section('title', $title . ' | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, follow">
@endpush

@section('content')
    <section class="page-hero">
        <div class="container position-relative">
            <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">{{ $title }}</h1>
            <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">This page will be built in an upcoming step.</p>
        </div>
    </section>

    <section class="container py-5 text-center">
        <div class="kss-card p-5" data-reveal="zoom-in">
            <i class="fa-solid fa-person-digging fs-1 text-primary mb-3"></i>
            <h4 class="mb-2">Coming soon</h4>
            <p class="text-muted mb-4">This page's real content comes in a later step.</p>
            <a href="{{ route('home') }}" class="btn btn-kss">Back to Home</a>
        </div>
    </section>
@endsection