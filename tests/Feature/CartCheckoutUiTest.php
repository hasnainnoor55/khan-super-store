<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class CartCheckoutUiTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_the_cart_page_keeps_the_hooks_cart_js_needs(): void
    {
        $product = $this->makeProduct(['stock' => 10, 'price' => 500]);
        $this->addToCart($product, 2);

        $html = $this->get(route('cart.index'))->assertOk()->getContent();

        foreach ([
            'data-cart-page',
            'data-cart-line',
            'data-id="' . $product->id . '"',
            'data-line-total',
            'data-cart-remove',
            'data-cart-clear',
            'data-qty-input',
            'data-sum="count"',
            'data-sum="subtotal"',
            'data-sum="delivery"',
            'data-sum="total"',
            'data-free-delivery',
            'data-free-bar',
            'data-free-text',
        ] as $hook) {
            $this->assertStringContainsString($hook, $html, "Missing hook: {$hook}");
        }
    }

    public function test_the_quantity_box_shows_the_quantity_in_the_cart(): void
    {
        $product = $this->makeProduct(['stock' => 10]);
        $this->addToCart($product, 3);

        // A quantity box that ignores the cart quantity would show 1 here
        $this->get(route('cart.index'))->assertOk()->assertSee('value="3"', false);
    }

    public function test_the_cart_leads_to_checkout_and_whatsapp(): void
    {
        $this->addToCart($this->makeProduct());

        $this->get(route('cart.index'))
            ->assertSee(route('checkout.index'), false)
            ->assertSee(route('cart.whatsapp'), false)
            ->assertSee('Proceed to Checkout');
    }

    public function test_an_empty_cart_shows_a_way_back(): void
    {
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Your cart is empty')
            ->assertSee('Start Shopping')
            ->assertDontSee('data-cart-line', false);
    }

    public function test_the_free_delivery_message_uses_the_store_limit(): void
    {
        // 1000 of the 3000 limit: 2000 more to go
        $this->addToCart($this->makeProduct(['price' => 1000, 'stock' => 10]));

        $this->get(route('cart.index'))->assertSee('Rs. 2,000')->assertSee('free delivery');
    }

    public function test_the_checkout_page_keeps_the_form_hooks(): void
    {
        $customer = $this->makeCustomer();
        $this->actingAs($customer);
        $product = $this->makeProduct(['name' => 'Checkout Summary Item']);
        $this->addToCart($product, 2);

        $html = $this->get(route('checkout.index'))->assertOk()->getContent();

        foreach ([
            'id="checkoutForm"',
            'name="checkout_token"',
            'id="placeOrderBtn"',
            'name="customer_name"',
            'name="phone"',
            'name="email"',
            'name="address"',
            'name="area"',
            'name="city"',
            'Cash on Delivery',
            'Checkout Summary Item',
            'Sector 6, Musharaf Colony, Hawksbay Road, Karachi',
        ] as $needle) {
            $this->assertStringContainsString($needle, $html, "Missing: {$needle}");
        }
    }

    public function test_checkout_errors_show_next_to_the_fields(): void
    {
        $customer = $this->makeCustomer();
        $this->actingAs($customer);
        $this->addToCart($this->makeProduct());
        $token = $this->get(route('checkout.index'))->viewData('token');

        $this->post(route('checkout.store'), $this->checkoutPayload($token, ['customer_name' => '', 'address' => 'x']))
            ->assertSessionHasErrors(['customer_name', 'address']);

        $this->get(route('checkout.index'))
            ->assertSee('is-invalid', false)
            ->assertSee('Please fix the highlighted fields');
    }

    public function test_the_confirmation_page_shows_the_order_and_next_steps(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), [[$this->makeProduct(['name' => 'Confirmed Item']), 2]]);

        $this->get(route('checkout.success', $order->order_number))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('id="copyOrder"', false)
            ->assertSee('What happens next')
            ->assertSee('Confirmed Item')
            ->assertSee('Cash on Delivery')
            ->assertSee('View My Order');
    }
}