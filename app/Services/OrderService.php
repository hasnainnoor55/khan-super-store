<?php

namespace App\Services;

use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private CartService $cart)
    {
    }

    /**
     * Saves the cart as an order. Everything happens in ONE database transaction:
     * if anything fails, nothing is saved.
     *
     * @param  array  $customer  customer_name, phone, email, address, area, city, notes
     * @throws CheckoutException when the cart cannot be ordered (empty, out of stock...)
     */
    public function place(User $user, array $customer): Order
    {
        $attempts = 0;

        while (true) {
            try {
                // 3 = retry automatically if MySQL reports a deadlock
                return DB::transaction(fn () => $this->create($user, $customer), 3);
            } catch (UniqueConstraintViolationException $e) {
                // Two orders got the same number at the same moment: try again with a fresh one
                if (++$attempts >= 3) {
                    throw $e;
                }
            }
        }
    }

    private function create(User $user, array $customer): Order
    {
        $cart = $this->cart->raw();

        if ($cart === []) {
            throw new CheckoutException('Your cart is empty.');
        }

        // Lock the product rows (always in id order) so nobody else can buy the same stock meanwhile
        $ids = array_keys($cart);
        sort($ids);

        $products = Product::query()
            ->whereIn('id', $ids)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $id => $quantity) {
            /** @var Product|null $product */
            $product = $products->get($id);

            if (! $product || ! $product->is_active) {
                throw new CheckoutException('An item in your cart is no longer available.');
            }

            if ($product->stock < 1) {
                throw new CheckoutException("{$product->name} is out of stock.");
            }

            if ($quantity > $product->stock) {
                throw new CheckoutException("Only {$product->stock} of {$product->name} available.");
            }

            // The price always comes from the database, never from the browser
            $price = (float) $product->price;
            $lineTotal = round($price * $quantity, 2);
            $subtotal += $lineTotal;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'price' => $price,
                'total' => $lineTotal,
            ];
        }

        $subtotal = round($subtotal, 2);
        $delivery = $this->cart->deliveryCharge($subtotal);
        $total = round($subtotal + $delivery, 2);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $user->id,
            'customer_name' => $customer['customer_name'],
            'phone' => $customer['phone'],
            'email' => $customer['email'],
            'address' => $customer['address'],
            'area' => $customer['area'],
            'city' => $customer['city'],
            'notes' => $customer['notes'] ?? null,
            'subtotal' => $subtotal,
            'delivery_charge' => $delivery,
            'total' => $total,
            'payment_method' => 'cod',
            'status' => Order::STATUS_PENDING,
        ]);

        foreach ($items as $item) {
            $product = $item['product'];

            // Snapshot of the product at the time of the order
            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_image' => $product->image,
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['total'],
            ]);

            // Take the stock out and count the sale
            DB::table('products')->where('id', $product->id)->update([
                'stock' => DB::raw('stock - ' . (int) $item['quantity']),
                'sold_count' => DB::raw('sold_count + ' . (int) $item['quantity']),
                'updated_at' => now(),
            ]);
        }

        return $order->load('items');
    }
}