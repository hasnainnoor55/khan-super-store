@extends('layouts.app')

@section('title', 'Terms & Conditions | Khan Super Store')
@section('meta_description', 'The terms and conditions for shopping online at Khan Super Store: orders, prices, delivery, cancellations and more.')

@push('head')
    <link href="{{ asset('css/pages.css') }}?v={{ @filemtime(public_path('css/pages.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $deliveryCharge = (float) config('store.delivery_charge');
    $freeFrom = (float) config('store.free_delivery_above');
@endphp

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Terms & Conditions' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">Terms &amp; Conditions</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">Please read these terms before you place an order.</p>
    </div>
</section>

<section class="container py-5">
    <div class="kss-card legal-card legal mx-auto" style="max-width: 860px;" data-reveal="slide-up">
        <span class="legal-updated">Last updated: October 2026</span>

        <h2 class="mt-4">1. About these terms</h2>
        <p>
            By using this website and placing an order, you agree to these terms. The website is run by Khan Super Store,
            {{ config('store.address') }}. If you do not agree, please do not use the website.
        </p>

        <h2>2. Your account</h2>
        <p>
            You need an account to place an order. Please give correct information and keep your password private.
            You are responsible for what happens under your account. Tell us at once if you think someone else is using it.
        </p>

        <h2>3. Products and prices</h2>
        <ul>
            <li>All prices are in Pakistani Rupees (Rs.) and are the prices shown at the time you place your order.</li>
            <li>We try to keep prices, descriptions, pack sizes and photos correct, but mistakes can happen. Product photos are for illustration, and the real packaging may look a little different.</li>
            <li>Products are subject to availability. Stock shown on the website can change while you shop.</li>
            <li>We may change prices or remove products at any time. A change never affects an order that has already been placed.</li>
        </ul>

        <h2>4. Placing an order</h2>
        <p>
            When you press "Place Order", you send us a request to buy. We then review it and confirm it. An order is
            accepted when its status becomes <strong>Confirmed</strong>. We may refuse or cancel an order, for example if a product is out
            of stock, the address cannot be reached, or we cannot reach you on the phone number given. You can follow every order in
            <em>My Orders</em>.
        </p>

        <h2>5. Payment</h2>
        <p>
            We accept <strong>Cash on Delivery</strong>. You pay the total shown on your order, in cash, when it is delivered.
            Please keep the right amount ready.
        </p>

        <h2>6. Delivery</h2>
        <ul>
            <li>We deliver to the address you give at checkout. Please write it completely and correctly, and keep your phone on, so our rider can reach you.</li>
            <li>
                A delivery charge of Rs. {{ number_format($deliveryCharge, 0) }} is added to your order.
                @if ($freeFrom > 0)
                    Delivery is <strong>free</strong> when your products add up to Rs. {{ number_format($freeFrom, 0) }} or more.
                @endif
                The delivery charge is shown before you place the order.
            </li>
            <li>Delivery times are estimates, not promises, and can be affected by traffic, weather or high demand.</li>
        </ul>

        <h2>7. Cancelling an order</h2>
        <p>
            To cancel an order, please contact us as early as possible, ideally before it is out for delivery.
            An order that is out for delivery may not be cancellable. We may cancel an order ourselves if we cannot
            fulfil it, and we will tell you.
        </p>

        <h2>8. Wrong, damaged or missing items</h2>
        <p>
            Please check your order when it arrives. If something is wrong, damaged or missing, contact us as soon as possible
            (use the <a href="{{ route('contact') }}">contact form</a> or WhatsApp) with your order number, and we will do our best
            to put it right. Because we sell food and personal care items, we may not be able to accept returns of opened items
            that are not faulty.
        </p>

        <h2>9. Reviews</h2>
        <p>
            Only customers whose order for a product has been delivered can review it. Please be honest and polite.
            We may hide or remove reviews that are abusive, false or not about the product.
        </p>

        <h2>10. Using the website</h2>
        <p>
            Please do not misuse the website: no hacking, scraping, sending harmful code or placing false orders.
            We may suspend accounts that do.
        </p>

        <h2>11. Our content</h2>
        <p>
            The design, text, logo and images of this website belong to Khan Super Store or its suppliers.
            Product names and brands belong to their owners. You may not copy our content for commercial use without our permission.
        </p>

        <h2>12. Our responsibility</h2>
        <p>
            We take care to serve you well. To the extent the law allows, we are not responsible for losses that we could not
            reasonably foresee, or for delays caused by things outside our control. Nothing in these terms limits your rights under
            the consumer laws that apply to you.
        </p>

        <h2>13. Privacy</h2>
        <p>How we handle your personal information is explained in our <a href="{{ route('privacy') }}">Privacy Policy</a>.</p>

        <h2>14. Changes and governing law</h2>
        <p>
            We may update these terms from time to time; the date at the top shows the latest version. These terms are governed
            by the laws of Pakistan.
        </p>

        <h2>15. Contact us</h2>
        <p>
            Questions? Write to <a href="mailto:{{ config('store.email') }}">{{ config('store.email') }}</a>, use our
            <a href="{{ route('contact') }}">contact form</a>, or visit us at {{ config('store.address') }}.
        </p>
    </div>
</section>
@endsection