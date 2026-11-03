{{-- Shared by "Add category" and "Edit category" --}}
@php
    $isEdit = $category->exists;
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}"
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

        <div class="col-xl-8">
            <div class="admin-card">
                <div class="admin-card-head"><h3 class="admin-card-title">Category details</h3></div>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" maxlength="255"
                               class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Dairy & Eggs"
                               data-slug-source="#slug" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="icon" class="form-label fw-semibold">Emoji icon</label>
                        <input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon) }}" maxlength="20"
                               class="form-control @error('icon') is-invalid @enderror" placeholder="🥛">
                        @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="slug" class="form-label fw-semibold">URL name (slug)</label>
                        <div class="input-group">
                            <span class="input-group-text">/categories/</span>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" maxlength="255"
                                   class="form-control @error('slug') is-invalid @enderror" placeholder="made automatically from the name">
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-text">Lowercase letters, numbers and hyphens.</div>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" rows="3" maxlength="1000"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Shown on the category page">{{ old('description', $category->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="sort_order" class="form-label fw-semibold">Sort order</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                               min="0" max="9999" step="1" class="form-control @error('sort_order') is-invalid @enderror">
                        @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Smaller numbers come first.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="admin-card mb-3 mb-lg-4">
                <div class="admin-card-head"><h3 class="admin-card-title">Category image</h3></div>

                <div class="admin-image-preview admin-image-preview--wide mb-3" id="imagePreview">
                      <x-media :src="$category->image ? $category->thumb_url : null"
                             :alt="$category->name ?: 'Category image'"
                             :emoji="$category->icon"
                             :theme="$category->slug" />
                </div>

                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('image') is-invalid @enderror" data-image-input="#imagePreview">
                @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                <div class="form-text">JPG, PNG or WebP, up to 3 MB. Best size: 1200 x 900 px (4:3).</div>

                @if ($isEdit && $category->image)
                    <div class="form-check mt-3">
                        <input type="hidden" name="remove_image" value="0">
                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1" @checked(old('remove_image'))>
                        <label class="form-check-label" for="remove_image">Delete the current image</label>
                    </div>
                @endif
            </div>

            <div class="admin-card mb-3 mb-lg-4">
                <div class="admin-card-head"><h3 class="admin-card-title">Visibility</h3></div>

                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $category->is_active))>
                    <label class="form-check-label fw-semibold" for="is_active">Active (visible in the shop)</label>
                </div>
                <p class="small text-muted mt-2 mb-0">When a category is inactive, its products are hidden from the shop too.</p>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-kss btn-lg"><i class="fa-solid fa-floppy-disk"></i> {{ $isEdit ? 'Save changes' : 'Add category' }}</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-kss-outline">Cancel</a>
            </div>
        </div>
    </div>
</form>