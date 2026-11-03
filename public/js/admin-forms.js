/* =====================================================================
   KHAN SUPER STORE: admin forms and lists
   Slug from name, drag-and-drop image upload with preview, discount preview,
   on/off switches, delete confirmation.
   ===================================================================== */
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);

    const MAX_BYTES = 8 * 1024 * 1024;
    const ALLOWED = /^image\/(jpeg|png|webp)$/;
    const readableSize = (bytes) => (bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB');

    /* ---------------- Slug from the name ---------------- */
    const slugify = (text) => text.toString().toLowerCase().trim()
        .replace(/&/g, ' and ')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

    document.querySelectorAll('[data-slug-source]').forEach((source) => {
        const target = $(source.dataset.slugSource);
        if (!target) return;

        // An existing slug (edit page) is never overwritten unless the field is emptied
        let touched = target.value.trim() !== '';

        target.addEventListener('input', () => { touched = target.value.trim() !== ''; });
        source.addEventListener('input', () => {
            if (!touched) target.value = slugify(source.value);
        });
    });

    /* ---------------- Drag-and-drop file inputs ---------------- */
    /** Wraps a plain file input in a drop zone. Returns { zone, info }. */
    function buildDropzone(input) {
        const multiple = input.multiple;
        const zone = document.createElement('label');
        zone.className = 'dropzone';
        zone.innerHTML = `
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <strong>Drag &amp; drop ${multiple ? 'images' : 'an image'} here</strong>
            <span>or click to browse</span>
            <small>JPG, PNG or WebP &middot; up to 8 MB${multiple ? ' each' : ''}</small>
            <small data-dz-info></small>`;

        input.parentNode.insertBefore(zone, input);
        input.classList.add('dropzone-input');
        zone.appendChild(input);

        ['dragenter', 'dragover'].forEach((name) => zone.addEventListener(name, (e) => {
            e.preventDefault();
            zone.classList.add('is-dragover');
        }));
        ['dragleave', 'dragend'].forEach((name) => zone.addEventListener(name, () => zone.classList.remove('is-dragover')));
        zone.addEventListener('drop', (e) => {
            e.preventDefault();
            zone.classList.remove('is-dragover');
            if (e.dataTransfer?.files?.length) {
                input.files = e.dataTransfer.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        return { zone, info: $('[data-dz-info]', zone) };
    }

    /** Keeps only valid files in the input and reports the rest. */
    function filterFiles(input, limit) {
        const valid = [];
        let rejected = 0;

        [...input.files].forEach((file) => {
            if (!ALLOWED.test(file.type)) {
                KSS.toast(`"${file.name}" is not a JPG, PNG or WebP image.`, 'error');
                rejected++;
            } else if (file.size > MAX_BYTES) {
                KSS.toast(`"${file.name}" is larger than 8 MB.`, 'error');
                rejected++;
            } else if (valid.length >= limit) {
                rejected++;
            } else {
                valid.push(file);
            }
        });

        if (valid.length < input.files.length) {
            const transfer = new DataTransfer();
            valid.forEach((file) => transfer.items.add(file));
            input.files = transfer.files;
        }
        if (rejected && valid.length === 0) input.value = '';

        return valid;
    }

    // Single image (product / category main image)
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        const preview = $(input.dataset.imageInput);
        const { zone, info } = buildDropzone(input);

        input.addEventListener('change', () => {
            const [file] = filterFiles(input, 1);
            info.textContent = '';
            if (!file || !preview) return;

            const img = new Image();
            img.alt = 'New image preview';
            img.onload = () => {
                const small = Math.min(img.naturalWidth, img.naturalHeight) < 600;
                info.textContent = `${file.name} · ${img.naturalWidth}×${img.naturalHeight}px · ${readableSize(file.size)}`
                    + (small ? ' · low resolution, it may look blurry' : '');
            };
            img.src = URL.createObjectURL(file);

            preview.innerHTML = '';
            preview.appendChild(img);
            preview.classList.add('has-new');

            const remove = $('input[type="checkbox"][name="remove_image"]');
            if (remove) remove.checked = false;
        });

        if (input.classList.contains('is-invalid')) zone.classList.add('is-invalid');
    });

    // Several images (product gallery)
    document.querySelectorAll('[data-multi-image-input]').forEach((input) => {
        const previews = $(input.dataset.multiImageInput);
        const limit = parseInt(input.dataset.max, 10) || 5;
        const { info } = buildDropzone(input);

        input.addEventListener('change', () => {
            const files = filterFiles(input, limit);
            if (previews) previews.innerHTML = '';
            info.textContent = files.length ? `${files.length} ${files.length === 1 ? 'image' : 'images'} ready to upload` : '';

            if (input.files.length > limit) KSS.toast(`Only ${limit} more image(s) can be added.`, 'warning');
            if (!previews) return;

            files.forEach((file) => {
                const figure = document.createElement('figure');
                const img = new Image();
                img.alt = file.name;
                img.src = URL.createObjectURL(file);
                const caption = document.createElement('figcaption');
                caption.textContent = `${file.name} (${readableSize(file.size)})`;
                figure.append(img, caption);
                previews.appendChild(figure);
            });
        });
    });

    /* ---------------- Discount preview ---------------- */
    const price = $('[data-price]');
    const oldPrice = $('[data-old-price]');
    const discountPreview = $('[data-discount-preview]');

    if (price && oldPrice && discountPreview) {
        const update = () => {
            const p = parseFloat(price.value);
            const o = parseFloat(oldPrice.value);
            discountPreview.textContent = (o > p && p > 0) ? `Discount: ${Math.round(((o - p) / o) * 100)}% off` : '';
        };
        price.addEventListener('input', update);
        oldPrice.addEventListener('input', update);
        update();
    }

    /* ---------------- On/off switches in lists ---------------- */
    document.addEventListener('change', async (event) => {
        const input = event.target.closest('[data-toggle-url]');
        if (!input) return;

        const wanted = input.checked;
        input.disabled = true;

        try {
            const data = await KSS.request(input.dataset.toggleUrl, {
                method: 'PATCH',
                body: { field: input.dataset.field, value: wanted },
            });
            input.checked = Boolean(data.value);
            KSS.toast(data.message, 'success');
        } catch (error) {
            input.checked = !wanted;       // put the switch back
            KSS.toast(error.message, 'error');
        } finally {
            input.disabled = false;
        }
    });

    /* ---------------- Delete confirmation modal ---------------- */
    const modal = document.getElementById('deleteModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            if (!button) return;

            modal.querySelector('form').action = button.dataset.deleteUrl;
            modal.querySelector('[data-delete-name]').textContent = button.dataset.deleteName || 'this item';
            modal.querySelector('[data-delete-text]').textContent = button.dataset.deleteText || 'This cannot be undone.';
        });
    }
})();