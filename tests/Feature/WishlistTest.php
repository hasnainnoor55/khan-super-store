<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_guests_are_asked_to_log_in(): void
    {
        $product = $this->makeProduct();

        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])
            ->assertStatus(401)
            ->assertJsonStructure(['login_url']);
    }

    public function test_a_customer_can_add_and_remove_a_product(): void
    {
        $product = $this->makeProduct();
        $customer = $this->makeCustomer();
        $this->actingAs($customer);

        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])
            ->assertOk()->assertJson(['in_wishlist' => true, 'count' => 1]);
        $this->assertDatabaseHas('wishlists', ['user_id' => $customer->id, 'product_id' => $product->id]);

        $this->get(route('wishlist.index'))->assertOk()->assertSee($product->name);

        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])
            ->assertOk()->assertJson(['in_wishlist' => false, 'count' => 0]);
        $this->assertDatabaseMissing('wishlists', ['user_id' => $customer->id, 'product_id' => $product->id]);
    }

    public function test_a_hidden_product_cannot_be_added(): void
    {
        $product = $this->makeProduct(['is_active' => false]);
        $this->actingAs($this->makeCustomer());

        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])->assertNotFound();
    }

    public function test_every_customer_has_a_private_wishlist(): void
    {
        $product = $this->makeProduct(['name' => 'Private Wish Item']);

        $this->actingAs($this->makeCustomer());
        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])->assertOk();

        $this->actingAs($this->makeCustomer());
        $this->get(route('wishlist.index'))->assertOk()->assertDontSee('Private Wish Item');
    }

    public function test_the_wishlist_can_be_cleared(): void
    {
        $this->actingAs($this->makeCustomer());
        $this->postJson(route('wishlist.toggle'), ['product_id' => $this->makeProduct()->id]);

        $this->deleteJson(route('wishlist.clear'))->assertOk()->assertJson(['count' => 0]);
        $this->assertDatabaseCount('wishlists', 0);
    }
}