@extends('layouts.admin')

@section('title', 'Edit ' . $product->name . ' | Admin')
@section('page_title', 'Edit product')

@section('content')
@php
    $extra = $product->images;
    $room = max(0, \App\Http\Controllers\Admin\ProductImageController::MAX_EXTRA - $extra->count());
@endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('admin.products.index') }}" class="btn btn-kss-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> All products</a>

        <div class="d-flex gap-2">
            <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="btn btn-kss-outline btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View in store
            </a>
            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal"
                    data-delete-url="{{ route('admin.products.destroy', $product->id) }}"
                    data-delete-name="{{ $product->name }}"
                    data-delete-text="Old orders keep their details. To hide a product without deleting it, switch it to inactive instead.">
                <i class="fa-regular fa-trash-can"></i> Delete
            </button>
        </div>
    </div>

    @include('admin.products._form')

    {{-- ============ Gallery (separate form, below the main one) ============ --}}
    <div class="admin-card mt-3 mt-lg-4" id="gallery">
        <div class="admin-card-head">
            <div>
                <h3 class="admin-card-title">Gallery images</h3>
                <span class="admin-card-sub">Extra photos shown as thumbnails on the product page ({{ $extra->count() }} of {{ \App\Http\Controllers\Admin\ProductImageController::MAX_EXTRA }})</span>
            </div>
        </div>

        @if ($extra->isNotEmpty())
            <div class="admin-gallery">
                @foreach ($extra as $photo)
                    <div class="admin-gallery-item">
                        <img src="{{ $photo->thumb_url }}" alt="{{ $product->name }} gallery photo {{ $loop->iteration }}" loading="lazy">

                        <div class="admin-gallery-actions">
                            <form method="POST" action="{{ route('admin.products.images.main', [$product->id, $photo->id]) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" title="Make this the main image"><i class="fa-solid fa-star"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product->id, $photo->id]) }}"
                                  onsubmit="return confirm('Delete this image?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Delete this image" class="is-danger"><i class="fa-regular fa-trash-can"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($room > 0)
            <form method="POST" action="{{ route('admin.products.images.store', $product->id) }}" enctype="multipart/form-data">
                @csrf

                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                       class="@error('images') is-invalid @enderror"
                       data-multi-image-input="#galleryPreview" data-max="{{ $room }}">
                @error('images') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                @error('images.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                <div class="dz-previews" id="galleryPreview"></div>

                <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
                    <button type="submit" class="btn btn-kss"><i class="fa-solid fa-upload"></i> Upload to gallery</button>
                    <span class="small text-muted">You can add {{ $room }} more {{ \Illuminate\Support\Str::plural('image', $room) }}. Photos are resized and compressed automatically.</span>
                </div>
            </form>
        @else
            <div class="alert alert-secondary mb-0">The gallery is full. Delete a photo to add a new one.</div>
        @endif
    </div>

    @include('admin.partials.confirm-delete')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-forms.js') }}?v={{ @filemtime(public_path('js/admin-forms.js')) }}"></script>
@endpush