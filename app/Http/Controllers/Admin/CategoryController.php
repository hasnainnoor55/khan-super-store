<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\ImageStorage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private ImageStorage $images)
    {
    }

    /** GET /admin/categories */
    public function index(): View
    {
        $categories = Category::query()->withCount('products')->ordered()->get();

        return view('admin.categories.index', compact('categories'));
    }

    /** GET /admin/categories/create */
    public function create(): View
    {
        $nextOrder = ((int) Category::max('sort_order')) + 1;

        return view('admin.categories.create', [
            'category' => new Category(['is_active' => true, 'sort_order' => $nextOrder]),
        ]);
    }

    /** POST /admin/categories */
    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] ??= $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), 'categories');
        }

        $category = Category::create($data);

        return redirect()->route('admin.categories.edit', $category->id)
            ->with('success', "{$category->name} category was added.");
    }

    /** GET /admin/categories/{category}/edit */
    public function edit(Category $category): View
    {
        $category->loadCount('products');

        return view('admin.categories.edit', compact('category'));
    }

    /** PUT /admin/categories/{category} */
    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $this->payload($request);
        $data['slug'] ??= $category->slug;

        $oldImage = $category->image;

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->store($request->file('image'), 'categories');
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        $category->update($data);

        if (array_key_exists('image', $data)) {
            $this->images->delete($oldImage);
        }

        return redirect()->route('admin.categories.edit', $category->id)
            ->with('success', "{$category->name} category was updated.");
    }

    /**
     * DELETE /admin/categories/{category}
     * Only an EMPTY category can be deleted: the database would otherwise delete all its products too.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->products()->count();

        if ($count > 0) {
            return back()->with('error', "{$category->name} still has {$count} " . Str::plural('product', $count)
                . '. Move or delete those products first, or simply deactivate the category.');
        }

        $name = $category->name;
        $image = $category->image;

        $category->delete();
        $this->images->delete($image);

        return redirect()->route('admin.categories.index')->with('success', "{$name} category was deleted.");
    }

    /** PATCH /admin/categories/{category}/toggle  { field: is_active, value } */
    public function toggle(Request $request, Category $category): JsonResponse
    {
        if ($request->input('field') !== 'is_active') {
            return response()->json(['success' => false, 'message' => 'Invalid field.'], 422);
        }

        $category->update(['is_active' => $request->boolean('value')]);

        return response()->json([
            'success' => true,
            'value' => (bool) $category->is_active,
            'message' => $category->is_active
                ? "{$category->name} is now visible in the shop."
                : "{$category->name} and its products are now hidden from the shop.",
        ]);
    }

    private function payload(CategoryRequest $request): array
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $i = 2;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}