/* =====================================================================
   KHAN SUPER STORE: shop interactions
   Quantity selector, product gallery (zoom + thumbnails), Quick View.
   ===================================================================== */
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);

    /* ---------------- Quantity selector ---------------- */
    function clampQty(box) {
        const input = $('[data-qty-input]', box);
        const max = parseInt(box.dataset.max, 10) || 1;

        let value = parseInt(input.value, 10);
        if (Number.isNaN(value) || value < 1) value = 1;
        if (value > max) value = max;

        input.value = value;
        $('[data-qty-minus]', box).disabled = input.disabled || value <= 1;
        $('[data-qty-plus]', box).disabled = input.disabled || value >= max;
        return value;
    }

    function initQty(root = document) {
        root.querySelectorAll('[data-qty]').forEach(clampQty);
    }

    document.addEventListener('click', (e) => {
        const minus = e.target.closest('[data-qty-minus]');
        const plus = e.target.closest('[data-qty-plus]');
        if (!minus && !plus) return;

        const box = (minus || plus).closest('[data-qty]');
        const input = $('[data-qty-input]', box);
        const max = parseInt(box.dataset.max, 10) || 1;
        const current = parseInt(input.value, 10) || 1;

        if (plus && current >= max) {
            KSS.toast(`Only ${max} available in stock.`, 'warning');
            return;
        }

        input.value = current + (plus ? 1 : -1);
        clampQty(box);
    });

    document.addEventListener('change', (e) => {
        const input = e.target.closest('[data-qty-input]');
        if (input) clampQty(input.closest('[data-qty]'));
    });

    /** Quantity chosen next to a button (used by Add to Cart in Step 11). */
    function getQuantity(el) {
        const box = el.closest('[data-product-box]');
        const input = box ? $('[data-qty-input]', box) : null;
        return input ? Math.max(1, parseInt(input.value, 10) || 1) : 1;
    }

    /* ---------------- Gallery: thumbnails + zoom ---------------- */
    document.addEventListener('click', (e) => {
        const thumb = e.target.closest('[data-gallery-thumb]');

        if (thumb) {
            const gallery = thumb.closest('[data-gallery]');
            const img = $('.kss-gallery-main img', gallery);
            if (!img) return;

            const target = new URL(thumb.dataset.src, window.location.href).href;
            gallery.querySelectorAll('[data-gallery-thumb]').forEach((t) => t.classList.toggle('active', t === thumb));
            if (img.src === target) return;

            img.classList.add('swapping');
            setTimeout(() => {
                img.addEventListener('load', () => img.classList.remove('swapping'), { once: true });
                img.src = target;
            }, 180);
            return;
        }

        // Tap to zoom on touch devices (mouse devices zoom on hover)
        const main = e.target.closest('.kss-gallery-main');
        if (main && !window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            main.classList.toggle('is-zoom');
        }
    });

    document.addEventListener('pointermove', (e) => {
        const main = e.target.closest?.('.kss-gallery-main');
        if (!main) return;

        const rect = main.getBoundingClientRect();
        main.style.setProperty('--zx', (((e.clientX - rect.left) / rect.width) * 100).toFixed(1) + '%');
        main.style.setProperty('--zy', (((e.clientY - rect.top) / rect.height) * 100).toFixed(1) + '%');
    });

    /* ---------------- Quick View modal ---------------- */
    let quickViewRequest = 0;

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-quick-view]');
        if (!btn) return;
        e.preventDefault();

        const modalEl = $('#quickViewModal');
        const body = $('#quickViewBody');
        if (!modalEl || !body) return;

        const requestId = ++quickViewRequest;
        body.innerHTML = '<div class="qv-loading"><div class="spinner-border text-success mb-3" role="status"></div><div>Loading product...</div></div>';
        bootstrap.Modal.getOrCreateInstance(modalEl).show();

        try {
            const response = await fetch(btn.dataset.quickView, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Request failed');

            const html = await response.text();
            if (requestId !== quickViewRequest) return; // a newer click replaced this one

            body.innerHTML = html;
            initQty(body);
        } catch (error) {
            if (requestId !== quickViewRequest) return;
            body.innerHTML = '<div class="qv-loading"><i class="fa-solid fa-circle-exclamation fs-2 text-danger mb-2"></i><div>Sorry, this product could not be loaded. Please try again.</div></div>';
        }
    });

    /* ---------------- Boot ---------------- */
    window.KSS = Object.assign(window.KSS || {}, { getQuantity, initQty });
    document.addEventListener('DOMContentLoaded', () => initQty());
})();