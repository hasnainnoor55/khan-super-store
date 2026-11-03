<?php

namespace App\Models;

use App\Models\Concerns\StoreHelpers;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** An extra (gallery) photo of a product. */
class ProductImage extends Model
{
    use StoreHelpers;

    protected $fillable = [
        'product_id',
        'path',
        'sort_order',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => $this->resolveImageUrl($this->path));
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(fn () => $this->resolveThumbUrl($this->path));
    }
}