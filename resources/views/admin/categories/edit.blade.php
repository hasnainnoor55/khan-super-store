@extends('layouts.admin')

@section('title', 'Edit ' . $category->name . ' | Admin')
@section('page_title', 'Edit category')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-kss-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> All categories</a>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="btn btn-kss-outline btn-sm">
                <i class="fa-solid fa-boxes-stacked"></i> {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}
            </a>
            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal"
                    data-delete-url="{{ route('admin.categories.destroy', $category->id) }}"
                    data-delete-name="{{ $category->name }}"
                    data-delete-text="A category can only be deleted when it has no products. If it has products, deactivate it instead.">
                <i class="fa-regular fa-trash-can"></i> Delete
            </button>
        </div>
    </div>

    @include('admin.categories._form')
    @include('admin.partials.confirm-delete')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush