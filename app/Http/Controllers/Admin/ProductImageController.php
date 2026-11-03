<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductImagesRequest;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

/** Extra (gallery) photos of a product. */
class ProductImageController extends Controller
{
    public const MAX_EXTRA = 5;

    public function __construct(private ImageStorage $images)
    {
    }

    /** POST /admin/products/{product}/images */
    public function store(ProductImagesRequest $request, Product $product): RedirectResponse
    {
        $room = self::MAX_EXTRA - $product->images()->count();

        if ($room <= 0) {
            return back()->with('error', 'This product already has ' . self::MAX_EXTRA . ' gallery images. Delete one first.');
        }

        $uploaded = $request->file('images', []);
        $files = array_slice($uploaded, 0, $room);
        $order = (int) $product->images()->max('sort_order') + 1;

        foreach ($files as $file) {
            $path = $this->images->store($file, 'products', 'images');

            $product->images()->create(['path' => $path, 'sort_order' => $order++]);
        }

        $skipped = count($uploaded) - count($files);

        return redirect()->to(route('admin.products.edit', $product->id) . '#gallery')
            ->with('success', count($files) . ' ' . (count($files) === 1 ? 'image was' : 'images were') . ' added to the gallery.'
                . ($skipped > 0 ? " {$skipped} skipped because the limit is " . self::MAX_EXTRA . '.' : ''));
    }

    /** PATCH /admin/products/{product}/images/{image}/main : swaps it with the main image */
    public function makeMain(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        DB::transaction(function () use ($product, $image) {
            $oldMain = $product->image;

            $product->update(['image' => $image->path]);

            if ($oldMain) {
                $image->update(['path' => $oldMain]);   // the old main photo takes its place
            } else {
                $image->delete();
            }
        });

        return redirect()->to(route('admin.products.edit', $product->id) . '#gallery')
            ->with('success', 'The main image was changed.');
    }

    /** DELETE /admin/products/{product}/images/{image} */
    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $path = $image->path;
        $image->delete();
        $this->images->delete($path);

        return redirect()->to(route('admin.products.edit', $product->id) . '#gallery')
            ->with('success', 'The image was deleted.');
    }
}