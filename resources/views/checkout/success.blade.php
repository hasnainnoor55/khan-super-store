@extends('layouts.app')

@section('title', 'Order Placed | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, nofollow">
    <link href="{{ asset('css/order.css') }}?v={{ @filemtime(public_path('css/order.css')) }}" rel="stylesheet">
@endpush

@push('late')
    <link href="{{ asset('css/flow.css') }}?v={{ @filemtime(public_path('css/flow.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $waReady = \App\Support\WhatsApp::isConfigured();
    $confettiColors = ['#0f6b46', '#a6d936', '#e8a317', '#1f2421', '#5c7f12'];
@endphp

<section class="container py-5">
    <div class="order-success">

        {{-- ============ Success banner ============ --}}
        <div class="success-hero" data-reveal="zoom-in">
            <div class="confetti" aria-hidden="true">
                @for ($i = 0; $i < 12; $i++)
                    <i style="--x: {{ ($i * 8 + 4) % 100 }}%; --d: {{ 2.4 + ($i % 5) * 0.35 }}s; --delay: {{ ($i % 6) * 0.14 }}s; --c: {{ $confettiColors[$i % 5] }}"></i>
                @endfor
            </div>

            <div class="success-check" aria-hidden="true">
                <svg viewBox="0 0 52 52">
                    <circle class="sc-circle" cx="26" cy="26" r="24" fill="none"/>
                    <path class="sc-tick" fill="none" d="M14 27l8 8 16-17"/>
                </svg>
            </div>

            <h1>Order Placed Successfully! 🎉</h1>
            <p class="text-muted mb-4">
                Thank you, {{ \Illuminate\Support\Str::before($order->customer_name, ' ') }}! We have received your order
                and will contact you shortly to confirm it.
            </p>

            <div class="order-number-box">
                <span>Order Number</span>
                <strong id="orderNumber">{{ $order->order_number }}</strong>
                <button type="button" class="order-copy" id="copyOrder" aria-label="Copy order number"><i class="fa-regular fa-copy"></i></button>
            </div>
        </div>

        {{-- ============ What happens next ============ --}}
        <div class="kss-card ord-card" data-reveal="slide-up">
            <h2 class="h6 mb-3">What happens next</h2>
            <ol class="next-steps list-unstyled mb-0">
                <li><span class="next-dot">1</span><div><strong>We confirm your order</strong><span>Our team may call or message you on {{ $order->phone }}.</span></div></li>
                <li><span class="next-dot">2</span><div><strong>We prepare and send it</strong><span>You can follow every step in My Orders.</span></div></li>
                <li><span class="next-dot">3</span><div><strong>Pay on delivery</strong><span>Keep {{ $order->formatted_total }} ready in cash.</span></div></li>
            </ol>
        </div>

        {{-- ============ Details ============ --}}
        <div class="kss-card ord-card mt-4" data-reveal="slide-up">
            <div class="row g-3 order-meta">
                <div class="col-6 col-md-3"><span>Customer</span><strong>{{ $order->customer_name }}</strong></div>
                <div class="col-6 col-md-3"><span>Date</span><strong>{{ $order->created_at->format('d M Y, h:i A') }}</strong></div>
                <div class="col-6 col-md-3"><span>Payment</span><strong>Cash on Delivery</strong></div>
                <div class="col-6 col-md-3">
                    <span>Status</span>
                    <span class="badge text-bg-{{ $order->status_color }} fs-6">{{ $order->status_label }}</span>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-0">
            <div class="col-lg-7">
                <div class="kss-card ord-card h-100" data-reveal="slide-up">
                    <h2 class="h5 mb-3">Your items</h2>

                    <ul class="ord-items list-unstyled mb-0">
                        @foreach ($order->items as $item)
                            <li class="ord-item">
                                <span class="ord-item-media">
                                    <x-media :src="$item->product_image ? $item->image_url : null"
                                             :alt="$item->product_name"
                                             emoji="🛒" />
                                </span>
                                <span class="ord-item-info">
                                    <span class="ord-item-name">{{ $item->product_name }}</span>
                                    <span class="ord-item-meta">{{ $item->quantity }} &times; {{ $item->formatted_price }}</span>
                                </span>
                                <strong>{{ $item->formatted_subtotal }}</strong>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="cart-totals mt-3 mb-0">
                        <div><dt>Subtotal</dt><dd>{{ $order->formatted_subtotal }}</dd></div>
                        <div><dt>Delivery charges</dt><dd>{{ $order->formatted_delivery_charge }}</dd></div>
                        <div class="cart-grand"><dt>Grand Total</dt><dd>{{ $order->formatted_total }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="kss-card ord-card h-100" data-reveal="slide-up" data-delay="100">
                    <h2 class="h5 mb-3">Delivery details</h2>

                    <ul class="ord-details list-unstyled mb-0">
                        <li><i class="fa-solid fa-user"></i><span>{{ $order->customer_name }}</span></li>
                        <li><i class="fa-solid fa-phone"></i><span>{{ $order->phone }}</span></li>
                        <li><i class="fa-solid fa-envelope"></i><span class="text-break">{{ $order->email }}</span></li>
                        <li><i class="fa-solid fa-location-dot"></i><span>{{ $order->address }}, {{ $order->area }}, {{ $order->city }}</span></li>
                        @if ($order->notes)
                            <li><i class="fa-solid fa-note-sticky"></i><span>{{ $order->notes }}</span></li>
                        @endif
                    </ul>

                    <div class="co-store mt-4">
                        <i class="fa-solid fa-store"></i>
                        <div>
                            <strong>Khan Super Store</strong><br>
                            {{ config('store.address') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ Buttons ============ --}}
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4" data-reveal="slide-up">
            <a href="{{ route('orders.show', $order) }}" class="btn btn-kss btn-lg"><i class="fa-solid fa-box-open"></i> View My Order</a>
            <a href="{{ route('shop') }}" class="btn btn-kss-outline btn-lg"><i class="fa-solid fa-basket-shopping"></i> Continue Shopping</a>
            @if ($waReady)
                <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-lg order-wa"><i class="fa-brands fa-whatsapp"></i> Order on WhatsApp</a>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('copyOrder').addEventListener('click', async () => {
        const number = document.getElementById('orderNumber').textContent.trim();
        try {
            await navigator.clipboard.writeText(number);
            KSS.toast('Order number copied: ' + number, 'success');
        } catch (e) {
            KSS.toast('Order number: ' + number, 'info');
        }
    });
</script>
@endpush