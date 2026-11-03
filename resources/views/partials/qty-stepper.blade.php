@php
    $value = $value ?? 1;
    $max = $max ?? 99;
    $disabled = $disabled ?? false;
    $productId = $productId ?? null;
@endphp

<div
    class="qty-stepper"
    data-qty-stepper
    @if($productId)
        data-product-id="{{ $productId }}"
    @endif
>
    <button
        type="button"
        class="qty-btn qty-minus"
        data-qty-minus
        {{ $disabled || $value <= 1 ? 'disabled' : '' }}
        aria-label="Decrease quantity"
    >
        <i class="fas fa-minus"></i>
    </button>

    <input
        type="number"
        class="qty-input"
        value="{{ $value }}"
        min="1"
        max="{{ $max }}"
        data-qty-input
        {{ $disabled ? 'disabled' : '' }}
        aria-label="Quantity"
    >

    <button
        type="button"
        class="qty-btn qty-plus"
        data-qty-plus
        {{ $disabled || $value >= $max ? 'disabled' : '' }}
        aria-label="Increase quantity"
    >
        <i class="fas fa-plus"></i>
    </button>
</div>