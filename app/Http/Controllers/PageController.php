<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class PageController extends Controller
{
    /** /about */
    public function about(): View
    {
        $stats = [
            'products' => Product::active()->count(),
            'categories' => Category::active()->count(),
        ];

        return view('pages.about', compact('stats'));
    }

    /** /offers : everything on this page comes from the real catalog */
    public function offers(): View
    {
        $products = fn () => Product::active()->inStock()->with('category');

        $groups = [
            'weekend' => $products()->featured()->orderByDesc('sold_count')->take(3)->get(),
            'fresh' => $products()->latest('id')->take(3)->get(),
            'special' => $products()->where('discount', '>', 0)->orderByDesc('discount')->take(3)->get(),
            'bulk' => $products()->orderByDesc('sold_count')->take(3)->get(),
        ];

        $deals = $products()->where('discount', '>', 0)->orderByDesc('discount')->orderBy('id')->paginate(12)->withQueryString();

        $maxDiscount = (int) Product::active()->max('discount');
        $freeFrom = (float) config('store.free_delivery_above');

        return view('pages.offers', compact('groups', 'deals', 'maxDiscount', 'freeFrom'));
    }

    /** /privacy-policy */
    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /** /terms-and-conditions */
    public function terms(): View
    {
        return view('pages.terms');
    }
}