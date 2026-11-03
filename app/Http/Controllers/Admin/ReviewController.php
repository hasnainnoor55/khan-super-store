<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /** GET /admin/reviews */
    public function index(Request $request): View
    {
        $text = fn (string $key): string => is_string($value = $request->query($key)) ? trim($value) : '';

        $search = Str::limit($text('search'), 60, '');
        $status = in_array($text('status'), ['visible', 'hidden'], true) ? $text('status') : null;
        $rating = in_array($text('rating'), ['1', '2', '3', '4', '5'], true) ? (int) $text('rating') : null;

        $reviews = Review::query()
            ->with(['product:id,name,slug', 'user:id,name,email'])
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';

                $q->where(function ($q) use ($like) {
                    $q->where('comment', 'like', $like)
                        ->orWhereHas('product', fn ($p) => $p->where('name', 'like', $like))
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like));
                });
            })
            ->when($status === 'visible', fn ($q) => $q->where('is_approved', true))
            ->when($status === 'hidden', fn ($q) => $q->where('is_approved', false))
            ->when($rating, fn ($q) => $q->where('rating', $rating))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total' => Review::count(),
            'visible' => Review::where('is_approved', true)->count(),
            'hidden' => Review::where('is_approved', false)->count(),
            'average' => round((float) Review::where('is_approved', true)->avg('rating'), 1),
        ];

        return view('admin.reviews.index', compact('reviews', 'summary', 'search', 'status', 'rating'));
    }

    /** PATCH /admin/reviews/{review}/toggle  { value }  (the visible switch) */
    public function toggle(Request $request, Review $review): JsonResponse
    {
        $review->update(['is_approved' => $request->boolean('value')]);

        return response()->json([
            'success' => true,
            'value' => (bool) $review->is_approved,
            'message' => $review->is_approved
                ? 'The review is now visible in the shop.'
                : 'The review is now hidden from the shop.',
        ]);
    }

    /** DELETE /admin/reviews/{review} */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'The review was deleted.');
    }
}