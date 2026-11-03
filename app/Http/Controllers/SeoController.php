<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class SeoController extends Controller
{
    /** GET /sitemap.xml : every page search engines should know about (cached for 1 hour) */
    public function sitemap(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, fn () => $this->buildSitemap());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** GET /robots.txt : on a live (production) site search engines may crawl, everywhere else they may not */
    public function robots(): Response
    {
        if (! app()->environment('production')) {
            $body = "User-agent: *\nDisallow: /\n";
        } else {
            $body = implode("\n", [
                'User-agent: *',
                'Disallow: /admin',
                'Disallow: /cart',
                'Disallow: /checkout',
                'Disallow: /account',
                'Disallow: /my-orders',
                'Disallow: /order-confirmation',
                'Disallow: /wishlist',
                'Disallow: /login',
                'Disallow: /register',
                'Disallow: /forgot-password',
                'Disallow: /reset-password',
                'Disallow: /search/',
                'Disallow: /products/*/quick-view',
                'Disallow: /*?*sort=',
                'Disallow: /*?*search=',
                'Disallow: /*?*min_price=',
                'Disallow: /*?*max_price=',
                'Disallow: /*?*discount=',
                'Disallow: /*?*featured=',
                'Disallow: /*?*availability=',
                '',
                'Sitemap: ' . route('sitemap'),
            ]) . "\n";
        }

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function buildSitemap(): string
    {
        $entries = [];

        $add = function (string $loc, ?string $lastmod, string $frequency, string $priority, ?string $image = null) use (&$entries) {
            $entries[] = compact('loc', 'lastmod', 'frequency', 'priority', 'image');
        };

        $add(route('home'), null, 'daily', '1.0');
        $add(route('shop'), null, 'daily', '0.9');
        $add(route('categories.index'), null, 'weekly', '0.7');

        // Content pages are listed only once they are real pages (not the "Coming soon" placeholder)
        foreach (['offers', 'about', 'contact', 'privacy', 'terms'] as $name) {
            $route = Route::getRoutes()->getByName($name);

            if ($route && ($route->defaults['view'] ?? null) !== 'placeholder') {
                $add(route($name), null, 'monthly', '0.4');
            }
        }

        foreach (Category::active()->ordered()->get(['slug', 'updated_at']) as $category) {
            $add(route('categories.show', $category->slug), $category->updated_at?->toAtomString(), 'weekly', '0.8');
        }

        foreach (Product::active()->select(['id', 'slug', 'image', 'updated_at'])->orderBy('id')->cursor() as $product) {
            $add(
                route('products.show', $product->slug),
                $product->updated_at?->toAtomString(),
                'weekly',
                '0.7',
                $product->image ? $product->image_url : null
            );
        }

        $escape = fn (string $value) => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        foreach ($entries as $entry) {
            $xml .= "  <url>\n    <loc>{$escape($entry['loc'])}</loc>\n";

            if ($entry['lastmod']) {
                $xml .= "    <lastmod>{$entry['lastmod']}</lastmod>\n";
            }

            $xml .= "    <changefreq>{$entry['frequency']}</changefreq>\n    <priority>{$entry['priority']}</priority>\n";

            if ($entry['image']) {
                $xml .= "    <image:image><image:loc>{$escape($entry['image'])}</image:loc></image:image>\n";
            }

            $xml .= "  </url>\n";
        }

        return $xml . "</urlset>\n";
    }
}