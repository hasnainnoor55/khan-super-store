@extends('layouts.admin')

@section('title', 'Categories | Admin')
@section('page_title', 'Categories')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <p class="text-muted mb-0">Deactivating a category also hides all its products from the shop.</p>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-kss"><i class="fa-solid fa-plus"></i> Add category</a>
</div>

<div class="admin-card">
    @if ($categories->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-layer-group fs-2 mb-2 d-block"></i>
            No categories yet.
        </div>
    @else
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">Image</th>
                        <th>Category</th>
                        <th class="text-center">Products</th>
                        <th class="text-center">Order</th>
                        <th class="text-center">Active</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>
                                <span class="admin-thumb">
                                    <x-media :src="$category->image ? $category->image_url : null"
                                             :alt="$category->name"
                                             :emoji="$category->icon"
                                             :theme="$category->slug" />
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="fw-semibold">{{ $category->icon }} {{ $category->name }}</a>
                                <div class="small text-muted">/categories/{{ $category->slug }}</div>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.products.index', ['category' => $category->id]) }}">{{ $category->products_count }}</a>
                            </td>
                            <td class="text-center">{{ $category->sort_order }}</td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block m-0">
                                    <input class="form-check-input" type="checkbox" role="switch" aria-label="Active"
                                           data-toggle-url="{{ route('admin.categories.toggle', $category->id) }}" data-field="is_active"
                                           @checked($category->is_active)>
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('categories.show', $category->slug) }}" target="_blank" rel="noopener" class="admin-icon-btn" title="View in store"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="admin-icon-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <button type="button" class="admin-icon-btn admin-icon-btn--danger" title="Delete"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-delete-url="{{ route('admin.categories.destroy', $category->id) }}"
                                        data-delete-name="{{ $category->name }}"
                                        data-delete-text="A category can only be deleted when it has no products. If it has products, deactivate it instead."><i class="fa-regular fa-trash-can"></i></button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@include('admin.partials.confirm-delete')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush