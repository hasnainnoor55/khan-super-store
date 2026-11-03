<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Services\ImageStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    /* ---------------- Who may enter ---------------- */

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));
    }

    public function test_customers_cannot_enter_the_admin_area(): void
    {
        $this->actingAs($this->makeCustomer());

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.products.index'))->assertForbidden();
        $this->patch(route('admin.orders.status', 'KSS-20260101-0001'), ['status' => 'confirmed'])->assertForbidden();
    }

    public function test_every_admin_page_opens(): void
    {
        $this->withoutExceptionHandling();

        $customer = $this->makeCustomer();
        $product = $this->makeProduct();
        $order = $this->placeOrder($customer, [[$product, 1]]);
        $contact = Contact::create(['name' => 'Sara', 'email' => 'sara@example.com', 'subject' => 'Delivery', 'message' => 'Hello there, a question.', 'is_read' => false]);
        Review::create(['user_id' => $customer->id, 'product_id' => $product->id, 'rating' => 5, 'comment' => 'Nice']);

        $this->actingAs($this->makeAdmin());

        foreach ([
            route('admin.dashboard'),
            route('admin.orders.index'),
            route('admin.orders.show', $order->order_number),
            route('admin.products.index'),
            route('admin.products.create'),
            route('admin.products.edit', $product->id),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', $product->category_id),
            route('admin.reviews.index'),
            route('admin.contacts.index'),
            route('admin.contacts.show', $contact->id),
        ] as $url) {
            $this->assertSame(200, $this->get($url)->status(), "Admin page failed: {$url}");
        }
    }

    /* ---------------- Orders ---------------- */

    public function test_an_order_moves_forward_but_never_backward(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), [[$this->makeProduct(), 1]]);
        $this->actingAs($this->makeAdmin());
        $url = route('admin.orders.status', $order->order_number);

        $this->patch($url, ['status' => 'confirmed'])->assertRedirect(route('admin.orders.show', $order->order_number));
        $this->assertSame('confirmed', $order->fresh()->status);

        // skipping a step is allowed
        $this->patch($url, ['status' => 'out_for_delivery']);
        $this->assertSame('out_for_delivery', $order->fresh()->status);

        // going back is not
        $this->patch($url, ['status' => 'preparing'])->assertSessionHas('error');
        $this->assertSame('out_for_delivery', $order->fresh()->status);
    }

    public function test_the_customer_sees_the_new_status(): void
    {
        $customer = $this->makeCustomer();
        $order = $this->placeOrder($customer, [[$this->makeProduct(), 1]]);

        $this->actingAs($this->makeAdmin())->patch(route('admin.orders.status', $order->order_number), ['status' => 'preparing']);

        $this->actingAs($customer)->get(route('orders.show', $order->order_number))->assertOk()->assertSee('Preparing');
    }

    public function test_cancelling_an_order_returns_the_stock(): void
    {
        $product = $this->makeProduct(['stock' => 10]);
        $order = $this->placeOrder($this->makeCustomer(), [[$product, 2]]);

        $this->assertSame(8, $product->fresh()->stock);

        $this->actingAs($this->makeAdmin())
            ->patch(route('admin.orders.status', $order->order_number), ['status' => 'cancelled']);

        $product->refresh();
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $product->stock);
        $this->assertSame(0, $product->sold_count);
    }

    public function test_completed_and_cancelled_orders_are_locked(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), [[$this->makeProduct(), 1]]);
        $this->actingAs($this->makeAdmin());
        $url = route('admin.orders.status', $order->order_number);

        $this->patch($url, ['status' => 'completed']);
        $this->patch($url, ['status' => 'cancelled'])->assertSessionHas('error');

        $this->assertSame('completed', $order->fresh()->status);
    }

    /* ---------------- Products ---------------- */

    private function productData(Category $category, array $override = []): array
    {
        return array_merge([
            'category_id' => $category->id,
            'name' => 'Brand New Rice',
            'unit' => '5 kg',
            'description' => 'Fresh rice.',
            'price' => '400',
            'old_price' => '500',
            'stock' => '25',
            'is_active' => '1',
            'is_featured' => '0',
        ], $override);
    }

    public function test_an_admin_can_add_a_product_with_an_image(): void
    {
        Storage::fake('public');
        $category = $this->makeCategory();
        $this->actingAs($this->makeAdmin());

        $this->post(route('admin.products.store'), $this->productData($category, [
            'image' => UploadedFile::fake()->image('rice.jpg', 1400, 1000),
        ]))->assertRedirect();

        $product = Product::where('name', 'Brand New Rice')->firstOrFail();
        $this->assertSame('brand-new-rice', $product->slug);
        $this->assertSame(20, $product->discount);
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
        Storage::disk('public')->assertExists(ImageStorage::thumbPath($product->image));
    }

    public function test_bad_product_data_and_bad_files_are_rejected(): void
    {
        Storage::fake('public');
        $category = $this->makeCategory();
        $this->actingAs($this->makeAdmin());

        $this->post(route('admin.products.store'), $this->productData($category, ['price' => '500', 'old_price' => '400']))
            ->assertSessionHasErrors('old_price');

        $this->post(route('admin.products.store'), $this->productData($category, [
            'image' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
        ]))->assertSessionHasErrors('image');

        $this->assertSame(0, Product::count());
    }

    public function test_an_admin_can_edit_hide_and_delete_a_product(): void
    {
        $product = $this->makeProduct(['name' => 'Editable Item', 'price' => 300]);
        $this->actingAs($this->makeAdmin());

        $this->put(route('admin.products.update', $product->id), $this->productData($product->category, [
            'name' => 'Editable Item', 'price' => '350', 'old_price' => '', 'stock' => '7',
        ]))->assertRedirect();
        $this->assertEquals(350, $product->fresh()->price);
        $this->assertSame(7, $product->fresh()->stock);

        $this->patchJson(route('admin.products.toggle', $product->id), ['field' => 'is_active', 'value' => false])
            ->assertOk()->assertJson(['value' => false]);
        $this->get(route('products.show', $product->slug))->assertNotFound();

        $this->delete(route('admin.products.destroy', $product->id))->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_old_orders_survive_when_a_product_is_deleted(): void
    {
        $product = $this->makeProduct(['name' => 'Soon Gone Item']);
        $this->placeOrder($this->makeCustomer(), [[$product, 1]]);

        $this->actingAs($this->makeAdmin())->delete(route('admin.products.destroy', $product->id));

        $item = OrderItem::firstOrFail();
        $this->assertNull($item->product_id);
        $this->assertSame('Soon Gone Item', $item->product_name);
    }

    /* ---------------- Categories ---------------- */

    public function test_a_category_with_products_cannot_be_deleted(): void
    {
        $product = $this->makeProduct();
        $empty = $this->makeCategory();
        $this->actingAs($this->makeAdmin());

        $this->delete(route('admin.categories.destroy', $product->category_id))->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $product->category_id]);
        $this->assertDatabaseHas('products', ['id' => $product->id]);

        $this->delete(route('admin.categories.destroy', $empty->id))->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $empty->id]);
    }

    public function test_hiding_a_category_hides_its_products_in_the_shop(): void
    {
        $category = $this->makeCategory();
        $this->makeProduct(['category_id' => $category->id, 'name' => 'Visible Item']);

        $this->get(route('shop'))->assertSee('Visible Item');

        $this->actingAs($this->makeAdmin())
            ->patchJson(route('admin.categories.toggle', $category->id), ['field' => 'is_active', 'value' => false])
            ->assertOk();

        $this->get(route('shop'))->assertDontSee('Visible Item');
        $this->get(route('categories.show', $category->slug))->assertNotFound();
    }
}