<?php

namespace Tests\Feature;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_guests_cannot_review(): void
    {
        $this->post(route('reviews.save', 'any-product'), ['rating' => 5])->assertRedirect(route('login'));
    }

    public function test_only_customers_with_a_delivered_order_can_review(): void
    {
        $product = $this->makeProduct();
        $customer = $this->makeCustomer();

        // never bought it
        $this->actingAs($customer)
            ->post(route('reviews.save', $product->slug), ['rating' => 5, 'comment' => 'Great'])
            ->assertSessionHas('error');
        $this->assertSame(0, Review::count());

        // bought it, but it is not delivered yet
        $order = $this->placeOrder($customer, [[$product, 1]]);
        $this->post(route('reviews.save', $product->slug), ['rating' => 5])->assertSessionHas('error');
        $this->assertSame(0, Review::count());

        // delivered
        $order->update(['status' => 'completed']);
        $this->post(route('reviews.save', $product->slug), ['rating' => 5, 'comment' => 'Great'])->assertRedirect();
        $this->assertSame(1, Review::count());
    }

    public function test_one_review_per_customer_and_the_rating_stays_up_to_date(): void
    {
        $product = $this->makeProduct();
        $customer = $this->makeCustomer();
        $this->placeOrder($customer, [[$product, 1]])->update(['status' => 'completed']);

        $this->post(route('reviews.save', $product->slug), ['rating' => 4]);
        $this->assertEquals(4, $product->fresh()->rating_avg);
        $this->assertSame(1, $product->fresh()->reviews_count);

        $this->post(route('reviews.save', $product->slug), ['rating' => 2, 'comment' => 'Changed my mind']);
        $this->assertSame(1, Review::count(), 'Writing again must update the review, not add a second one');
        $this->assertEquals(2, $product->fresh()->rating_avg);

        // hiding a review removes it from the numbers
        Review::firstOrFail()->update(['is_approved' => false]);
        $this->assertSame(0, $product->fresh()->reviews_count);

        // deleting works too
        $this->delete(route('reviews.destroy', $product->slug))->assertRedirect();
        $this->assertSame(0, Review::count());
    }

    public function test_the_rating_must_be_between_one_and_five(): void
    {
        $product = $this->makeProduct();
        $this->actingAs($this->makeCustomer());

        $this->post(route('reviews.save', $product->slug), ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post(route('reviews.save', $product->slug), [])->assertSessionHasErrors('rating');
    }

    public function test_review_text_cannot_run_scripts(): void
    {
        $product = $this->makeProduct();
        $customer = $this->makeCustomer();
        $this->placeOrder($customer, [[$product, 1]])->update(['status' => 'completed']);

        $this->post(route('reviews.save', $product->slug), ['rating' => 5, 'comment' => "<script>alert('x')</script>"]);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertDontSee("<script>alert('x')</script>", false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_reviews_show_a_short_name_and_the_verified_badge(): void
    {
        $product = $this->makeProduct();
        $customer = $this->makeCustomer(['name' => 'Bilal Khan']);
        $this->placeOrder($customer, [[$product, 1]])->update(['status' => 'completed']);
        $this->post(route('reviews.save', $product->slug), ['rating' => 5, 'comment' => 'Very good']);

             // Look at the page as a different customer: the header menu shows the viewer's own full name,
        // but a review written by somebody else must only show "Bilal K."
        $this->actingAs($this->makeCustomer(['name' => 'Other Viewer']));

        $this->get(route('products.show', $product->slug))
            ->assertSee('Bilal K.')
            ->assertSee('Verified purchase')
            ->assertDontSee('Bilal Khan');
    }
}