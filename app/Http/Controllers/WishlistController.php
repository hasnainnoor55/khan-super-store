<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /** GET /wishlist */
    public function index(Request $request): View
    {
        $products = $request->user()->wishlistProducts()
            ->active()
            ->with('category')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('wishlist.index', compact('products'));
    }

    /**
     * POST /wishlist/toggle  { product_id }
     * Adds the product, or removes it if it is already in the wishlist.
     * Open to guests on purpose: they get a clear "please log in" answer, and after
     * logging in they are sent back to the page they came from.
     */
    public function toggle(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            $previous = url()->previous();

            if (str_starts_with($previous, url('/'))) {
                session()->put('url.intended', $previous);
            }

            return response()->json([
                'success' => false,
                'message' => 'Please log in to save products to your wishlist.',
                'login_url' => route('login'),
            ], 401);
        }

        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
        ]);

        $existing = Wishlist::where('user_id', $user->id)->where('product_id', $data['product_id'])->first();

        if ($existing) {
            // Removing is always allowed, even if the product was hidden meanwhile
            $existing->delete();
            $inWishlist = false;
            $name = Product::whereKey($data['product_id'])->value('name') ?? 'The product';
        } else {
            $product = Product::active()->find($data['product_id']);

            if (! $product) {
                return response()->json(['success' => false, 'message' => 'Sorry, this product is not available.'], 404);
            }

            try {
                Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);
            } catch (UniqueConstraintViolationException) {
                // Two clicks at the same moment: it is already saved, which is what we wanted
            }

            $inWishlist = true;
            $name = $product->name;
        }

        return response()->json([
            'success' => true,
            'in_wishlist' => $inWishlist,
            'count' => $user->wishlistProducts()->active()->count(),
            'message' => $inWishlist
                ? "{$name} was added to your wishlist."
                : "{$name} was removed from your wishlist.",
        ]);
    }

    /** DELETE /wishlist : empties the whole wishlist */
    public function clear(Request $request): JsonResponse
    {
        $request->user()->wishlists()->delete();

        return response()->json([
            'success' => true,
            'count' => 0,
            'message' => 'Your wishlist was cleared.',
        ]);
    }
}