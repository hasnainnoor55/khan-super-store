@extends('layouts.app')

@section('title', 'Privacy Policy | Khan Super Store')
@section('meta_description', 'How Khan Super Store collects, uses and protects your personal information when you shop online.')

@push('head')
    <link href="{{ asset('css/pages.css') }}?v={{ @filemtime(public_path('css/pages.css')) }}" rel="stylesheet">
@endpush

@section('content')
<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Privacy Policy' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">Privacy Policy</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">How we look after your information.</p>
    </div>
</section>

<section class="container py-5">
    <div class="kss-card legal-card legal mx-auto" style="max-width: 860px;" data-reveal="slide-up">
        <span class="legal-updated">Last updated: October 2026</span>

        <h2 class="mt-4">1. Who we are</h2>
        <p>
            Khan Super Store ("we", "us") is an online grocery and general store at
            {{ config('store.address') }}. This policy explains what personal information we collect when you use our
            website and how we use and protect it.
        </p>

        <h2>2. Information we collect</h2>
        <ul>
            <li><strong>Account details:</strong> your name, email address, phone number and password (stored only in a scrambled, hashed form that we cannot read).</li>
            <li><strong>Delivery details:</strong> your address, area and city, and any notes you add to an order.</li>
            <li><strong>Order information:</strong> the products you order, their prices and the status of each order.</li>
            <li><strong>Messages:</strong> what you write to us through the contact form, email or WhatsApp.</li>
            <li><strong>Product reviews and wishlist:</strong> the reviews you write and the products you save.</li>
            <li><strong>Technical data:</strong> cookies needed to keep you logged in and remember your cart (see section 7).</li>
        </ul>
        <p>We pay by <strong>Cash on Delivery</strong>, so we never ask for or store your card or bank details on this website.</p>

        <h2>3. How we use your information</h2>
        <ul>
            <li>To process, prepare and deliver your orders and to contact you about them.</li>
            <li>To send you order emails, such as the confirmation of your order.</li>
            <li>To answer your questions and messages.</li>
            <li>To keep your account and our website secure and to prevent misuse.</li>
            <li>To understand which products people like, so we can improve our shop.</li>
        </ul>

        <h2>4. Who can see your information</h2>
        <p>
            We do not sell your personal information. It is seen only by our team and by people who help us serve you,
            such as delivery staff (your name, phone number and address), our email and hosting providers, and
            WhatsApp if you choose to contact us or order through it. We may share information if the law requires it.
            Your name on a product review is shown only as a first name and a last initial.
        </p>

        <h2>5. WhatsApp</h2>
        <p>
            If you tap "Order on WhatsApp" or message us there, WhatsApp opens with your message ready. What you send is
            handled by WhatsApp under its own privacy policy. We may reply to you on WhatsApp using the number you gave us.
        </p>

        <h2>6. How we protect your information</h2>
        <p>
            Passwords are hashed, forms are protected against forged requests, the admin area is only for authorised staff,
            and we limit who can see order details. No website can promise perfect security, but we take reasonable care.
        </p>

        <h2>7. Cookies</h2>
        <p>
            We use only the cookies the website needs to work: a session cookie that remembers your cart and keeps you
            logged in, a security cookie that protects forms, and, if you tick "Remember me", a cookie that keeps you logged in
            on that device. You can delete cookies in your browser, but your cart and login will then be forgotten.
        </p>

        <h2>8. How long we keep information</h2>
        <p>
            We keep your account and order history for as long as your account exists and as long as we need it for
            our records. You can ask us to delete your account and information at any time.
        </p>

        <h2>9. Your choices</h2>
        <p>
            You can see and change your name, phone and address in <em>My Account</em>. You can ask us to correct or delete
            your information, or stop emails from us, by contacting us. We will reply as soon as we can.
        </p>

        <h2>10. Children</h2>
        <p>Our website is meant for adults. We do not knowingly collect information from children.</p>

        <h2>11. Changes to this policy</h2>
        <p>We may update this policy from time to time. The date at the top shows when it was last changed.</p>

        <h2>12. Contact us</h2>
        <p>
            Questions about this policy? Write to us at <a href="mailto:{{ config('store.email') }}">{{ config('store.email') }}</a>,
            use our <a href="{{ route('contact') }}">contact form</a>, or visit us at {{ config('store.address') }}.
        </p>
    </div>
</section>
@endsection