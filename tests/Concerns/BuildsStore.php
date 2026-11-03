<?php

namespace Tests\Concerns;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;

/** Small helpers that build shop data and walk through the shopping steps. */
trait BuildsStore
{
    protected function makeCategory(array $attributes = []): Category
    {
        $name = $attributes['name'] ?? 'Category ' . Str::random(5);

        return Category::create(array_merge([
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::lower(Str::random(5)),
            'icon' => '🛒',
            'sort_order' => 1,
            'is_active' => true,
        ], $attributes));
    }

    protected function makeProduct(array $attributes = []): Product
    {
        $name = $attributes['name'] ?? 'Product ' . Str::random(5);

        return Product::create(array_merge([
            'category_id' => $this->makeCategory()->id,
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::lower(Str::random(5)),
            'description' => 'A test product.',
            'unit' => '1 kg',
            'price' => 500,
            'stock' => 20,
            'is_featured' => false,
            'is_active' => true,
        ], $attributes));
    }

    protected function makeCustomer(array $attributes = []): User
    {
        return User::create(array_merge([
            'name' => 'Test Customer',
            'email' => 'customer-' . Str::lower(Str::random(8)) . '@example.com',
            'phone' => '0300 1234567',
            'password' => 'Password123',
        ], $attributes));
    }

    protected function makeAdmin(): User
    {
        $admin = $this->makeCustomer(['name' => 'Test Admin']);
        $admin->role = User::ROLE_ADMIN;   // "role" is not mass-assignable
        $admin->save();

        return $admin;
    }

    protected function addToCart(Product $product, int $quantity = 1): TestResponse
    {
        return $this->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => $quantity]);
    }

    protected function checkoutPayload(string $token, array $override = []): array
    {
        return array_merge([
            'checkout_token' => $token,
            'customer_name' => 'Test Customer',
            'phone' => '0300 1234567',
            'email' => 'buyer@example.com',
            'address' => 'House 12, Street 4, Sector 6',
            'area' => 'Musharaf Colony',
            'city' => 'Karachi',
            'notes' => null,
        ], $override);
    }

    /**
     * Logs the customer in, fills the cart, opens checkout and places the order.
     *
     * @param  array<int, array{0: Product, 1: int}>  $items  [[product, quantity], ...]
     */
    protected function placeOrder(User $user, array $items): Order
    {
        $this->actingAs($user);

        foreach ($items as [$product, $quantity]) {
            $this->addToCart($product, $quantity)->assertOk();
        }

        $token = $this->get(route('checkout.index'))->assertOk()->viewData('token');

        $this->post(route('checkout.store'), $this->checkoutPayload($token, ['email' => $user->email]))
            ->assertRedirect();

        return Order::where('user_id', $user->id)->latest('id')->firstOrFail();
    }
}