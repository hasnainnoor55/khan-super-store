@extends('layouts.app')

@section('title', 'My Orders | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, nofollow">
    <link href="{{ asset('css/order.css') }}?v={{ @filemtime(public_path('css/order.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $totalOrders = $counts->sum();
@endphp

<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => ['Home' => route('home'), 'My Account' => route('account'), 'My Orders' => null]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">My Orders</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            @if ($totalOrders > 0)
                You have placed {{ $totalOrders }} {{ \Illuminate\Support\Str::plural('order', $totalOrders) }}.
            @else
                Track your orders here once you place one.
            @endif
        </p>
    </div>
</section>

<section class="container py-4 pb-5">

    @if ($totalOrders === 0)

        <div class="kss-card p-5 text-center mx-auto" style="max-width: 640px;" data-reveal="zoom-in">
            <div class="display-1 mb-2">📦</div>
            <h2 class="h3 mb-2">No orders yet</h2>
            <p class="text-muted mb-4">When you place an order, you can track it here from Pending all the way to delivery.</p>
            <a href="{{ route('shop') }}" class="btn btn-kss btn-lg">Start Shopping</a>
        </div>

    @else

        {{-- Status filter --}}
        <div class="cat-chips" aria-label="Filter orders by status">
            <a href="{{ route('orders.index') }}" class="cat-chip {{ $status === null ? 'active' : '' }}">All ({{ $totalOrders }})</a>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <a href="{{ route('orders.index', ['status' => $key]) }}" class="cat-chip {{ $status === $key ? 'active' : '' }}">
                    {{ $label }} ({{ $counts[$key] ?? 0 }})
                </a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <div class="kss-card p-5 text-center mt-4" data-reveal="zoom-in">
                <i class="fa-solid fa-filter fs-1 text-muted mb-3"></i>
                <h4>No {{ strtolower(\App\Models\Order::STATUSES[$status] ?? '') }} orders</h4>
                <p class="text-muted mb-3">You do not have any orders with this status.</p>
                <a href="{{ route('orders.index') }}" class="btn btn-kss">Show all orders</a>
            </div>
        @else
            <div class="mt-4">
                @foreach ($orders as $order)
                    <article class="order-row kss-card" data-reveal="slide-up" data-delay="{{ ($loop->index % 4) * 70 }}">

                        <div class="order-row-head">
                            <div>
                                <span class="order-row-label">Order</span>
                                <a href="{{ route('orders.show', $order->order_number) }}" class="order-row-number">{{ $order->order_number }}</a>
                            </div>
                            <span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                        </div>

                        <div class="order-row-body">
                            <div class="order-thumbs">
                                @foreach ($order->items->take(4) as $item)
                                    <span class="order-thumb" title="{{ $item->product_name }}">
                                        <x-media :src="$item->product_image ? $item->image_url : null" :alt="$item->product_name" emoji="🛒" />
                                    </span>
                                @endforeach
                                @if ($order->items->count() > 4)
                                    <span class="order-thumb order-thumb-more">+{{ $order->items->count() - 4 }}</span>
                                @endif
                            </div>

                            <div class="order-row-info">
                                <span><i class="fa-regular fa-calendar"></i> {{ $order->created_at->format('d M Y, h:i A') }}</span>
                                <span><i class="fa-solid fa-basket-shopping"></i> {{ $order->items->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $order->items->sum('quantity')) }}</span>
                            </div>

                            <div class="order-row-total">
                                <span>Total</span>
                                <strong>{{ $order->formatted_total }}</strong>
                            </div>

                            <a href="{{ route('orders.show', $order->order_number) }}" class="btn btn-kss btn-sm">View Details</a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($orders->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif

    @endif
</section>
@endsection