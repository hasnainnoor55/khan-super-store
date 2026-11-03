@extends('layouts.app')

@section('title', 'Please Slow Down | Khan Super Store')

@section('content')
<section class="container py-5 my-4 text-center">
    <div class="kss-card p-5 mx-auto" style="max-width: 640px;">
        <div class="display-1 mb-2">⏳</div>
        <h1 class="h2 mb-2">Too many requests</h1>
        <p class="text-muted mb-4">You have tried this too many times in a short while. Please wait a minute and try again.</p>
        <a href="{{ route('home') }}" class="btn btn-kss">Back to Home</a>
    </div>
</section>
@endsection