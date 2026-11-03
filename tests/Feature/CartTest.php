<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class CartTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_a_product_can_be_added_to_the_cart(): void
    {
        $product = $this->makeProduct(['stock' => 10]);

        $this->addToCart($product, 2)->assertOk()->assertJson(['success' => true, 'count' => 2]);

        $this->assertSame([$product->id => 2], session('cart'));
    }

    public function test_adding_the_same_product_again_increases_the_quantity(): void
    {
        $product = $this->makeProduct(['stock' => 10]);

        $this->addToCart($product, 1);
        $this->addToCart($product, 2)->assertJson(['count' => 3]);
    }

    public function test_the_quantity_can_never_be_more_than_the_stock(): void
    {
        $product = $this->makeProduct(['stock' => 3]);

        $this->addToCart($product, 5)->assertOk()->assertJson(['type' => 'warning', 'count' => 3]);
    }

    public function test_an_out_of_stock_product_cannot_be_added(): void
    {
        $product = $this->makeProduct(['stock' => 0]);

        $this->addToCart($product)->assertStatus(422)->assertJson(['success' => false]);
        $this->assertEmpty(session('cart', []));
    }

    public function test_a_hidden_product_cannot_be_added(): void
    {
        $this->addToCart($this->makeProduct(['is_active' => false]))->assertNotFound();
    }

    public function test_a_product_of_a_hidden_category_cannot_be_added(): void
    {
        $category = $this->makeCategory(['is_active' => false]);

        $this->addToCart($this->makeProduct(['category_id' => $category->id]))->assertNotFound();
    }

    public function test_the_quantity_can_be_changed_and_the_item_removed(): void
    {
        $product = $this->makeProduct(['stock' => 10]);
        $this->addToCart($product, 1);

        $this->patchJson(route('cart.update', $product->id), ['quantity' => 4])->assertOk()->assertJson(['count' => 4]);
        $this->deleteJson(route('cart.remove', $product->id))->assertOk()->assertJson(['count' => 0]);
    }

    public function test_the_cart_can_be_cleared(): void
    {
        $this->addToCart($this->makeProduct());
        $this->addToCart($this->makeProduct());

        $this->deleteJson(route('cart.clear'))->assertOk()->assertJson(['count' => 0]);
    }

    public function test_the_cart_page_adds_the_delivery_charge(): void
    {
        $this->addToCart($this->makeProduct(['price' => 500]), 2);

        // 2 x 500 = 1000, plus 150 delivery
        $this->get(route('cart.index'))->assertOk()->assertSee('Rs. 1,150')->assertSee('Rs. 150');
    }

    public function test_delivery_is_free_for_big_orders(): void
    {
        $this->addToCart($this->makeProduct(['price' => 1500, 'stock' => 10]), 2);

        // 3000 reaches the free delivery limit
        $this->get(route('cart.index'))->assertOk()->assertSee('Free')->assertSee('Rs. 3,000');
    }

    public function test_the_price_always_comes_from_the_database(): void
    {
        $product = $this->makeProduct(['price' => 500]);

        $this->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1, 'price' => 1]);

        $this->get(route('cart.index'))->assertSee('Rs. 500');
    }
}