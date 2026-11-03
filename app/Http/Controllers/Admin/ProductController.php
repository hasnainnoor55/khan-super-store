<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest first',
        'name' => 'Name (A to Z)',
        'price_asc' => 'Price: Low to High',
        'price_desc' => 'Price: High to Low',
        'stock_asc' => 'Stock: Lowest first',
    ];

    public function __construct(private ImageStorage $images)
    {
    }

    /** GET /admin/products */
    public function index(Request $request): View
    {
        $text = fn (string $key): string => is_string($value = $request->query($key)) ? trim($value) : '';

        $search = Str::limit($text('search'), 60, '');
        $categoryId = ctype_digit($text('category')) && $text('category') !== '' ? (int) $text('category') : null;
        $status = in_array($text('status'), ['active', 'inactive'], true) ? $text('status') : null;
        $stock = in_array($text('stock'), ['in', 'low', 'out'], true) ? $text('stock') : null;
        $featured = $request->boolean('featured');
        $sort = array_key_exists($text('sort'), self::SORTS) ? $text('sort') : 'newest';

        $low = Product::LOW_STOCK_LIMIT;

        $products = Product::query()
            ->with('category:id,name,icon,slug')
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';
                $q->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('slug', 'like', $like));
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($stock === 'out', fn ($q) => $q->where('stock', '<=', 0))
            ->when($stock === 'low', fn ($q) => $q->where('stock', '>', 0)->where('stock', '<=', $low))
            ->when($stock === 'in', fn ($q) => $q->where('stock', '>', $low))
            ->when($featured, fn ($q) => $q->where('is_featured', true))
            ->when($sort === 'newest', fn ($q) => $q->orderByDesc('id'))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->when($sort === 'price_asc', fn ($q) => $q->orderBy('price')->orderBy('name'))
            ->when($sort === 'price_desc', fn ($q) => $q->orderByDesc('price')->orderBy('name'))
            ->when($sort === 'stock_asc', fn ($q) => $q->orderBy('stock')->orderBy('name'))
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'inactive' => Product::where('is_active', false)->count(),
            'low' => Product::where('stock', '>', 0)->where('stock', '<=', $low)->count(),
            'out' => Product::where('stock', '<=', 0)->count(),
        ];

        $categories = Category::ordered()->get(['id', 'name', 'icon']);

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'summary' => $summary,
            'sorts' => self::SORTS,
            'filters' => compact('search', 'categoryId', 'status', 'stock', 'featured', 'sort'),
        ]);
    }

    /** GET /admin/products/create */
    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product(['is_active' => true, 'stock' => 0]),
            'categories' => Category::ordered()->get(['id', 'name', 'icon']),
        ]);
    }

    /** POST /admin/products */
    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] ??= $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), 'products');
        }

        $product = Product::create($data);

        return redirect()->route('admin.products.edit', $product->id)
            ->with('success', "{$product->name} was added to the shop.");
    }

    /** GET /admin/products/{product}/edit */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::ordered()->get(['id', 'name', 'icon']),
        ]);
    }

    /** PUT /admin/products/{product} */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] ??= $product->slug;          // empty slug keeps the current one

        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), 'products');   // replace
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;                                                        // delete
        }

        $product->update($data);

        // The old file is removed only after the new data is saved
        if (array_key_exists('image', $data)) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.products.edit', $product->id)
            ->with('success', "{$product->name} was updated.");
    }

    /** DELETE /admin/products/{product} */
      /** DELETE /admin/products/{product} */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $image = $product->image;
        $galleryPaths = $product->images()->pluck('path')->all();

        // Old orders keep their own copy of the name, price and image
        $product->delete();

        $this->images->delete($image);
        foreach ($galleryPaths as $path) {
            $this->images->delete($path);
        }

        return redirect()->route('admin.products.index')->with('success', "{$name} was deleted.");
    }

    /** PATCH /admin/products/{product}/toggle  { field, value }  (used by the switches) */
    public function toggle(Request $request, Product $product): JsonResponse
    {
        $field = $request->input('field');

        if (! in_array($field, ['is_active', 'is_featured'], true)) {
            return response()->json(['success' => false, 'message' => 'Invalid field.'], 422);
        }

        $product->update([$field => $request->boolean('value')]);

        $message = $field === 'is_active'
            ? ($product->is_active ? 'is now active in the shop.' : 'is now hidden from the shop.')
            : ($product->is_featured ? 'is now a featured product.' : 'is no longer featured.');

        return response()->json([
            'success' => true,
            'value' => (bool) $product->{$field},
            'message' => "{$product->name} {$message}",
        ]);
    }

    /** Form data ready to save (checkboxes become true/false, image fields removed). */
    private function payload(ProductRequest $request): array
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}