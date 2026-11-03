<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    /** sort value => label */
    public const SORTS = [
        '' => 'Default',
        'newest' => 'Newest',
        'popular' => 'Most Popular',
        'price_asc' => 'Price: Low to High',
        'price_desc' => 'Price: High to Low',
    ];

    /** /shop : listing with search, filters and sorting */
    public function index(Request $request)
    {
        // Read query values safely
        $text = fn (string $key): string =>
            is_string($v = $request->query($key))
                ? trim($v)
                : '';

        $number = fn (string $key): ?float =>
            is_numeric($v = $request->query($key))
                && (float) $v >= 0
                ? min((float) $v, 10000000)
                : null;

        $filters = [
            'search' => Str::limit($text('search'), 80, ''),
            'category' => $text('category'),
            'min_price' => $number('min_price'),
            'max_price' => $number('max_price'),

            'discount' => $request->boolean('discount'),
            'featured' => $request->boolean('featured'),

            'availability' =>
                in_array(
                    $text('availability'),
                    ['in_stock', 'out_of_stock'],
                    true
                )
                    ? $text('availability')
                    : '',

            'sort' =>
                array_key_exists($text('sort'), self::SORTS)
                    ? $text('sort')
                    : '',
        ];

        // If minimum price is greater than maximum price, swap them.
        if (
            $filters['min_price'] !== null &&
            $filters['max_price'] !== null &&
            $filters['min_price'] > $filters['max_price']
        ) {
            [
                $filters['min_price'],
                $filters['max_price']
            ] = [
                $filters['max_price'],
                $filters['min_price']
            ];
        }

        // Main product query
        $query = Product::active()
            ->with('category')
            ->filter($filters);

        // Sorting / search relevance
        if ($filters['sort'] !== '') {
            $query->sortBy($filters['sort']);
        } elseif ($filters['search'] !== '') {
            $query
                ->relevance($filters['search'])
                ->orderBy('id');
        } else {
            $query->orderBy('id');
        }

        // Pagination
        $products = $query
            ->paginate(12)
            ->withQueryString();

        // Categories
        $categories = Category::active()
            ->ordered()
            ->withCount([
                'products' => fn ($q) =>
                    $q->where('is_active', true)
            ])
            ->get();

        // Price range
        $priceRange = [
            'min' => (int) floor(
                (float) Product::active()->min('price')
            ),

            'max' => (int) ceil(
                (float) Product::active()->max('price')
            ),
        ];

        // Remove individual filters for chips
        $without = fn (array $keys) =>
            route(
                'shop',
                Arr::except(
                    $request->query(),
                    array_merge($keys, ['page'])
                )
            );

        $money = fn (float $n) =>
            'Rs. ' . number_format($n, 0);

        $activeFilters = [];

        // Search chip
        if ($filters['search'] !== '') {
            $activeFilters[] = [
                'label' => 'Search: “' . $filters['search'] . '”',
                'url' => $without(['search']),
            ];
        }

        // Category chip
        if ($filters['category'] !== '') {
            $activeFilters[] = [
                'label' =>
                    $categories->firstWhere(
                        'slug',
                        $filters['category']
                    )?->name
                    ?? $filters['category'],

                'url' => $without(['category']),
            ];
        }

        // Price chip
        if (
            $filters['min_price'] !== null ||
            $filters['max_price'] !== null
        ) {
            $label = match (true) {
                $filters['min_price'] !== null &&
                $filters['max_price'] !== null =>
                    $money($filters['min_price'])
                    . ' to '
                    . $money($filters['max_price']),

                $filters['min_price'] !== null =>
                    'From ' . $money($filters['min_price']),

                default =>
                    'Up to ' . $money($filters['max_price']),
            };

            $activeFilters[] = [
                'label' => $label,
                'url' => $without([
                    'min_price',
                    'max_price'
                ]),
            ];
        }

        // Discount chip
        if ($filters['discount']) {
            $activeFilters[] = [
                'label' => 'On discount',
                'url' => $without(['discount']),
            ];
        }

        // Featured chip
        if ($filters['featured']) {
            $activeFilters[] = [
                'label' => 'Featured',
                'url' => $without(['featured']),
            ];
        }

        // Availability chip
        if ($filters['availability'] !== '') {
            $activeFilters[] = [
                'label' =>
                    $filters['availability'] === 'in_stock'
                        ? 'In stock'
                        : 'Out of stock',

                'url' => $without(['availability']),
            ];
        }

        return view('shop.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $filters,
            'activeFilters' => $activeFilters,
            'sorts' => self::SORTS,
            'priceRange' => $priceRange,
        ]);
    }
}