@extends('layouts.admin')

@section('title', 'Dashboard | Admin')
@section('page_title', 'Dashboard')

@section('content')
@php
    $money = fn ($amount) => 'Rs. ' . number_format($amount, 0);
    $has = fn ($name) => \Illuminate\Support\Facades\Route::has($name);

    // [status key, icon, colour]
    $statusCards = [
        'pending' => ['fa-clock', 'orange'],
        'confirmed' => ['fa-thumbs-up', 'blue'],
        'preparing' => ['fa-basket-shopping', 'green'],
        'out_for_delivery' => ['fa-truck-fast', 'gray'],
        'completed' => ['fa-circle-check', 'teal'],
        'cancelled' => ['fa-ban', 'red'],
    ];
@endphp

{{-- ============ Welcome ============ --}}
<div class="admin-welcome mb-4" data-reveal="slide-up">
    <h2>Welcome back, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}! 👋</h2>
    <p class="mb-0">Here is how Khan Super Store is doing.</p>
</div>

{{-- ============ Main numbers ============ --}}
<div class="row g-3 g-lg-4">
    <div class="col-md-6 col-xl-3" data-reveal="slide-up">
        <div class="admin-stat admin-stat--sales">
            <span class="admin-stat-icon"><i class="fa-solid fa-sack-dollar"></i></span>
            <div>
                <span class="admin-stat-label">Total Sales</span>
                <strong class="admin-stat-value">{{ $money($stats['sales']) }}</strong>
                <span class="admin-stat-sub">Cancelled orders not included</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3" data-reveal="slide-up" data-delay="80">
        <div class="admin-stat">
            <span class="admin-stat-icon admin-stat-icon--green"><i class="fa-solid fa-bag-shopping"></i></span>
            <div>
                <span class="admin-stat-label">Total Orders</span>
                <strong class="admin-stat-value">{{ number_format($stats['orders']) }}</strong>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3" data-reveal="slide-up" data-delay="160">
        <div class="admin-stat">
            <span class="admin-stat-icon admin-stat-icon--blue"><i class="fa-solid fa-users"></i></span>
            <div>
                <span class="admin-stat-label">Total Customers</span>
                <strong class="admin-stat-value">{{ number_format($stats['customers']) }}</strong>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3" data-reveal="slide-up" data-delay="240">
        <div class="admin-stat">
            <span class="admin-stat-icon admin-stat-icon--purple"><i class="fa-solid fa-boxes-stacked"></i></span>
            <div>
                <span class="admin-stat-label">Total Products</span>
                <strong class="admin-stat-value">{{ number_format($stats['products']) }}</strong>
                <span class="admin-stat-sub">{{ number_format($stats['active_products']) }} active</span>
            </div>
        </div>
    </div>
</div>

{{-- ============ Orders by status ============ --}}
<h2 class="admin-section-title">Orders by status</h2>
<div class="row g-3">
    @foreach ($statusCards as $key => [$icon, $tone])
        @php
            $url = $has('admin.orders.index') ? route('admin.orders.index', ['status' => $key]) : null;
        @endphp
        <div class="col-6 col-md-4 col-xl-2" data-reveal="slide-up" data-delay="{{ $loop->index * 60 }}">
            @if ($url)
                <a href="{{ $url }}" class="admin-stat admin-stat--sm admin-stat--link">
            @else
                <div class="admin-stat admin-stat--sm">
            @endif
                <span class="admin-stat-icon admin-stat-icon--{{ $tone }}"><i class="fa-solid {{ $icon }}"></i></span>
                <div>
                    <span class="admin-stat-label">{{ \App\Models\Order::STATUSES[$key] }}</span>
                    <strong class="admin-stat-value">{{ number_format($stats['by_status'][$key]) }}</strong>
                </div>
            @if ($url)
                </a>
            @else
                </div>
            @endif
        </div>
    @endforeach
</div>

{{-- ============ Today ============ --}}
<div class="row g-3 mt-1">
    <div class="col-md-4" data-reveal="slide-up">
        <div class="admin-mini"><span>Today's orders</span><strong>{{ number_format($stats['today_orders']) }}</strong></div>
    </div>
    <div class="col-md-4" data-reveal="slide-up" data-delay="80">
        <div class="admin-mini"><span>Today's sales</span><strong>{{ $money($stats['today_sales']) }}</strong></div>
    </div>
    <div class="col-md-4" data-reveal="slide-up" data-delay="160">
        <div class="admin-mini"><span>This month's sales</span><strong>{{ $money($stats['month_sales']) }}</strong></div>
    </div>
</div>

{{-- ============ Charts ============ --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4">
    <h2 class="admin-section-title mb-0">Reports</h2>
    <div class="admin-range" role="group" aria-label="Report period">
        <button type="button" data-range="7d">7 days</button>
        <button type="button" data-range="30d" class="active">30 days</button>
        <button type="button" data-range="12m">12 months</button>
    </div>
</div>

<div class="row g-3 g-lg-4 mt-0">
    <div class="col-lg-8" data-reveal="slide-up">
        <div class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h3 class="admin-card-title">Sales</h3>
                    <span class="admin-card-sub">Rs., cancelled orders not included</span>
                </div>
            </div>
            <div class="admin-chart">
                <canvas id="salesChart" aria-label="Sales chart" role="img"></canvas>
                <div class="admin-empty" id="salesEmpty"><i class="fa-solid fa-chart-line fs-3"></i><span>No sales in this period</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4" data-reveal="slide-up" data-delay="100">
        <div class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h3 class="admin-card-title">Order status</h3>
                    <span class="admin-card-sub">All orders</span>
                </div>
            </div>
            <div class="admin-chart admin-chart--sm">
                <canvas id="statusChart" aria-label="Order status chart" role="img"></canvas>
                <div class="admin-empty" id="statusEmpty"><i class="fa-solid fa-chart-pie fs-3"></i><span>No orders yet</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8" data-reveal="slide-up">
        <div class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h3 class="admin-card-title">Orders</h3>
                    <span class="admin-card-sub">Number of orders placed</span>
                </div>
            </div>
            <div class="admin-chart">
                <canvas id="ordersChart" aria-label="Orders chart" role="img"></canvas>
                <div class="admin-empty" id="ordersEmpty"><i class="fa-solid fa-chart-column fs-3"></i><span>No orders in this period</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4" data-reveal="slide-up" data-delay="100">
        <div class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h3 class="admin-card-title">Top products</h3>
                    <span class="admin-card-sub">Units sold</span>
                </div>
            </div>
            <div class="admin-chart admin-chart--sm">
                <canvas id="topChart" aria-label="Top products chart" role="img"></canvas>
                <div class="admin-empty" id="topEmpty"><i class="fa-solid fa-box-open fs-3"></i><span>No sales yet</span></div>
            </div>
        </div>
    </div>
</div>

{{-- ============ Recent orders + low stock ============ --}}
<div class="row g-3 g-lg-4 mt-0">
    <div class="col-xl-8" data-reveal="slide-up">
        <div class="admin-card">
            <div class="admin-card-head">
                <h3 class="admin-card-title">Recent orders</h3>
                @if ($has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="small fw-semibold">View all <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>

            @if ($recentOrders->isEmpty())
                <p class="text-muted mb-0">No orders have been placed yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead>
                            <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">
                                        @if ($has('admin.orders.show'))
                                            <a href="{{ route('admin.orders.show', $order->order_number) }}">{{ $order->order_number }}</a>
                                        @else
                                            {{ $order->order_number }}
                                        @endif
                                    </td>
                                    <td>{{ $order->customer_name }}</td>
                                    <td class="text-nowrap">{{ $order->formatted_total }}</td>
                                    <td><span class="badge text-bg-{{ $order->status_color }}">{{ $order->status_label }}</span></td>
                                    <td class="text-nowrap text-muted small">{{ $order->created_at->format('d M, h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-xl-4" data-reveal="slide-up" data-delay="100">
        <div class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h3 class="admin-card-title">Low stock</h3>
                    <span class="admin-card-sub">{{ $stats['out_of_stock'] }} active {{ \Illuminate\Support\Str::plural('product', $stats['out_of_stock']) }} out of stock</span>
                </div>
            </div>

            @if ($lowStock->isEmpty())
                <p class="text-muted mb-0"><i class="fa-solid fa-circle-check text-success me-1"></i> All products have enough stock.</p>
            @else
                <ul class="admin-list list-unstyled mb-0">
                    @foreach ($lowStock as $product)
                        <li>
                            @if ($has('admin.products.edit'))
                                <a href="{{ route('admin.products.edit', $product->id) }}">{{ $product->name }}</a>
                            @else
                                <span>{{ $product->name }}</span>
                            @endif
                            <span class="badge text-bg-{{ $product->stock <= 0 ? 'danger' : 'warning' }}">
                                {{ $product->stock <= 0 ? 'Out of stock' : $product->stock . ' left' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        window.ADMIN_CHARTS = @json($charts);
    </script>
    <script src="{{ asset('js/admin-dashboard.js') }}?v={{ @filemtime(public_path('js/admin-dashboard.js')) }}"></script>
@endpush