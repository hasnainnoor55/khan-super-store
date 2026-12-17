<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class ShopUiTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_the_product_card_keeps_the_hooks_the_scripts_need(): void
    {
        $product = $this->makeProduct(['name' => 'Card Hook Item', 'price' => 400, 'old_price' => 500, 'discount' => 20]);

        $html = $this->get(route('shop'))->assertOk()->getContent();

        $this->assertStringContainsString('data-add-to-cart="' . $product->id . '"', $html);
        $this->assertStringContainsString('data-wishlist="' . $product->id . '"', $html);
        $this->assertStringContainsString('data-quick-view="' . route('products.quick', $product->slug) . '"', $html);
    }

    public function test_the_card_shows_discount_and_saving(): void
    {
        $this->makeProduct(['name' => 'Saving Item', 'price' => 400, 'old_price' => 500, 'discount' => 20]);

        $this->get(route('shop'))->assertSee('-20%')->assertSee('Save Rs. 100');
    }

    public function test_a_sold_out_card_cannot_be_added_to_the_cart(): void
    {
        $this->makeProduct(['name' => 'Empty Shelf Item', 'stock' => 0]);

        $this->get(route('shop'))->assertSee('Sold Out')->assertSee('Out of Stock');
    }

    public function test_category_chips_keep_the_other_filters(): void
    {
        $category = $this->makeCategory(['name' => 'Chip Category']);
        $this->makeProduct(['category_id' => $category->id, 'price' => 400, 'old_price' => 500, 'discount' => 20]);

        $html = $this->get(route('shop', ['discount' => 1]))->assertOk()->getContent();

        $this->assertMatchesRegularExpression(
            '/href="[^"]*discount=1[^"]*category=' . preg_quote($category->slug, '/') . '/',
            $html
        );
    }

    public function test_the_empty_result_offers_a_way_out(): void
    {
        $this->makeCategory(['name' => 'Try This Category']);

        $this->get(route('shop', ['search' => 'zzzznothing']))
            ->assertOk()
            ->assertSee('No products found')
            ->assertSee('Try This Category');
    }

    public function test_a_long_list_is_paginated(): void
    {
        $category = $this->makeCategory();

        foreach (range(1, 13) as $number) {
            $this->makeProduct(['category_id' => $category->id, 'name' => "Paged Item {$number}"]);
        }

        $this->get(route('shop'))->assertOk()->assertSee('page=2', false);
        $this->get(route('shop', ['page' => 2]))->assertOk();
    }
}