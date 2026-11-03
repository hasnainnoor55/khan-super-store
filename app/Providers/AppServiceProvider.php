<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // When the site address is https (also behind a proxy), links and assets use https too
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // While developing: WRITE to the log (never break the page) when a page
        // runs one query per item (N+1) or a query takes longer than 300 ms.
        if (! $this->app->isProduction()) {
            Model::preventLazyLoading();
            Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation) {
                Log::warning('N+1 query: lazy loading [' . $relation . '] on ' . $model::class);
            });

            DB::listen(function ($query) {
                if ($query->time > 300) {
                    Log::warning('Slow query (' . round($query->time) . ' ms): ' . $query->sql);
                }
            });
        }

        // The navbar and footer categories: cached for 10 minutes and refreshed
        // the moment a category is added, edited or deleted in the admin panel.
        Category::saved(fn () => Cache::forget('nav_categories'));
        Category::deleted(fn () => Cache::forget('nav_categories'));

        $categories = null;

        View::composer(['layouts.*', 'partials.*'], function ($view) use (&$categories) {
            $categories ??= Cache::remember('nav_categories', 600, function () {
                return Category::active()->ordered()->get(['id', 'name', 'slug', 'icon']);
            });

            $view->with('navCategories', $categories);
        });

        // The ids of the products in the logged-in customer's wishlist
        // (only products that are still visible in the shop). One query per request.
        View::composer(['partials.product-card', 'partials.navbar', 'products.show'], function ($view) {
            $request = request();

            if (! $request->attributes->has('wishlist_ids')) {
                $ids = Auth::check()
                    ? Auth::user()->wishlistProducts()->active()->pluck('products.id')->map(fn ($id) => (int) $id)->all()
                    : [];

                $request->attributes->set('wishlist_ids', $ids);
            }

            $view->with('wishlistIds', $request->attributes->get('wishlist_ids'));
        });
    }
}