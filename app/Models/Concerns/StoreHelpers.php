<?php

namespace App\Models\Concerns;

use App\Services\ImageStorage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait StoreHelpers
{
    /**
     * Converts a stored image value into a usable URL.
     *  - empty                → professional fallback image
     *  - http(s)://...        → external demo image URL (used as-is)
     *  - images/...           → file inside /public/images
     *  - anything else        → file uploaded to storage/app/public
     */
    protected function resolveImageUrl(?string $path): string
    {
        if (blank($path)) {
            return asset('images/placeholder.svg');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    /** The small version of an uploaded image (falls back to the full image when there is none). */
    protected function resolveThumbUrl(?string $path): string
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return $this->resolveImageUrl($path);
        }

        $thumb = ImageStorage::thumbPath($path);

        return Storage::disk('public')->exists($thumb)
            ? Storage::disk('public')->url($thumb)
            : $this->resolveImageUrl($path);
    }

    /** Formats a number as Pakistani Rupees, e.g. Rs. 1,250 */
    protected function formatMoney(float|int|string|null $amount): string
    {
        return 'Rs. ' . number_format((float) $amount, 0);
    }
}