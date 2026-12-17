<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Active categories with their active product count
        $categories = Category::active()->ordered()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->get();

        $featured = Product::active()->featured()->with('category')
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();

        // Only products that really sold (the tab is hidden until then)
        $bestSellers = Product::active()->inStock()->where('sold_count', '>', 0)->with('category')
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();

        $newArrivals = Product::active()->inStock()->with('category')
            ->latest('id')
            ->take(8)
            ->get();

        $deals = Product::active()->inStock()->where('discount', '>', 0)->with('category')
            ->orderByDesc('discount')
            ->take(4)
            ->get();

        $chocolates = Product::active()
            ->whereHas('category', fn ($q) => $q->where('slug', 'chocolates'))
            ->with('category')
            ->orderByDesc('is_featured')
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        $maxDiscount = (int) Product::active()->max('discount');

        $stats = [
            'products' => Product::active()->count(),
            'categories' => $categories->count(),
        ];

        return view('home', compact(
            'categories', 'featured', 'bestSellers', 'newArrivals', 'deals', 'chocolates', 'maxDiscount', 'stats'
        ));
    }
}