<?php

namespace Tests\Feature;

use App\Mail\NewOrderAdminMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_guests_are_sent_to_the_login(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_an_empty_cart_goes_back_to_the_cart_page(): void
    {
        $this->actingAs($this->makeCustomer());

        $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));
    }

    public function test_an_order_is_saved_with_items_totals_and_stock(): void
    {
        $product = $this->makeProduct(['price' => 500, 'stock' => 10]);
        $customer = $this->makeCustomer();

        $order = $this->placeOrder($customer, [[$product, 2]]);

        $this->assertMatchesRegularExpression('/^KSS-\d{8}-0001$/', $order->order_number);
        $this->assertSame('pending', $order->status);
        $this->assertSame('cod', $order->payment_method);
        $this->assertEquals(1000, $order->subtotal);
        $this->assertEquals(150, $order->delivery_charge);
        $this->assertEquals(1150, $order->total);

        $item = $order->items()->firstOrFail();
        $this->assertSame($product->id, $item->product_id);
        $this->assertSame($product->name, $item->product_name);
        $this->assertSame(2, $item->quantity);
        $this->assertEquals(500, $item->price);

        $product->refresh();
        $this->assertSame(8, $product->stock);
        $this->assertSame(2, $product->sold_count);

        $this->assertEmpty(session('cart', []), 'The cart must be empty after an order');
    }

    public function test_delivery_is_free_when_the_products_reach_the_limit(): void
    {
        $product = $this->makeProduct(['price' => 1600, 'stock' => 10]);

        $order = $this->placeOrder($this->makeCustomer(), [[$product, 2]]);

        $this->assertEquals(0, $order->delivery_charge);
        $this->assertEquals(3200, $order->total);
    }

    public function test_order_numbers_count_up(): void
    {
        $product = $this->makeProduct(['stock' => 10]);
        $customer = $this->makeCustomer();

        $first = $this->placeOrder($customer, [[$product, 1]]);
        $second = $this->placeOrder($customer, [[$product, 1]]);

        $this->assertStringEndsWith('-0001', $first->order_number);
        $this->assertStringEndsWith('-0002', $second->order_number);
    }

    public function test_the_confirmation_page_belongs_to_the_buyer_only(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), [[$this->makeProduct(), 1]]);

        $this->get(route('checkout.success', $order->order_number))->assertOk()->assertSee($order->order_number);

        $this->actingAs($this->makeCustomer());
        $this->get(route('checkout.success', $order->order_number))->assertNotFound();
        $this->get(route('orders.show', $order->order_number))->assertNotFound();
    }

    public function test_the_stock_is_checked_when_the_order_is_placed(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $customer = $this->makeCustomer();

        $this->actingAs($customer);
        $this->addToCart($product, 3);
        $token = $this->get(route('checkout.index'))->viewData('token');

        $product->update(['stock' => 1]);   // somebody else bought it meanwhile

        $this->post(route('checkout.store'), $this->checkoutPayload($token))
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('warning');

        $this->assertSame(0, Order::count());
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_sending_the_form_twice_makes_only_one_order(): void
    {
        $product = $this->makeProduct(['stock' => 10]);
        $customer = $this->makeCustomer();

        $this->actingAs($customer);
        $this->addToCart($product, 1);
        $token = $this->get(route('checkout.index'))->viewData('token');
        $payload = $this->checkoutPayload($token, ['email' => $customer->email]);

        $this->post(route('checkout.store'), $payload)->assertRedirect();
        $this->post(route('checkout.store'), $payload)
            ->assertRedirect(route('checkout.success', Order::firstOrFail()->order_number));

        $this->assertSame(1, Order::count());
        $this->assertSame(9, $product->fresh()->stock);
    }

    public function test_the_form_is_validated(): void
    {
        $customer = $this->makeCustomer();

        $this->actingAs($customer);
        $this->addToCart($this->makeProduct());
        $token = $this->get(route('checkout.index'))->viewData('token');

        $this->post(route('checkout.store'), $this->checkoutPayload($token, [
            'customer_name' => '',
            'phone' => 'abc',
            'address' => 'short',
        ]))->assertSessionHasErrors(['customer_name', 'phone', 'address']);

        $this->assertSame(0, Order::count());
    }

    public function test_the_customer_and_the_store_get_an_email(): void
    {
        Mail::fake();
        $this->withoutDefer();

        $customer = $this->makeCustomer(['email' => 'buyer@example.com']);
        $this->placeOrder($customer, [[$this->makeProduct(), 1]]);

        Mail::assertSent(OrderConfirmationMail::class, fn ($mail) => $mail->hasTo('buyer@example.com'));
        Mail::assertSent(NewOrderAdminMail::class, fn ($mail) => $mail->hasTo('owner@example.com'));
    }

    public function test_the_email_templates_render(): void
    {
        $product = $this->makeProduct(['name' => 'Email Test Rice']);
        $order = $this->placeOrder($this->makeCustomer(), [[$product, 1]]);

        $customerMail = (new OrderConfirmationMail($order))->render();
        $this->assertStringContainsString($order->order_number, $customerMail);
        $this->assertStringContainsString('Email Test Rice', $customerMail);

        $adminMail = (new NewOrderAdminMail($order))->render();
        $this->assertStringContainsString($order->order_number, $adminMail);
        $this->assertStringContainsString($order->customer_name, $adminMail);
    }

    public function test_the_whatsapp_message_has_the_order_details(): void
    {
        $product = $this->makeProduct(['name' => 'WhatsApp Test Oil']);
        $order = $this->placeOrder($this->makeCustomer(), [[$product, 2]]);

        $message = $order->whatsappMessage();

        $this->assertStringContainsString($order->order_number, $message);
        $this->assertStringContainsString('WhatsApp Test Oil x 2', $message);
        $this->assertStringContainsString($order->formatted_total, $message);
        $this->assertStringContainsString('Musharaf Colony', $message);
        $this->assertStringStartsWith('https://wa.me/923001234567?text=', $order->whatsappUrl());
    }

    public function test_every_customer_page_opens(): void
    {
        $this->withoutExceptionHandling();

        $product = $this->makeProduct();
        $order = $this->placeOrder($this->makeCustomer(), [[$product, 1]]);
        $this->addToCart($product, 1);

        foreach ([
            route('account'),
            route('orders.index'),
            route('orders.show', $order->order_number),
            route('checkout.success', $order->order_number),
            route('wishlist.index'),
            route('checkout.index'),
            route('cart.index'),
        ] as $url) {
            $this->assertSame(200, $this->get($url)->status(), "Customer page failed: {$url}");
        }
    }
}