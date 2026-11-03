<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** /products/{slug} */
    public function show(Request $request, string $slug)
    {
        $product = Product::active()->with('category')->where('slug', $slug)->firstOrFail();

        $related = Product::active()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        // Visible reviews, 5 per page (the page links jump back to #reviews)
        $reviews = $product->approvedReviews()
            ->with('user:id,name')
            ->latest('id')
            ->paginate(5, ['*'], 'reviews_page')
            ->withQueryString()
            ->fragment('reviews');

        // How many 5-star, 4-star ... reviews
        $distribution = $product->approvedReviews()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->all();

        $user = $request->user();
        $mine = $user ? Review::where('user_id', $user->id)->where('product_id', $product->id)->first() : null;
        $canReview = $user ? Review::canReview($user, $product) : false;

        return view('products.show', compact('product', 'related', 'reviews', 'distribution', 'mine', 'canReview'));
    }

    /** /products/{slug}/quick-view : HTML fragment for the Quick View modal */
    public function quickView(string $slug)
    {
        $product = Product::active()->with('category')->where('slug', $slug)->firstOrFail();

        return view('products.quick-view', compact('product'));
    }
}