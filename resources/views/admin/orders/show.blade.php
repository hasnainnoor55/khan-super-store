@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' | Admin')
@section('page_title', 'Order details')

@push('head')
    <link href="{{ asset('css/order.css') }}?v={{ @filemtime(public_path('css/order.css')) }}" rel="stylesheet">
@endpush

@section('content')
@php
    $flow = \App\Models\Order::FLOW;
    $cancelled = $order->status === \App\Models\Order::STATUS_CANCELLED;
    $completed = $order->status === \App\Models\Order::STATUS_COMPLETED;
    $currentIndex = array_search($order->status, $flow, true);

    $next = $order->nextStatus();
    $forward = $order->forwardStatuses();

    $icons = [
        'pending' => 'fa-clock',
        'confirmed' => 'fa-thumbs-up',
        'preparing' => 'fa-basket-shopping',
        'out_for_delivery' => 'fa-truck-fast',
        'completed' => 'fa-house-circle-check',
    ];

    // Text on the "next step" button
    $nextLabels = [
        'confirmed' => 'Confirm Order',
        'preparing' => 'Start Preparing',
        'out_for_delivery' => 'Send Out for Delivery',
        'completed' => 'Mark as Completed',
    ];

    $has = fn ($name) => \Illuminate\Support\Facades\Route::has($name);
@endphp

{{-- ============ Header ============ --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 no-print">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-kss-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> All orders</a>

    <div class="d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-kss-outline btn-sm" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
        @if ($whatsapp = $order->customerWhatsappUrl())
            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-sm order-wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp customer</a>
        @endif
    </div>
</div>

<div class="admin-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h2 class="h4 mb-0">{{ $order->order_number }}</h2>
                <span class="badge text-bg-{{ $order->status_color }} fs-6">{{ $order->status_label }}</span>
            </div>
            <p class="text-muted mb-0 mt-1">
                Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                &middot; Last updated {{ $order->updated_at->diffForHumans() }}
            </p>
        </div>
        <div class="text-end">
            <span class="admin-card-sub d-block">Grand Total</span>
            <strong class="fs-3 font-heading">{{ $order->formatted_total }}</strong>
        </div>
    </div>

    {{-- Progress --}}
    <div class="mt-4">
        @if ($cancelled)
            <div class="order-cancelled">
                <i class="fa-solid fa-circle-xmark"></i>
                <div><strong>Order cancelled</strong><div class="small">The stock of this order was returned to the shop.</div></div>
            </div>
        @else
            <ol class="status-track">
                @foreach ($flow as $i => $step)
                    @php
                        $state = $completed || $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'current' : 'todo');
                    @endphp
                    <li class="{{ $state }}">
                        <span class="dot">
                            @if ($state === 'done') <i class="fa-solid fa-check"></i> @else <i class="fa-solid {{ $icons[$step] }}"></i> @endif
                        </span>
                        <span class="label">{{ \App\Models\Order::STATUSES[$step] }}</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</div>

<div class="row g-3 g-lg-4">

    {{-- ============ Left: items ============ --}}
    <div class="col-xl-8">
        <div class="admin-card">
            <div class="admin-card-head">
                <h3 class="admin-card-title">Ordered products</h3>
                <span class="admin-card-sub">{{ $order->items->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $order->items->sum('quantity')) }}</span>
            </div>

            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Image</th>
                            <th>Product</th>
                            <th class="text-end">Price</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            @php
                                $product = $item->product;
                            @endphp
                            <tr>
                                <td>
                                    <span class="admin-thumb">
                                        <x-media :src="$item->product_image ? $item->image_url : null" :alt="$item->product_name" emoji="🛒" />
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                    @if ($product)
                                        <a href="{{ $has('admin.products.edit') ? route('admin.products.edit', $product->id) : route('products.show', $product->slug) }}" class="small" @if (! $has('admin.products.edit')) target="_blank" rel="noopener" @endif>View product</a>
                                    @else
                                        <span class="small text-muted">Product no longer in the shop</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">{{ $item->formatted_price }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end fw-semibold text-nowrap">{{ $item->formatted_subtotal }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <dl class="cart-totals mt-3 mb-0 ms-auto" style="max-width: 360px;">
                <div><dt>Subtotal</dt><dd>{{ $order->formatted_subtotal }}</dd></div>
                <div><dt>Delivery charges</dt><dd>{{ $order->formatted_delivery_charge }}</dd></div>
                <div class="cart-grand"><dt>Grand Total</dt><dd>{{ $order->formatted_total }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- ============ Right: status, customer ============ --}}
    <div class="col-xl-4">

        {{-- Update status --}}
        <div class="admin-card mb-3 mb-lg-4 no-print">
            <div class="admin-card-head">
                <h3 class="admin-card-title">Update status</h3>
            </div>

            @if ($order->isFinal())
                <div class="alert alert-secondary mb-0">
                    <i class="fa-solid fa-lock me-1"></i>
                    This order is <strong>{{ strtolower($order->status_label) }}</strong> and can no longer be changed.
                </div>
            @else
                {{-- Next step --}}
                @if ($next)
                    <form method="POST" action="{{ route('admin.orders.status', $order->order_number) }}" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button type="submit" class="btn btn-kss w-100">
                            <i class="fa-solid fa-circle-arrow-right"></i> {{ $nextLabels[$next] }}
                        </button>
                    </form>
                @endif

                {{-- Jump to a later step --}}
                @if (count($forward) > 1)
                    <form method="POST" action="{{ route('admin.orders.status', $order->order_number) }}" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <label for="statusSelect" class="form-label small fw-semibold mb-1">Or move to another step</label>
                        <div class="input-group">
                            <select name="status" id="statusSelect" class="form-select">
                                @foreach ($forward as $step)
                                    <option value="{{ $step }}">{{ \App\Models\Order::STATUSES[$step] }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-kss-outline">Update</button>
                        </div>
                    </form>
                @endif

                <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#cancelModal">
                    <i class="fa-solid fa-ban"></i> Cancel order
                </button>
                <p class="small text-muted mt-2 mb-0">The customer sees every change in <em>My Orders</em> straight away.</p>
            @endif
        </div>

        {{-- Customer --}}
        <div class="admin-card mb-3 mb-lg-4">
            <div class="admin-card-head">
                <h3 class="admin-card-title">Customer</h3>
            </div>

            <ul class="ord-details list-unstyled mb-0">
                <li><i class="fa-solid fa-user"></i><span>{{ $order->customer_name }}</span></li>
                <li><i class="fa-solid fa-phone"></i><a href="tel:{{ preg_replace('/\s+/', '', $order->phone) }}">{{ $order->phone }}</a></li>
                <li><i class="fa-solid fa-envelope"></i><a href="mailto:{{ $order->email }}" class="text-break">{{ $order->email }}</a></li>
                <li>
                    <i class="fa-solid fa-id-card"></i>
                    <span class="small">
                        @if ($order->user)
                            Registered customer ({{ $order->user->email }})
                        @else
                            Guest / account deleted
                        @endif
                    </span>
                </li>
            </ul>
        </div>

        {{-- Delivery --}}
        <div class="admin-card mb-3 mb-lg-4">
            <div class="admin-card-head">
                <h3 class="admin-card-title">Delivery address</h3>
            </div>

            <ul class="ord-details list-unstyled mb-0">
                <li><i class="fa-solid fa-location-dot"></i><span>{{ $order->address }}</span></li>
                <li><i class="fa-solid fa-map"></i><span>{{ $order->area }}, {{ $order->city }}</span></li>
                @if ($order->notes)
                    <li><i class="fa-solid fa-note-sticky"></i><span><strong>Notes:</strong> {{ $order->notes }}</span></li>
                @endif
            </ul>
        </div>

        {{-- Payment --}}
        <div class="admin-card">
            <div class="admin-card-head">
                <h3 class="admin-card-title">Payment</h3>
            </div>
            <div class="co-pay">
                <span class="co-pay-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                <div>
                    <strong>Cash on Delivery</strong>
                    <div class="small text-muted">Collect {{ $order->formatted_total }} on delivery.</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============ Cancel confirmation ============ --}}
@unless ($order->isFinal())
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px;">
                <form method="POST" action="{{ route('admin.orders.status', $order->order_number) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">

                    <div class="modal-body p-4 text-center">
                        <div class="display-4 mb-2">⚠️</div>
                        <h2 class="h5" id="cancelModalTitle">Cancel order {{ $order->order_number }}?</h2>
                        <p class="text-muted mb-0">The ordered products will be added back to the shop stock. A cancelled order cannot be changed again.</p>
                    </div>
                    <div class="modal-footer justify-content-center border-0 pb-4 pt-0 gap-2">
                        <button type="button" class="btn btn-kss-outline" data-bs-dismiss="modal">Keep order</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Yes, cancel order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endunless
@endsection