<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    /**
     * /search/suggest?q=rice
     * JSON response for the live search dropdown.
     */
    public function suggest(Request $request): JsonResponse
    {
        $term = is_string($request->query('q'))
            ? trim($request->query('q'))
            : '';

        $term = Str::limit($term, 60, '');

        if (mb_strlen($term) < 2) {
            return response()->json([
                'term' => $term,
                'total' => 0,
                'products' => [],
                'categories' => [],
                'shop_url' => route('shop'),
            ]);
        }

        $matches = Product::active()
            ->with('category')
            ->search($term);

        $total = (clone $matches)->count();

        $products = $matches
            ->relevance($term)
            ->orderBy('id')
            ->take(6)
            ->get()
            ->map(fn (Product $p) => [
                'name' => $p->name,
                'url' => route('products.show', $p->slug),
                           'image' => $p->image ? $p->thumb_url : null,
                'emoji' => $p->category?->icon ?: '🛒',
                'category' => $p->category?->name,
                'price' => $p->formatted_price,
                'old_price' => $p->formatted_old_price,
                'in_stock' => $p->stock > 0,
            ]);

        $like = '%' . addcslashes($term, '%_\\') . '%';

        $categories = Category::active()
            ->where('name', 'like', $like)
            ->ordered()
            ->take(3)
            ->get(['name', 'slug', 'icon'])
            ->map(fn (Category $c) => [
                'name' => $c->name,
                'icon' => $c->icon,
                'url' => route('categories.show', $c->slug),
            ]);

        return response()->json([
            'term' => $term,
            'total' => $total,
            'products' => $products,
            'categories' => $categories,
            'shop_url' => route('shop', [
                'search' => $term,
            ]),
        ]);
    }
}