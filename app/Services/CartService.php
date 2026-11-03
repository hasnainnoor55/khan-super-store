<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    public const SESSION_KEY = 'cart';
    public const MAX_PER_ITEM = 99;

    /** @return array<int,int> product_id => quantity */
    public function raw(): array
    {
        $cart = [];

        foreach ((array) session(self::SESSION_KEY, []) as $id => $quantity) {
            $id = (int) $id;
            $quantity = (int) $quantity;

            if ($id > 0 && $quantity > 0) {
                $cart[$id] = $quantity;
            }
        }

        return $cart;
    }

    /** Total quantity of all items (shown in the navbar badge). */
    public function count(): int
    {
        return array_sum($this->raw());
    }

    private function save(array $cart): void
    {
        session()->put(self::SESSION_KEY, $cart);
    }

    /** The most of this product a customer can have in the cart. */
    public function limitFor(Product $product): int
    {
        return max(0, min((int) $product->stock, self::MAX_PER_ITEM));
    }

    /** Adds to the quantity already in the cart (never above the limit). */
    public function add(Product $product, int $quantity): array
    {
        $cart = $this->raw();
        $limit = $this->limitFor($product);

        $wanted = ($cart[$product->id] ?? 0) + max(1, $quantity);
        $final = min($wanted, $limit);

        $cart[$product->id] = $final;
        $this->save($cart);

        return ['quantity' => $final, 'capped' => $wanted > $limit, 'limit' => $limit];
    }

    /** Sets an exact quantity (never above the limit). */
    public function set(Product $product, int $quantity): array
    {
        $cart = $this->raw();
        $limit = $this->limitFor($product);
        $final = min(max(1, $quantity), $limit);

        if ($limit < 1) {
            unset($cart[$product->id]);
            $final = 0;
        } else {
            $cart[$product->id] = $final;
        }

        $this->save($cart);

        return ['quantity' => $final, 'capped' => $quantity > $limit, 'limit' => $limit];
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Loads the cart with CURRENT prices and stock from the database and cleans it:
     * unavailable products are dropped and quantities are limited to stock.
     *
     * @return array{lines: Collection, notices: array<int,string>}
     */
    public function lines(): array
    {
        $cart = $this->raw();

        if ($cart === []) {
            return ['lines' => collect(), 'notices' => []];
        }

        $products = Product::active()->with('category')->whereIn('id', array_keys($cart))->get()->keyBy('id');

        $lines = collect();
        $clean = [];
        $notices = [];

        foreach ($cart as $id => $quantity) {
            $product = $products->get($id);

            if (! $product) {
                $notices[] = 'An item in your cart is no longer available and was removed.';
                continue;
            }

            $limit = $this->limitFor($product);

            if ($limit < 1) {
                $notices[] = "{$product->name} is out of stock and was removed from your cart.";
                continue;
            }

            if ($quantity > $limit) {
                $notices[] = "Only {$limit} of {$product->name} available. Quantity updated.";
                $quantity = $limit;
            }

            $price = (float) $product->price;
            $clean[$id] = $quantity;

            $lines->push((object) [
                'product' => $product,
                'quantity' => $quantity,
                'limit' => $limit,
                'price' => $price,
                'total' => round($price * $quantity, 2),
                'price_formatted' => $this->money($price),
                'total_formatted' => $this->money($price * $quantity),
            ]);
        }

        if ($clean !== $cart) {
            $this->save($clean);
        }

        return ['lines' => $lines, 'notices' => array_values(array_unique($notices))];
    }

    public function deliveryCharge(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $freeAbove = (float) config('store.free_delivery_above');

        if ($freeAbove > 0 && $subtotal >= $freeAbove) {
            return 0.0;
        }

        return (float) config('store.delivery_charge');
    }

    /** Totals for the cart page, the JSON responses and checkout. */
    public function summary(Collection $lines): array
    {
        $subtotal = round((float) $lines->sum('total'), 2);
        $delivery = $this->deliveryCharge($subtotal);
        $total = round($subtotal + $delivery, 2);

        $threshold = (float) config('store.free_delivery_above');
        $enabled = $threshold > 0;

        return [
            'count' => (int) $lines->sum('quantity'),
            'items' => $lines->count(),
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'total' => $total,
            'subtotal_formatted' => $this->money($subtotal),
            'delivery_formatted' => $delivery > 0 || $subtotal <= 0 ? $this->money($delivery) : 'Free',
            'total_formatted' => $this->money($total),
            'free_delivery' => [
                'enabled' => $enabled,
                'threshold_formatted' => $this->money($threshold),
                'qualified' => $enabled && $subtotal >= $threshold,
                'remaining_formatted' => $this->money(max(0, $threshold - $subtotal)),
                'percent' => $enabled ? (int) min(100, floor($subtotal / $threshold * 100)) : 0,
            ],
        ];
    }

    public function money(float|int $amount): string
    {
        $decimals = floor($amount) == $amount ? 0 : 2;

        return 'Rs. ' . number_format($amount, $decimals);
    }
}