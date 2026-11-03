@php
    $navCategories = $navCategories ?? collect();

    $waLink = 'https://wa.me/' . config('store.whatsapp') . '?text=' .
        rawurlencode('Assalam o Alaikum! I would like to order from Khan Super Store.');
@endphp

<footer class="kss-footer">

    <div class="container py-5">

        <div class="row g-4 g-lg-5">

            {{-- About --}}
            <div class="col-lg-3 col-md-6"
                 data-reveal="slide-up">

                <a class="kss-brand mb-3 text-white"
                   href="{{ route('home') }}">

                    <span class="kss-brand-mark">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </span>

                    <span class="kss-brand-text">

                        <strong class="text-white">
                            Khan Super Store
                        </strong>

                        <small class="text-white-50">
                            Grocery &amp; General Store
                        </small>

                    </span>

                </a>

                <p class="mt-3 small">
                    {{ config('store.description') }}
                </p>

                {{-- Social --}}
                <div class="kss-social">

                    <a href="{{ config('store.social.facebook') }}"
                       target="_blank"
                       rel="noopener"
                       aria-label="Facebook">

                        <i class="fa-brands fa-facebook-f"></i>

                    </a>

                    <a href="{{ config('store.social.instagram') }}"
                       target="_blank"
                       rel="noopener"
                       aria-label="Instagram">

                        <i class="fa-brands fa-instagram"></i>

                    </a>

                    <a href="{{ config('store.social.tiktok') }}"
                       target="_blank"
                       rel="noopener"
                       aria-label="TikTok">

                        <i class="fa-brands fa-tiktok"></i>

                    </a>

                    <a href="{{ config('store.social.youtube') }}"
                       target="_blank"
                       rel="noopener"
                       aria-label="YouTube">

                        <i class="fa-brands fa-youtube"></i>

                    </a>

                    <a href="{{ $waLink }}"
                       target="_blank"
                       rel="noopener"
                       aria-label="WhatsApp">

                        <i class="fa-brands fa-whatsapp"></i>

                    </a>

                </div>

            </div>

            {{-- Quick Links --}}
            <div class="col-lg-2 col-6"
                 data-reveal="slide-up"
                 data-delay="100">

                <h6 class="kss-footer-title">
                    Quick Links
                </h6>

                <ul class="kss-footer-links list-unstyled">

                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li>
                        <a href="{{ route('shop') }}">Shop</a>
                    </li>

                    <li>
                        <a href="{{ route('categories.index') }}">
                            Categories
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('offers') }}">Offers</a>
                    </li>

                    <li>
                        <a href="{{ route('about') }}">About</a>
                    </li>

                    <li>
                        <a href="{{ route('contact') }}">Contact</a>
                    </li>

                </ul>

            </div>

            {{-- Categories --}}
            <div class="col-lg-2 col-6"
                 data-reveal="slide-up"
                 data-delay="200">

                <h6 class="kss-footer-title">
                    Categories
                </h6>

                <ul class="kss-footer-links list-unstyled">

                    @foreach ($navCategories as $footerCategory)

                        <li>

                            <a href="{{ route('categories.show', $footerCategory->slug) }}">

                                {{ $footerCategory->name }}

                            </a>

                        </li>

                    @endforeach

                </ul>

            </div>

            {{-- Customer Support --}}
            <div class="col-lg-2 col-6"
                 data-reveal="slide-up"
                 data-delay="300">

                <h6 class="kss-footer-title">
                    Customer Support
                </h6>

                <ul class="kss-footer-links list-unstyled">

                    <li>
                        <a href="{{ route('account') }}">
                            My Account
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('orders.index') }}">
                            My Orders
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('contact') }}">
                            Contact Us
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('privacy') }}">
                            Privacy Policy
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('terms') }}">
                            Terms &amp; Conditions
                        </a>
                    </li>

                </ul>

            </div>

            {{-- Store Address --}}
            <div class="col-lg-3 col-md-6"
                 data-reveal="slide-up"
                 data-delay="400">

                <h6 class="kss-footer-title">
                    Store Address
                </h6>

                <ul class="kss-footer-contact list-unstyled">

                    <li>

                        <i class="fa-solid fa-location-dot"></i>

                        <span>

                            <strong class="text-white">
                                Khan Super Store
                            </strong>

                            <br>

                            {{ config('store.address') }}

                        </span>

                    </li>

                    <li>

                        <i class="fa-solid fa-phone"></i>

                        <a href="tel:{{ preg_replace('/\s+/', '', config('store.phone')) }}">

                            {{ config('store.phone') }}

                        </a>

                    </li>

                    <li>

                        <i class="fa-brands fa-whatsapp"></i>

                        <a href="{{ $waLink }}"
                           target="_blank"
                           rel="noopener">

                            +{{ config('store.whatsapp') }}

                        </a>

                    </li>

                    <li>

                        <i class="fa-solid fa-envelope"></i>

                        <a href="mailto:{{ config('store.email') }}">

                            {{ config('store.email') }}

                        </a>

                    </li>

                </ul>

            </div>

        </div>

    </div>

    {{-- Footer Bottom --}}
    <div class="kss-footer-bottom">

        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 py-3">

            <span>
                © 2026 Khan Super Store. All Rights Reserved.
            </span>

            <span class="small">

                <i class="fa-solid fa-money-bill-wave me-2"></i>

                Cash on Delivery available

            </span>

        </div>

    </div>

</footer>