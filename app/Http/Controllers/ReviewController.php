<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** POST /products/{slug}/reviews : writes the customer's review, or updates it if it exists */
    public function save(ReviewRequest $request, string $slug): RedirectResponse
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();
        $user = $request->user();

        if (! Review::canReview($user, $product)) {
            return back()->with('error', 'Only customers whose order for this product has been delivered can write a review.');
        }

        $keys = ['user_id' => $user->id, 'product_id' => $product->id];
        $existed = Review::where($keys)->exists();

        // An existing review keeps its visibility: editing never un-hides a review the store has hidden
        Review::updateOrCreate($keys, [
            'rating' => $request->integer('rating'),
            'comment' => $request->filled('comment') ? trim((string) $request->input('comment')) : null,
        ]);

        return redirect()->to(route('products.show', $product->slug) . '#reviews')
            ->with('success', $existed ? 'Your review was updated.' : 'Thank you! Your review was posted.');
    }

    /** DELETE /products/{slug}/reviews : removes the customer's own review */
    public function destroy(Request $request, string $slug): RedirectResponse
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $review = Review::where('user_id', $request->user()->id)->where('product_id', $product->id)->first();
        $review?->delete();

        return redirect()->to(route('products.show', $product->slug) . '#reviews')
            ->with('success', $review ? 'Your review was deleted.' : 'You have no review for this product.');
    }
}