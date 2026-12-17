@php
    $navCategories = $navCategories ?? collect();
    $freeFrom = (float) config('store.free_delivery_above');
    $phone = (string) config('store.phone');
    $phoneReal = $phone !== '' && ! str_contains($phone, 'X');
    $waReady = \App\Support\WhatsApp::isConfigured();
    $waLink = \App\Support\WhatsApp::url('Assalam o Alaikum! I would like to order from Khan Super Store.');

    $socials = [
        'facebook' => ['fa-facebook-f', 'Facebook'],
        'instagram' => ['fa-instagram', 'Instagram'],
        'tiktok' => ['fa-tiktok', 'TikTok'],
        'youtube' => ['fa-youtube', 'YouTube'],
    ];

    $trust = [
        ['fa-truck-fast', 'Home delivery', $freeFrom > 0 ? 'Free on orders of Rs. ' . number_format($freeFrom, 0) . ' or more' : 'Groceries to your door'],
        ['fa-money-bill-wave', 'Cash on Delivery', 'Pay when your order arrives'],
        ['fa-seedling', 'Quality products', 'Everyday essentials you can trust'],
        ['fa-headset', 'Friendly support', $waReady ? 'Chat with us on WhatsApp' : 'Reach us through the contact page'],
    ];
@endphp

{{-- Trust strip: real facts about the store --}}

{{-- Trust strip: real facts about the store (the homepage has its own feature strip) --}}
@unless (request()->routeIs('home'))
<section class="container kss-trust-wrap" aria-label="Why shop with us">
    <div class="kss-trust" data-reveal="slide-up">
        @foreach ($trust as [$icon, $title, $text])
            <div class="kss-trust-item">
                <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                <div>
                    <strong>{{ $title }}</strong>
                    <span>{{ $text }}</span>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endunless

<footer class="kss-footer">
    <div class="container py-5">
        <div class="row g-4 g-lg-5">

            {{-- About --}}
            <div class="col-lg-3 col-md-6" data-reveal="slide-up">
                <a class="kss-brand mb-3 text-white" href="{{ route('home') }}">
                    <span class="kss-brand-mark"><i class="fa-solid fa-basket-shopping"></i></span>
                    <span class="kss-brand-text">
                        <strong class="text-white">Khan Super Store</strong>
                        <small class="text-white-50">Grocery &amp; General Store</small>
                    </span>
                </a>
                <p class="mt-3 small">{{ config('store.description') }}</p>

                <div class="kss-social">
                    @foreach ($socials as $key => [$icon, $label])
                        @php($url = (string) config('store.social.' . $key))
                        @if ($url !== '' && $url !== '#')
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}"><i class="fa-brands {{ $icon }}"></i></a>
                        @endif
                    @endforeach
                    @if ($waReady)
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    @endif
                </div>
            </div>

            {{-- Quick links --}}
            <div class="col-lg-2 col-6" data-reveal="slide-up" data-delay="100">
                <h6 class="kss-footer-title">Quick Links</h6>
                <ul class="kss-footer-links list-unstyled">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('shop') }}">Shop</a></li>
                    <li><a href="{{ route('categories.index') }}">Categories</a></li>
                    <li><a href="{{ route('offers') }}">Offers</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            {{-- Categories --}}
            <div class="col-lg-2 col-6" data-reveal="slide-up" data-delay="200">
                <h6 class="kss-footer-title">Categories</h6>
                <ul class="kss-footer-links list-unstyled">
                    @foreach ($navCategories as $footerCategory)
                        <li><a href="{{ route('categories.show', $footerCategory->slug) }}">{{ $footerCategory->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Support --}}
            <div class="col-lg-2 col-6" data-reveal="slide-up" data-delay="300">
                <h6 class="kss-footer-title">Customer Support</h6>
                <ul class="kss-footer-links list-unstyled">
                    <li><a href="{{ route('account') }}">My Account</a></li>
                    <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                </ul>
            </div>

            {{-- Store address --}}
            <div class="col-lg-3 col-md-6" data-reveal="slide-up" data-delay="400">
                <h6 class="kss-footer-title">Store Address</h6>
                <ul class="kss-footer-contact list-unstyled">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span><strong class="text-white">Khan Super Store</strong><br>{{ config('store.address') }}</span>
                    </li>
                    @if ($phoneReal)
                        <li>
                            <i class="fa-solid fa-phone"></i>
                            <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
                        </li>
                    @endif
                    @if ($waReady)
                        <li>
                            <i class="fa-brands fa-whatsapp"></i>
                            <a href="{{ $waLink }}" target="_blank" rel="noopener">+{{ \App\Support\WhatsApp::number() }}</a>
                        </li>
                    @endif
                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        <a href="mailto:{{ config('store.email') }}" class="text-break">{{ config('store.email') }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="kss-footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 py-3">
            <span>&copy; 2026 Khan Super Store. All Rights Reserved.</span>
            <span class="kss-footer-legal">
                <span class="kss-footer-pay"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span>
                <a href="{{ route('privacy') }}">Privacy</a>
                <a href="{{ route('terms') }}">Terms</a>
            </span>
        </div>
    </div>
</footer>