{{-- Shared by "Add product" and "Edit product" --}}
@php
    $isEdit = $product->exists;
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
            <i class="fa-solid fa-circle-exclamation mt-1"></i>
            <div>Please fix the highlighted fields and save again.</div>
        </div>
    @endif

    <div class="row g-3 g-lg-4">

        {{-- ============ Left ============ --}}
        <div class="col-xl-8">

            <div class="admin-card mb-3 mb-lg-4">
                <div class="admin-card-head"><h3 class="admin-card-title">Product details</h3></div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Choose a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->icon }} {{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="unit" class="form-label fw-semibold">Pack size / unit</label>
                        <input type="text" name="unit" id="unit" value="{{ old('unit', $product->unit) }}" maxlength="50"
                               class="form-control @error('unit') is-invalid @enderror" placeholder="e.g. 1 kg, 5 Litre, 500 ml">
                        @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="name" class="form-label fw-semibold">Product name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" maxlength="255"
                               class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Basmati Rice"
                               data-slug-source="#slug" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="slug" class="form-label fw-semibold">URL name (slug)</label>
                        <div class="input-group">
                            <span class="input-group-text">/products/</span>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}" maxlength="255"
                                   class="form-control @error('slug') is-invalid @enderror" placeholder="made automatically from the name">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-text">Lowercase letters, numbers and hyphens. Changing it changes the product's web address.</div>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" rows="5" maxlength="5000"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe the product for your customers">{{ old('description', $product->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-head"><h3 class="admin-card-title">Price and stock</h3></div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="price" class="form-label fw-semibold">Price (Rs.) <span class="text-danger">*</span></label>
                        <input type="number" name="price" id="price" value="{{ old('price', $product->price !== null ? (float) $product->price : '') }}"
                               min="1" step="0.01" inputmode="decimal" data-price
                               class="form-control @error('price') is-invalid @enderror" required>
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="old_price" class="form-label fw-semibold">Old price (Rs.)</label>
                        <input type="number" name="old_price" id="old_price" value="{{ old('old_price', $product->old_price !== null ? (float) $product->old_price : '') }}"
                               min="1" step="0.01" inputmode="decimal" data-old-price
                               class="form-control @error('old_price') is-invalid @enderror" placeholder="optional">
                        @error('old_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text fw-semibold text-success" data-discount-preview></div>
                    </div>

                    <div class="col-md-4">
                        <label for="stock" class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock ?? 0) }}"
                               min="0" step="1" inputmode="numeric"
                               class="form-control @error('stock') is-invalid @enderror" required>
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <p class="small text-muted mt-3 mb-0">
                    Fill the <strong>old price</strong> to show a crossed-out price and a discount badge. The discount % is worked out automatically.
                </p>
            </div>
        </div>

        {{-- ============ Right ============ --}}
        <div class="col-xl-4">

            <div class="admin-card mb-3 mb-lg-4">
                <div class="admin-card-head"><h3 class="admin-card-title">Product image</h3></div>

                <div class="admin-image-preview mb-3" id="imagePreview">
                             <x-media :src="$product->image ? $product->thumb_url : null"
                             :alt="$product->name ?: 'Product image'"
                             :emoji="$product->category?->icon"
                             :label="$product->name ?: null"
                             :theme="$product->category?->slug" />
                </div>

                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('image') is-invalid @enderror" data-image-input="#imagePreview">
                @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                <div class="form-text">JPG, PNG or WebP, up to 3 MB. A square photo on a clean background looks best.</div>

                @if ($isEdit && $product->image)
                    <div class="form-check mt-3">
                        <input type="hidden" name="remove_image" value="0">
                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1" @checked(old('remove_image'))>
                        <label class="form-check-label" for="remove_image">Delete the current image</label>
                    </div>
                @endif
            </div>

            <div class="admin-card mb-3 mb-lg-4">
                <div class="admin-card-head"><h3 class="admin-card-title">Visibility</h3></div>

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $product->is_active))>
                    <label class="form-check-label fw-semibold" for="is_active">Active (visible in the shop)</label>
                </div>

                <div class="form-check form-switch">
                    <input type="hidden" name="is_featured" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
                    <label class="form-check-label fw-semibold" for="is_featured">Featured on the homepage</label>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-kss btn-lg"><i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Save changes' : 'Add product' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-kss-outline">Cancel</a>
            </div>
        </div>
    </div>
</form>