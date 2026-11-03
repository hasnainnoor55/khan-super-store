<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display all active categories.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->ordered()
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Display products for a category.
     */
    public function show(string $slug): View
    {
        // Current category
        $category = Category::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Products of current category
        $products = $category->products()
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        // Active categories for category chips/navigation
        $categories = Category::query()
            ->select('id', 'name', 'slug', 'icon')
            ->where('is_active', true)
            ->ordered()
            ->get();

        return view('categories.show', compact(
            'category',
            'products',
            'categories'
        ));
    }
}