<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class AccountUiTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_the_login_page_keeps_its_hooks(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('auth-shell', false)
            ->assertSee('data-toggle-password', false)
            ->assertSee('name="remember"', false)
            ->assertSee(route('password.request'), false)
            ->assertSee(route('register'), false);
    }

    public function test_the_register_page_keeps_its_hooks(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-password-strength', false)
            ->assertSee('id="strengthMeter"', false)
            ->assertSee('name="terms"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_the_password_reset_pages_open(): void
    {
        $this->get(route('password.request'))->assertOk();
        $this->get(route('password.reset', 'sometoken'))->assertOk();
    }

    public function test_the_account_page_shows_the_sidebar_and_forms(): void
    {
        $customer = $this->makeCustomer(['name' => 'Account Tester']);
        $this->placeOrder($customer, [[$this->makeProduct(), 1]]);

        $this->get(route('account'))
            ->assertOk()
            ->assertSee('account-side', false)
            ->assertSee('Account Tester')
            ->assertSee('account-badge', false)
            ->assertSee(route('account.profile'), false)
            ->assertSee(route('account.password'), false);
    }

    public function test_my_orders_lists_the_order_with_status_filters(): void
    {
        $customer = $this->makeCustomer();
        $order = $this->placeOrder($customer, [[$this->makeProduct(), 1]]);

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('order-row', false)
            ->assertSee('cat-chip', false)
            ->assertSee('View Details');

        $this->get(route('orders.index', ['status' => 'completed']))
            ->assertOk()
            ->assertSee('No completed orders');
    }

    public function test_the_order_page_shows_the_status_timeline(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), [[$this->makeProduct(), 1]]);

        $html = $this->get(route('orders.show', $order->order_number))->assertOk()->getContent();

        $this->assertStringContainsString('status-track', $html);
        $this->assertSame(5, substr_count($html, '<span class="dot">'), 'The timeline has 5 steps');
        $this->assertSame(1, substr_count($html, 'class="current"'), 'Exactly one step is the current one');
    }

    public function test_a_cancelled_order_shows_the_cancelled_box(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), [[$this->makeProduct(), 1]]);
        $order->update(['status' => 'cancelled']);

        $this->get(route('orders.show', $order->order_number))
            ->assertOk()
            ->assertSee('order-cancelled', false)
            ->assertSee('Order cancelled');
    }

    public function test_the_wishlist_page_keeps_its_hooks(): void
    {
        $product = $this->makeProduct(['name' => 'Wishlist UI Item']);
        $this->actingAs($this->makeCustomer());
        $this->postJson(route('wishlist.toggle'), ['product_id' => $product->id])->assertOk();

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('data-wishlist-page', false)
            ->assertSee('data-wishlist-item', false)
            ->assertSee('data-wishlist-add-all', false)
            ->assertSee('data-wishlist-clear', false)
            ->assertSee('Wishlist UI Item');
    }

    public function test_an_empty_wishlist_shows_a_way_back(): void
    {
        $this->actingAs($this->makeCustomer());

        $this->get(route('wishlist.index'))
            ->assertOk()
            ->assertSee('Your wishlist is empty')
            ->assertSee('Start Shopping');
    }
}