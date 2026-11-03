@extends('layouts.app')

@section('title', 'Contact Us | Khan Super Store')
@section('meta_description', 'Contact Khan Super Store, Sector 6, Musharaf Colony, Hawksbay Road, Karachi. Send us a message or chat with us on WhatsApp.')

@push('head')
    <link href="{{ asset('css/pages.css') }}?v={{ @filemtime(public_path('css/pages.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $phone = (string) config('store.phone');
    $phoneReal = $phone !== '' && ! str_contains($phone, 'X');
    $whatsappReady = \App\Support\WhatsApp::isConfigured();
    $mapsLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode(config('store.address'));
@endphp

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'Contact' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">Contact Us</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">Questions about an order or a product? We are happy to help.</p>
    </div>
</section>

<section class="pg-section">
    <div class="container">
        <div class="row g-4 g-lg-5">

            {{-- ============ Store information ============ --}}
            <div class="col-lg-5" data-reveal="slide-right">
                <h2 class="h4 mb-1">Khan Super Store</h2>
                <p class="text-muted mb-4">Visit us, call us or send a message.</p>

                <div class="d-grid gap-3 mb-4">
                    <div class="kss-card contact-card">
                        <span class="contact-icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div>
                            <h3>Address</h3>
                            <p><strong>Khan Super Store</strong><br>{{ config('store.address') }}</p>
                        </div>
                    </div>

                    @if ($phoneReal)
                        <div class="kss-card contact-card">
                            <span class="contact-icon"><i class="fa-solid fa-phone"></i></span>
                            <div>
                                <h3>Phone</h3>
                                <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
                            </div>
                        </div>
                    @endif

                    @if ($whatsappReady)
                        <div class="kss-card contact-card">
                            <span class="contact-icon" style="background:#e6f9ee;color:#25d366;"><i class="fa-brands fa-whatsapp"></i></span>
                            <div>
                                <h3>WhatsApp</h3>
                                <a href="{{ \App\Support\WhatsApp::url('Assalam o Alaikum! I have a question about Khan Super Store.') }}" target="_blank" rel="noopener">+{{ \App\Support\WhatsApp::number() }}</a>
                            </div>
                        </div>
                    @endif

                    <div class="kss-card contact-card">
                        <span class="contact-icon"><i class="fa-solid fa-envelope"></i></span>
                        <div>
                            <h3>Email</h3>
                            <a href="mailto:{{ config('store.email') }}" class="text-break">{{ config('store.email') }}</a>
                        </div>
                    </div>
                </div>

                {{-- Google Maps: a placeholder that loads the real map only when it is clicked --}}
                <div class="maps-box" id="mapsBox" data-query="{{ config('store.address') }}">
                    <div class="maps-placeholder">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <strong>Khan Super Store</strong>
                        <span class="small text-muted">{{ config('store.address') }}</span>
                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-1">
                            <button type="button" class="btn btn-kss btn-sm" id="loadMap"><i class="fa-solid fa-map"></i> Show map</button>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener" class="btn btn-kss-outline btn-sm">Open in Google Maps</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ Contact form ============ --}}
            <div class="col-lg-7" data-reveal="slide-left">
                <div class="kss-card p-4 p-lg-5">
                    <h2 class="h4 mb-1">Send us a message</h2>
                    <p class="text-muted mb-4">We read every message and reply as soon as we can.</p>

                    @if (session('success'))
                        <div class="alert alert-success d-flex gap-2" role="alert">
                            <i class="fa-solid fa-circle-check mt-1"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf

                        {{-- Trap for bots: hidden from people --}}
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Leave this field empty</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Your name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user?->name) }}" maxlength="255"
                                       class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}" maxlength="255"
                                       class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">Phone <span class="text-muted fw-normal">(optional)</span></label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone', $user?->phone) }}" maxlength="20"
                                       class="form-control @error('phone') is-invalid @enderror" placeholder="0300 1234567" autocomplete="tel" inputmode="tel">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                                <select id="subject" name="subject" class="form-select @error('subject') is-invalid @enderror" required>
                                    <option value="">Choose a subject</option>
                                    @foreach ($subjects as $option)
                                        <option value="{{ $option }}" @selected(old('subject') === $option)>{{ $option }}</option>
                                    @endforeach
                                </select>
                                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                                <textarea id="message" name="message" rows="6" maxlength="3000"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="How can we help you? If it is about an order, please write the order number." required>{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-kss btn-lg mt-4"><i class="fa-solid fa-paper-plane"></i> Send message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Load the real Google map only when the visitor asks for it
    document.getElementById('loadMap')?.addEventListener('click', () => {
        const box = document.getElementById('mapsBox');
        const frame = document.createElement('iframe');

        frame.src = 'https://www.google.com/maps?q=' + encodeURIComponent(box.dataset.query) + '&output=embed';
        frame.title = 'Khan Super Store on Google Maps';
        frame.loading = 'lazy';
        frame.referrerPolicy = 'no-referrer-when-downgrade';

        box.innerHTML = '';
        box.appendChild(frame);
    });
</script>
@endpush