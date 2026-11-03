<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'comment',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_approved' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Keep the product's average rating and review count up to date
        static::saved(fn (Review $review) => static::refreshProductRating($review->product_id));
        static::deleted(fn (Review $review) => static::refreshProductRating($review->product_id));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /** Recalculates rating_avg and reviews_count of a product (visible reviews only). */
    public static function refreshProductRating(int $productId): void
    {
        $stats = static::query()
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->selectRaw('COUNT(*) as total, AVG(rating) as average')
            ->first();

        DB::table('products')->where('id', $productId)->update([
            'reviews_count' => (int) $stats->total,
            'rating_avg' => $stats->total ? round((float) $stats->average, 2) : 0,
        ]);
    }

    /**
     * Only a customer whose order for this product has been DELIVERED (status "completed")
     * may review it. That makes every review a verified purchase.
     */
    public static function canReview(User $user, Product $product): bool
    {
        return OrderItem::query()
            ->where('product_id', $product->id)
            ->whereHas('order', fn ($order) => $order
                ->where('user_id', $user->id)
                ->where('status', Order::STATUS_COMPLETED))
            ->exists();
    }
}