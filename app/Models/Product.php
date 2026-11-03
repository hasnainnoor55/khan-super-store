<?php

namespace App\Models;

use App\Models\Concerns\StoreHelpers;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, StoreHelpers;

    public const LOW_STOCK_LIMIT = 5;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'unit',
        'price',
        'old_price',
        'discount',
        'image',
        'stock',
        'sold_count',
        'is_featured',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'discount' => 'integer',
            'stock' => 'integer',
            'sold_count' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Discount % is always calculated from old_price and price.
        static::saving(function (Product $product) {
            if ($product->old_price && (float) $product->old_price > (float) $product->price) {
                $product->discount = (int) round(
                    (((float) $product->old_price - (float) $product->price) / (float) $product->old_price) * 100
                );
            } else {
                $product->discount = 0;
            }
        });
    }

    /** Use /products/{slug} instead of /products/{id} */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /* ---------------- Relationships ---------------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    /** Extra gallery photos, in order. */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /* ---------------- Scopes ---------------- */

    /** Active product that also belongs to an active category. */
    public function scopeActive($query)
    {
        return $query->where('products.is_active', true)
            ->whereHas('category', fn ($category) => $category->where('is_active', true));
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Search by product name, description or category name.
     * Every word must match somewhere, so "daal moong" finds "Moong Daal".
     */
    public function scopeSearch($query, ?string $term)
    {
        $words = collect(preg_split('/\s+/', trim((string) $term), -1, PREG_SPLIT_NO_EMPTY))->take(6);

        foreach ($words as $word) {
            $like = '%' . addcslashes($word, '%_\\') . '%';

            $query->where(function ($q) use ($like) {
                $q->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
            });
        }

        return $query;
    }

    /** Puts products whose NAME matches the search term first. */
    public function scopeRelevance($query, ?string $term)
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $escaped = addcslashes($term, '%_\\');

        return $query->orderByRaw(
            'CASE WHEN name LIKE ? THEN 0 WHEN name LIKE ? THEN 1 ELSE 2 END',
            [$escaped . '%', '%' . $escaped . '%']
        );
    }

    /** Shop filters: search, category, price range, discount, featured, availability. */
    public function scopeFilter($query, array $filters)
    {
        return $query
            ->search($filters['search'] ?? null)
            ->when(filled($filters['category'] ?? null), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $filters['category'])))
            ->when(isset($filters['min_price']), fn ($q) => $q->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($q) => $q->where('price', '<=', $filters['max_price']))
            ->when(! empty($filters['discount']), fn ($q) => $q->where('discount', '>', 0))
            ->when(! empty($filters['featured']), fn ($q) => $q->where('is_featured', true))
            ->when(($filters['availability'] ?? '') === 'in_stock', fn ($q) => $q->where('stock', '>', 0))
            ->when(($filters['availability'] ?? '') === 'out_of_stock', fn ($q) => $q->where('stock', '<=', 0));
    }

    /** Sorting: price_asc, price_desc, newest, popular (default = catalog order). */
    public function scopeSortBy($query, ?string $sort)
    {
        return match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderBy('id'),
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'popular' => $query->orderByDesc('sold_count')->orderBy('id'),
            default => $query->orderBy('id'),
        };
    }

    /* ---------------- Accessors ---------------- */

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImageUrl($this->image));
    }

    /** Small version of the main image (product cards, search, lists). */
    protected function thumbUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveThumbUrl($this->image));
    }

    protected function inStock(): Attribute
    {
        return Attribute::get(fn () => $this->stock > 0);
    }

    /** in_stock | low_stock | out_of_stock (useful for badge colors) */
    protected function stockStatus(): Attribute
    {
        return Attribute::get(function () {
            if ($this->stock <= 0) {
                return 'out_of_stock';
            }

            return $this->stock <= self::LOW_STOCK_LIMIT ? 'low_stock' : 'in_stock';
        });
    }

    /** Text shown to the customer. */
    protected function stockLabel(): Attribute
    {
        return Attribute::get(function () {
            return match ($this->stock_status) {
                'out_of_stock' => 'Out of Stock',
                'low_stock' => 'Only ' . $this->stock . ' left',
                default => 'In Stock',
            };
        });
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn () => $this->formatMoney($this->price));
    }

    protected function formattedOldPrice(): Attribute
    {
        return Attribute::get(fn () => $this->old_price ? $this->formatMoney($this->old_price) : null);
    }

    /**
     * Every photo of the product for the product page:
     * the main image, the gallery photos added in the admin panel, and any old-style
     * extras named public/images/products/<slug>-2.jpg ... -5.jpg
     */
    protected function galleryUrls(): Attribute
    {
        return Attribute::get(function () {
            $urls = [];

            if ($this->image) {
                $urls[] = $this->image_url;
            }

            foreach ($this->images as $extra) {
                $urls[] = $extra->url;
            }

            for ($i = 2; $i <= 5; $i++) {
                foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                    if (file_exists(public_path("images/products/{$this->slug}-{$i}.{$ext}"))) {
                        $urls[] = asset("images/products/{$this->slug}-{$i}.{$ext}");
                        break;
                    }
                }
            }

            return array_values(array_unique($urls));
        });
    }
}