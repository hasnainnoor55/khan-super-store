@extends('layouts.admin')

@section('title', 'Products | Admin')
@section('page_title', 'Products')

@section('content')
@php
    $hasFilters = $filters['search'] !== '' || $filters['categoryId'] || $filters['status'] || $filters['stock'] || $filters['featured'] || $filters['sort'] !== 'newest';
@endphp

{{-- ============ Summary + add ============ --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div class="d-flex flex-wrap gap-2">
        <span class="admin-pill"><strong>{{ $summary['total'] }}</strong> products</span>
        <span class="admin-pill admin-pill--green"><strong>{{ $summary['active'] }}</strong> active</span>
        <span class="admin-pill"><strong>{{ $summary['inactive'] }}</strong> hidden</span>
        <span class="admin-pill admin-pill--amber"><strong>{{ $summary['low'] }}</strong> low stock</span>
        <span class="admin-pill admin-pill--red"><strong>{{ $summary['out'] }}</strong> out of stock</span>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-kss"><i class="fa-solid fa-plus"></i> Add product</a>
</div>

{{-- ============ Filters ============ --}}
<div class="admin-card mb-3">
    <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filters">
        <div class="admin-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="search" value="{{ $filters['search'] }}" maxlength="60" class="form-control"
                   placeholder="Search by name or slug" aria-label="Search products">
        </div>

        <div>
            <label for="category" class="form-label small mb-1">Category</label>
            <select name="category" id="category" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($filters['categoryId'] === $category->id)>{{ $category->icon }} {{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="status" class="form-label small mb-1">Status</label>
            <select name="status" id="status" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="active" @selected($filters['status'] === 'active')>Active</option>
                <option value="inactive" @selected($filters['status'] === 'inactive')>Hidden</option>
            </select>
        </div>

        <div>
            <label for="stock" class="form-label small mb-1">Stock</label>
            <select name="stock" id="stock" class="form-select form-select-sm">
                <option value="">All</option>
                <option value="in" @selected($filters['stock'] === 'in')>In stock</option>
                <option value="low" @selected($filters['stock'] === 'low')>Low stock</option>
                <option value="out" @selected($filters['stock'] === 'out')>Out of stock</option>
            </select>
        </div>

        <div>
            <label for="sort" class="form-label small mb-1">Sort</label>
            <select name="sort" id="sort" class="form-select form-select-sm">
                @foreach ($sorts as $value => $label)
                    <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-check mb-1">
            <input class="form-check-input" type="checkbox" name="featured" id="featuredOnly" value="1" @checked($filters['featured'])>
            <label class="form-check-label small" for="featuredOnly">Featured only</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kss btn-sm"><i class="fa-solid fa-filter"></i> Filter</button>
            @if ($hasFilters)
                <a href="{{ route('admin.products.index') }}" class="btn btn-kss-outline btn-sm">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- ============ Table ============ --}}
<div class="admin-card">
    <div class="admin-card-head">
        <h3 class="admin-card-title">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}</h3>
    </div>

    @if ($products->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-box-open fs-2 mb-2 d-block"></i>
            No products match your filters.
            <div class="mt-2"><a href="{{ route('admin.products.index') }}" class="btn btn-kss btn-sm">Reset filters</a></div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 70px;">Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th class="text-center">Featured</th>
                        <th class="text-center">Active</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <span class="admin-thumb">
                                                                      <x-media :src="$product->image ? $product->thumb_url : null"
                                             :alt="$product->name"
                                             :emoji="$product->category?->icon"
                                             :theme="$product->category?->slug" />
                                </span>
                            </td>
                            <td style="min-width: 190px;">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="fw-semibold">{{ $product->name }}</a>
                                <div class="small text-muted">
                                    {{ $product->unit }}@if ($product->unit) &middot; @endif<span class="text-break">/{{ $product->slug }}</span>
                                </div>
                            </td>
                            <td class="small text-nowrap">{{ $product->category?->icon }} {{ $product->category?->name }}</td>
                            <td class="text-nowrap">
                                <span class="fw-semibold">{{ $product->formatted_price }}</span>
                                @if ($product->old_price)
                                    <div class="small text-muted"><del>{{ $product->formatted_old_price }}</del> <span class="text-danger">-{{ $product->discount }}%</span></div>
                                @endif
                            </td>
                            <td>
                                @php
                                    $stockTone = match ($product->stock_status) {
                                        'out_of_stock' => 'danger',
                                        'low_stock' => 'warning',
                                        default => 'success',
                                    };
                                @endphp
                                <span class="badge text-bg-{{ $stockTone }}">{{ $product->stock }}</span>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" aria-label="Featured"
                                           data-toggle-url="{{ route('admin.products.toggle', $product->id) }}" data-field="is_featured"
                                           @checked($product->is_featured)>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" aria-label="Active"
                                           data-toggle-url="{{ route('admin.products.toggle', $product->id) }}" data-field="is_active"
                                           @checked($product->is_active)>
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="admin-icon-btn" title="View in store"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="admin-icon-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <button type="button" class="admin-icon-btn admin-icon-btn--danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-delete-url="{{ route('admin.products.destroy', $product->id) }}"
                                        data-delete-name="{{ $product->name }}"
                                        data-delete-text="Old orders keep their details. To hide a product without deleting it, switch it to inactive instead."><i class="fa-regular fa-trash-can"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        @endif
    @endif
</div>

@include('admin.partials.confirm-delete')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush