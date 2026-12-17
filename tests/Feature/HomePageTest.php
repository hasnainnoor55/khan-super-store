<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_the_homepage_keeps_the_hooks_the_scripts_need(): void
    {
        $this->makeProduct(['is_featured' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="heroStage"', false)
            ->assertSee('id="featured-products"', false)
            ->assertSee('data-counter', false)
            ->assertSee('data-reveal', false)
            ->assertSee('data-add-to-cart', false);
    }

    public function test_the_homepage_shows_real_products_and_the_store_address(): void
    {
        $this->makeProduct(['name' => 'Homepage Featured Item', 'is_featured' => true]);

        $this->get(route('home'))
            ->assertSee('Homepage Featured Item')
            ->assertSee('Sector 6, Musharaf Colony, Hawksbay Road, Karachi');
    }

    public function test_the_best_sellers_tab_appears_only_after_a_sale(): void
    {
        $product = $this->makeProduct(['name' => 'Never Sold Item']);

        $this->get(route('home'))->assertDontSee('Best sellers');

        $product->update(['sold_count' => 5]);

        $this->get(route('home'))->assertSee('Best sellers');
    }

    public function test_the_offer_cards_use_real_numbers(): void
    {
        $this->makeProduct(['price' => 400, 'old_price' => 500, 'discount' => 20]);

        $this->get(route('home'))
            ->assertSee('Save up to 20%')
            ->assertSee('Order Rs. 3,000 or more');
    }
}