@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, nofollow">
    <link href="{{ asset('css/order.css') }}?v={{ @filemtime(public_path('css/order.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $flow = \App\Models\Order::FLOW;
    $cancelled = $order->status === \App\Models\Order::STATUS_CANCELLED;
    $completed = $order->status === \App\Models\Order::STATUS_COMPLETED;
    $currentIndex = array_search($order->status, $flow, true);

    $icons = [
        'pending' => 'fa-clock',
        'confirmed' => 'fa-thumbs-up',
        'preparing' => 'fa-basket-shopping',
        'out_for_delivery' => 'fa-truck-fast',
        'completed' => 'fa-house-circle-check',
    ];

    $messages = [
        'pending' => 'We have received your order and will confirm it shortly.',
        'confirmed' => 'Your order is confirmed. We will start preparing it soon.',
        'preparing' => 'We are packing your items right now.',
        'out_for_delivery' => 'Your order is on its way to you.',
        'completed' => 'Your order has been delivered. Thank you for shopping with Khan Super Store!',
        'cancelled' => 'This order was cancelled. If you have any questions, please contact us on WhatsApp.',
    ];
@endphp

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => [
            'Home' => route('home'),
            'My Orders' => route('orders.index'),
            $order->order_number => null,
        ]])

        <div class="d-flex flex-wrap align-items-center gap-3" data-reveal="slide-up">
            <h1 class="h2 fw-bold mb-0">Order {{ $order->order_number }}</h1>
            <span class="badge text-bg-{{ $order->status_color }} fs-6">{{ $order->status_label }}</span>
        </div>
        <p class="mb-0 mt-2 text-white-50" data-reveal="slide-up" data-delay="120">
            Placed on {{ $order->created_at->format('d M Y, h:i A') }}
            &middot; Last updated {{ $order->updated_at->diffForHumans() }}
        </p>
    </div>
</section>

<section class="container py-4 pb-5">
    <div class="order-success">

        {{-- ============ Status ============ --}}
        <div class="kss-card ord-card" data-reveal="slide-up">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
                <div>
                    <h2 class="h5 mb-1">Order status</h2>
                    <p class="text-muted mb-0">{{ $messages[$order->status] ?? '' }}</p>
                </div>
            </div>

            @if ($cancelled)
                <div class="order-cancelled">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <div>
                        <strong>Order cancelled</strong>
                        <div class="small">This order will not be delivered.</div>
                    </div>
                </div>
            @else
                <ol class="status-track">
                    @foreach ($flow as $i => $step)
                        @php
                            $state = $completed || $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'current' : 'todo');
                        @endphp
                        <li class="{{ $state }}">
                            <span class="dot">
                                @if ($state === 'done')
                                    <i class="fa-solid fa-check"></i>
                                @else
                                    <i class="fa-solid {{ $icons[$step] }}"></i>
                                @endif
                            </span>
                            <span class="label">{{ \App\Models\Order::STATUSES[$step] }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        <div class="row g-4">

            {{-- ============ Items ============ --}}
            <div class="col-lg-7">
                <div class="kss-card ord-card h-100" data-reveal="slide-up">
                    <h2 class="h5 mb-3">Ordered items</h2>

                    <ul class="ord-items list-unstyled mb-0">
                        @foreach ($order->items as $item)
                            @php
                                $link = $item->product && $item->product->is_active ? route('products.show', $item->product->slug) : null;
                            @endphp
                            <li class="ord-item">
                                <span class="ord-item-media">
                                    <x-media :src="$item->product_image ? $item->image_url : null" :alt="$item->product_name" emoji="🛒" />
                                </span>
                                <span class="ord-item-info">
                                    @if ($link)
                                        <a href="{{ $link }}" class="ord-item-name">{{ $item->product_name }}</a>
                                    @else
                                        <span class="ord-item-name">{{ $item->product_name }}</span>
                                    @endif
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

            {{-- ============ Delivery + payment ============ --}}
            <div class="col-lg-5">
                <div class="kss-card ord-card h-100" data-reveal="slide-up" data-delay="100">
                    <h2 class="h5 mb-3">Delivery details</h2>

                    <ul class="ord-details list-unstyled mb-3">
                        <li><i class="fa-solid fa-user"></i><span>{{ $order->customer_name }}</span></li>
                        <li><i class="fa-solid fa-phone"></i><span>{{ $order->phone }}</span></li>
                        <li><i class="fa-solid fa-envelope"></i><span class="text-break">{{ $order->email }}</span></li>
                        <li><i class="fa-solid fa-location-dot"></i><span>{{ $order->address }}, {{ $order->area }}, {{ $order->city }}</span></li>
                        @if ($order->notes)
                            <li><i class="fa-solid fa-note-sticky"></i><span>{{ $order->notes }}</span></li>
                        @endif
                    </ul>

                    <h2 class="h6 mb-2">Payment</h2>
                    <div class="co-pay mb-3">
                        <span class="co-pay-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                        <div>
                            <strong>Cash on Delivery</strong>
                            <div class="small text-muted">Pay {{ $order->formatted_total }} when your order arrives.</div>
                        </div>
                    </div>

                    <div class="co-store">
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
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4 no-print" data-reveal="slide-up">
            <a href="{{ route('orders.index') }}" class="btn btn-kss-outline btn-lg"><i class="fa-solid fa-arrow-left"></i> All Orders</a>
            <button type="button" class="btn btn-kss-outline btn-lg" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
            <a href="{{ $order->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-lg order-wa"><i class="fa-brands fa-whatsapp"></i> Order on WhatsApp</a>
        </div>
    </div>
</section>
@endsection