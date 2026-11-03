@php
    // [label, icon, route name, active pattern]
    $nav = [
        ['Dashboard', 'fa-gauge-high', 'admin.dashboard', 'admin.dashboard'],
        ['Orders', 'fa-bag-shopping', 'admin.orders.index', 'admin.orders.*'],
        ['Products', 'fa-boxes-stacked', 'admin.products.index', 'admin.products.*'],
        ['Categories', 'fa-layer-group', 'admin.categories.index', 'admin.categories.*'],
        ['Reviews', 'fa-star', 'admin.reviews.index', 'admin.reviews.*'],
        ['Messages', 'fa-envelope', 'admin.contacts.index', 'admin.contacts.*'],
    ];

    $pendingOrders = \App\Models\Order::where('status', \App\Models\Order::STATUS_PENDING)->count();
    $unreadMessages = \App\Models\Contact::where('is_read', false)->count();
@endphp

<a href="{{ route('admin.dashboard') }}" class="admin-brand">
    <span class="admin-brand-mark"><i class="fa-solid fa-basket-shopping"></i></span>
    <span>
        <strong>Khan Super Store</strong>
        <small>Admin Panel</small>
    </span>
</a>

<nav class="admin-nav" aria-label="Admin menu">
    @foreach ($nav as [$label, $icon, $routeName, $pattern])
        @if (\Illuminate\Support\Facades\Route::has($routeName))
            <a href="{{ route($routeName) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                <i class="fa-solid {{ $icon }}"></i>
                <span>{{ $label }}</span>
                @if ($routeName === 'admin.orders.index' && $pendingOrders > 0)
                    <span class="admin-tag admin-tag--alert">{{ $pendingOrders }}</span>
                @endif
                @if ($routeName === 'admin.contacts.index' && $unreadMessages > 0)
                    <span class="admin-tag admin-tag--alert">{{ $unreadMessages }}</span>
                @endif
            </a>
        @else
            <span class="is-soon" title="Available in an upcoming step">
                <i class="fa-solid {{ $icon }}"></i>
                <span>{{ $label }}</span>
                <span class="admin-tag">Soon</span>
            </span>
        @endif
    @endforeach
</nav>

<div class="admin-side-bottom">
    <a href="{{ route('home') }}" target="_blank" rel="noopener"><i class="fa-solid fa-store"></i> <span>View store</span></a>
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></button>
    </form>
</div>