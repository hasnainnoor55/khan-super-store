@extends('layouts.app')

@section('title', 'Checkout | Khan Super Store')

@push('head')
    <meta name="robots" content="noindex, nofollow">
    <link href="{{ asset('css/checkout.css') }}?v={{ @filemtime(public_path('css/checkout.css')) }}" rel="stylesheet">
@endpush

@section('content')
<section class="page-hero">
    <div class="container position-relative">
        @include('partials.breadcrumb', ['items' => [
            'Home' => route('home'),
            'Cart' => route('cart.index'),
            'Checkout' => null,
        ]])

        <h1 class="display-6 fw-bold mb-2" data-reveal="slide-up">Checkout</h1>
        <p class="mb-0 text-white-50" data-reveal="slide-up" data-delay="120">
            Enter your delivery details and place your order.
        </p>
    </div>
</section>

<section class="container py-4 pb-5">

    {{-- Progress --}}
    <ol class="checkout-steps">
        <li class="done"><span class="step-dot"><i class="fa-solid fa-check"></i></span> Cart</li>
        <li class="active"><span class="step-dot">2</span> Checkout</li>
        <li><span class="step-dot">3</span> Order placed</li>
    </ol>

    @foreach ($notices as $notice)
        <div class="alert alert-warning d-flex align-items-start gap-2" role="alert">
            <i class="fa-solid fa-triangle-exclamation mt-1"></i>
            <div>{{ $notice }}</div>
        </div>
    @endforeach

    @if ($errors->any())
        <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
            <i class="fa-solid fa-circle-exclamation mt-1"></i>
            <div>Please fix the highlighted fields and try again.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm" novalidate>

            <input type="hidden" name="checkout_token" value="{{ $token }}">
        @csrf

        <div class="row g-4">

            {{-- ============ Delivery details ============ --}}
            <div class="col-lg-7">

                <div class="kss-card co-card" data-reveal="slide-up">
                    <h2 class="co-title"><span class="co-num">1</span> Delivery details</h2>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="customer_name" class="form-label">Full name <span class="text-danger">*</span></label>
                            <input type="text" id="customer_name" name="customer_name"
                                   value="{{ old('customer_name', $user->name) }}"
                                   class="form-control @error('customer_name') is-invalid @enderror"
                                   placeholder="Your full name" required maxlength="255" autocomplete="name">
                            @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone number <span class="text-danger">*</span></label>
                            <input type="tel" id="phone" name="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="0300 1234567" required maxlength="20" inputmode="tel" autocomplete="tel">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Our team may call or message you on this number to confirm delivery.</div>
                        </div>

                        <div class="col-12">
                            <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="you@example.com" required maxlength="255" autocomplete="email">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Your order confirmation will be sent here.</div>
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Complete address <span class="text-danger">*</span></label>
                            <textarea id="address" name="address" rows="3" maxlength="500"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="House / flat number, street, landmark" required
                                      autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="area" class="form-label">Area <span class="text-danger">*</span></label>
                            <input type="text" id="area" name="area"
                                   value="{{ old('area', $user->area) }}"
                                   class="form-control @error('area') is-invalid @enderror"
                                   placeholder="e.g. Musharaf Colony" required maxlength="100">
                            @error('area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                            <input type="text" id="city" name="city"
                                   value="{{ old('city', $user->city ?: 'Karachi') }}"
                                   class="form-control @error('city') is-invalid @enderror"
                                   required maxlength="100" autocomplete="address-level2">
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">Order notes <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea id="notes" name="notes" rows="2" maxlength="1000"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="Anything we should know? e.g. call before arriving, preferred delivery time">{{ old('notes') }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="save_details" id="save_details" value="1" @checked(old('save_details'))>
                                <label class="form-check-label small" for="save_details">Save these details to my account for next time</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="kss-card co-card mt-4" data-reveal="slide-up">
                    <h2 class="co-title"><span class="co-num">2</span> Payment method</h2>

                    <div class="co-pay">
                        <span class="co-pay-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                        <div>
                            <strong>Cash on Delivery</strong>
                            <div class="small text-muted">Pay in cash when your order arrives at your door.</div>
                        </div>
                        <i class="fa-solid fa-circle-check co-pay-check"></i>
                    </div>
                </div>
            </div>

            {{-- ============ Order summary ============ --}}
            <div class="col-lg-5">
                <aside class="kss-card co-card co-summary" data-reveal="slide-up" data-delay="100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="co-title mb-0"><span class="co-num">3</span> Order summary</h2>
                        <a href="{{ route('cart.index') }}" class="small fw-semibold"><i class="fa-solid fa-pen"></i> Edit cart</a>
                    </div>

                    <ul class="co-items list-unstyled">
                        @foreach ($lines as $line)
                            @php($product = $line->product)
                            <li class="co-item">
                                <span class="co-item-media">
                                    <x-media :src="$product->image ? $product->image_url : null"
                                             :alt="$product->name"
                                             :emoji="$product->category?->icon"
                                             :theme="$product->category?->slug" />
                                    <span class="co-item-qty">{{ $line->quantity }}</span>
                                </span>
                                <span class="co-item-info">
                                    <span class="co-item-name">{{ $product->name }}</span>
                                    <span class="co-item-meta">{{ $line->quantity }} &times; {{ $line->price_formatted }}@if ($product->unit) &middot; {{ $product->unit }}@endif</span>
                                </span>
                                <strong class="co-item-total">{{ $line->total_formatted }}</strong>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="cart-totals">
                        <div><dt>Subtotal ({{ $summary['count'] }} {{ \Illuminate\Support\Str::plural('item', $summary['count']) }})</dt><dd>{{ $summary['subtotal_formatted'] }}</dd></div>
                        <div><dt>Delivery charges</dt><dd>{{ $summary['delivery_formatted'] }}</dd></div>
                        <div class="cart-grand"><dt>Grand Total</dt><dd>{{ $summary['total_formatted'] }}</dd></div>
                    </dl>

                    @if ($summary['free_delivery']['enabled'] && ! $summary['free_delivery']['qualified'])
                        <p class="small text-muted mb-3">
                            <i class="fa-solid fa-truck-fast text-success"></i>
                            Add <strong>{{ $summary['free_delivery']['remaining_formatted'] }}</strong> more to get free delivery.
                        </p>
                    @endif

                    <button type="submit" class="btn btn-kss btn-lg w-100" id="placeOrderBtn">
                        <i class="fa-solid fa-bag-shopping"></i> Place Order
                    </button>

                    <p class="small text-muted text-center mt-3 mb-0">
                        By placing your order you agree to our
                        <a href="{{ route('terms') }}" target="_blank" rel="noopener">Terms &amp; Conditions</a>.
                    </p>

                    <div class="co-store">
                        <i class="fa-solid fa-store"></i>
                        <div>
                            <strong>Khan Super Store</strong><br>
                            {{ config('store.address') }}
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    // Stop double clicks: lock the button and show a spinner while the order is being sent
    document.getElementById('checkoutForm').addEventListener('submit', function () {
        const btn = document.getElementById('placeOrderBtn');
        if (btn.classList.contains('is-busy')) return;
        btn.classList.add('is-busy');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Placing your order...';
    });

    // Scroll to the first field with an error
    const firstError = document.querySelector('#checkoutForm .is-invalid');
    if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstError.focus({ preventScroll: true });
    }

    // If the browser restores this page from cache (back button), unlock the button again
    window.addEventListener('pageshow', (e) => {
        const btn = document.getElementById('placeOrderBtn');
        if (e.persisted && btn) {
            btn.classList.remove('is-busy');
            btn.innerHTML = '<i class="fa-solid fa-bag-shopping"></i> Place Order';
        }
    });
</script>
@endpush