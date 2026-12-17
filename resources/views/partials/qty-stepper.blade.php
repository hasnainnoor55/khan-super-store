{{-- Usage: @include('partials.qty-stepper', ['max' => $product->stock, 'value' => 1, 'disabled' => $isOut]) --}}
@php
    $max = max(1, (int) ($max ?? 1));
    $value = min(max(1, (int) ($value ?? 1)), $max);
    $disabled = $disabled ?? false;
@endphp

<div class="kss-qty" data-qty data-max="{{ $max }}">
    <button type="button" class="kss-qty-btn" data-qty-minus aria-label="Decrease quantity" @disabled($disabled)>
        <i class="fa-solid fa-minus"></i>
    </button>
    <input type="number" class="kss-qty-input" value="{{ $value }}" min="1" max="{{ $max }}" inputmode="numeric"
           data-qty-input aria-label="Quantity" @disabled($disabled)>
    <button type="button" class="kss-qty-btn" data-qty-plus aria-label="Increase quantity" @disabled($disabled)>
        <i class="fa-solid fa-plus"></i>
    </button>
</div>