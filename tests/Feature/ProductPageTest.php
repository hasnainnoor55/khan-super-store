<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_the_page_keeps_the_hooks_the_scripts_need(): void
    {
        $product = $this->makeProduct(['stock' => 10]);

        $html = $this->get(route('products.show', $product->slug))->assertOk()->getContent();

        foreach ([
            'data-product-box',
            'data-gallery',
            'data-qty-input',
            'data-qty-minus',
            'data-qty-plus',
            'data-add-to-cart="' . $product->id . '"',
            'data-buy-now="' . $product->id . '"',
            'data-wishlist="' . $product->id . '"',
            'id="reviews"',
        ] as $hook) {
            $this->assertStringContainsString($hook, $html, "Missing hook: {$hook}");
        }
    }

    public function test_the_price_discount_and_saving_are_shown(): void
    {
        $product = $this->makeProduct(['price' => 400, 'old_price' => 500, 'discount' => 20]);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('-20%')
            ->assertSee('You save Rs. 100');
    }

    public function test_a_sold_out_product_cannot_be_bought(): void
    {
        $product = $this->makeProduct(['stock' => 0]);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Out of Stock')
            ->assertDontSee('id="buyBar"', false);
    }

    public function test_the_phone_buy_bar_exists_for_an_available_product(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $this->get(route('products.show', $product->slug))
            ->assertSee('id="buyBar"', false)
            ->assertSee('id="buyBarBtn"', false);
    }

    public function test_the_whatsapp_button_uses_the_store_number(): void
    {
        $product = $this->makeProduct();

        $this->get(route('products.show', $product->slug))
            ->assertSee('https://wa.me/923001234567', false);
    }

    public function test_related_products_come_from_the_same_category(): void
    {
        $category = $this->makeCategory();
        $product = $this->makeProduct(['category_id' => $category->id]);
        $this->makeProduct(['category_id' => $category->id, 'name' => 'Related Neighbour Item']);
        $this->makeProduct(['name' => 'Other Category Item']);

        $this->get(route('products.show', $product->slug))
            ->assertSee('You May Also Like')
            ->assertSee('Related Neighbour Item')
            ->assertDontSee('Other Category Item');
    }

    public function test_the_structured_data_has_the_price(): void
    {
        $product = $this->makeProduct(['price' => 450]);

        $this->get(route('products.show', $product->slug))
            ->assertSee('"priceCurrency":"PKR"', false)
            ->assertSee('"price":"450.00"', false);
    }

    public function test_the_wishlist_button_shows_a_saved_product(): void
    {
        $product = $this->makeProduct();
        $customer = $this->makeCustomer();

        $this->actingAs($customer)->postJson(route('wishlist.toggle'), ['product_id' => $product->id])->assertOk();

        $this->get(route('products.show', $product->slug))->assertSee('In your Wishlist');
    }
}