<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\Concerns\BuildsStore;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use BuildsStore, RefreshDatabase;

    public function test_every_public_page_opens(): void
    {
        $this->withoutExceptionHandling();

        $category = $this->makeCategory(['name' => 'Rice Corner']);
        $product = $this->makeProduct(['category_id' => $category->id, 'name' => 'Basmati Test']);

        foreach ([
            route('home'),
            route('shop'),
            route('categories.index'),
            route('categories.show', $category->slug),
            route('products.show', $product->slug),
            route('products.quick', $product->slug),
            route('offers'),
            route('about'),
            route('contact'),
            route('privacy'),
            route('terms'),
            route('login'),
            route('register'),
            route('password.request'),
            route('cart.index'),
            route('sitemap'),
            route('robots'),
        ] as $url) {
            $this->assertSame(200, $this->get($url)->status(), "Page failed: {$url}");
        }
    }

    public function test_unknown_and_hidden_things_give_a_404(): void
    {
        $hidden = $this->makeProduct(['is_active' => false]);

        $this->get(route('products.show', 'no-such-product'))->assertNotFound();
        $this->get(route('products.show', $hidden->slug))->assertNotFound();
        $this->get(route('categories.show', 'no-such-category'))->assertNotFound();
        $this->get('/page-that-does-not-exist')->assertNotFound();
    }

    public function test_hidden_products_are_not_found_anywhere(): void
    {
        $this->makeProduct(['name' => 'Secret Hidden Item', 'is_active' => false]);

        $this->get(route('shop'))->assertDontSee('Secret Hidden Item');
        $this->getJson(route('search.suggest', ['q' => 'Secret Hidden']))->assertJsonPath('total', 0);
        $this->assertStringNotContainsString('secret-hidden-item', $this->get(route('sitemap'))->getContent());
    }

    public function test_search_finds_products(): void
    {
        $this->makeProduct(['name' => 'Basmati Rice Test']);

        $this->getJson(route('search.suggest', ['q' => 'Basmati']))
            ->assertOk()
            ->assertJsonPath('products.0.name', 'Basmati Rice Test');

        $this->get(route('shop', ['search' => 'Basmati']))->assertSee('Basmati Rice Test');
    }

    public function test_the_shop_sorts_and_filters(): void
    {
        $this->makeProduct(['name' => 'Expensive Item', 'price' => 900]);
        $this->makeProduct(['name' => 'Cheap Item', 'price' => 100]);
        $this->makeProduct(['name' => 'Discounted Item', 'price' => 500, 'old_price' => 600]);

        $this->get(route('shop', ['sort' => 'price_asc']))->assertSeeInOrder(['Cheap Item', 'Expensive Item']);
        $this->get(route('shop', ['discount' => 1]))->assertSee('Discounted Item')->assertDontSee('Cheap Item');
        $this->get(route('shop', ['min_price' => 800]))->assertSee('Expensive Item')->assertDontSee('Cheap Item');
    }

    public function test_the_sitemap_and_robots_are_correct(): void
    {
        $product = $this->makeProduct();

        $sitemap = $this->get(route('sitemap'))->assertOk();
        $this->assertStringContainsString('application/xml', $sitemap->headers->get('Content-Type'));
        $this->assertStringContainsString(route('products.show', $product->slug), $sitemap->getContent());
        $this->assertStringContainsString(route('about'), $sitemap->getContent());

        // Only a live (production) site may be crawled
        $this->get(route('robots'))->assertOk()->assertSee('Disallow: /');
    }

    public function test_security_headers_are_sent(): void
    {
        $response = $this->get(route('home'));

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Content-Security-Policy');
        $this->assertFalse($response->headers->has('X-Powered-By'));
    }

    public function test_the_homepage_has_structured_data(): void
    {
        $this->get(route('home'))
            ->assertSee('application/ld+json', false)
            ->assertSee('GroceryStore', false);
    }

    /** Catches a template that has a syntax error, even on a page nobody opened. */
    public function test_every_blade_template_has_valid_php(): void
    {
        Artisan::call('view:clear');
        Artisan::call('view:cache');

        foreach (glob(storage_path('framework/views') . '/*.php') as $file) {
            $code = file_get_contents($file);

            try {
                token_get_all($code, TOKEN_PARSE);
            } catch (\ParseError $e) {
                preg_match('/\/\*\*PATH (.*?) ENDPATH\*\*\//', $code, $path);

                $this->fail('Syntax error in the template ' . ($path[1] ?? basename($file)) . ': ' . $e->getMessage() . ' (line ' . $e->getLine() . ')');
            }
        }

        Artisan::call('view:clear');
        $this->assertTrue(true);
    }
}