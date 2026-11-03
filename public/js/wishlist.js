/* =====================================================================
   KHAN SUPER STORE: wishlist
   Heart buttons everywhere + the /wishlist page actions.
   ===================================================================== */
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const routes = () => window.KSS_ROUTES || {};
    const wishlistBase = () => routes().wishlist || '/wishlist';
    const cartBase = () => routes().cart || '/cart';

    /** Navbar heart badge */
    function setBadge(count) {
        const badge = $('#wishlistCount');
        if (!badge) return;

        count = Math.max(0, parseInt(count, 10) || 0);
        badge.textContent = count;
        badge.hidden = count < 1;

        badge.classList.remove('bump');
        void badge.offsetWidth; // restart the animation
        badge.classList.add('bump');
    }

    /** Colours every heart / wishlist button of one product (the same product can be on the page twice). */
    function paint(productId, active) {
        document.querySelectorAll(`[data-wishlist="${productId}"]`).forEach((button) => {
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', String(active));

            const icon = button.querySelector('i.fa-heart');
            if (icon) {
                icon.classList.toggle('fa-solid', active);
                icon.classList.toggle('fa-regular', !active);
            }

            const label = button.querySelector('[data-wishlist-label]');
            if (label) label.textContent = active ? 'In your Wishlist' : 'Add to Wishlist';

            button.classList.remove('pop');
            void button.offsetWidth;
            button.classList.add('pop');
        });
    }

    /* ---------------- Heart buttons ---------------- */
    document.addEventListener('click', async (e) => {
        const button = e.target.closest('[data-wishlist]');
        if (!button || button.disabled) return;
        e.preventDefault();

        const id = parseInt(button.dataset.wishlist, 10);
        if (!id) return;

        button.disabled = true;

        try {
            const data = await KSS.request(`${wishlistBase()}/toggle`, { method: 'POST', body: { product_id: id } });

            paint(id, data.in_wishlist);
            setBadge(data.count);
            KSS.toast(data.message, 'success');

            // On the wishlist page an un-hearted product leaves the list
            const item = button.closest('[data-wishlist-item]');
            if (item && !data.in_wishlist) {
                item.classList.add('is-removing');
                setTimeout(() => {
                    item.remove();
                    if (!document.querySelector('[data-wishlist-item]')) window.location.reload();
                }, 350);
            }
        } catch (error) {
            if (error.status === 401) {
                KSS.toast(error.message || 'Please log in to use your wishlist.', 'info');
                setTimeout(() => { window.location.href = (error.data && error.data.login_url) || '/login'; }, 1200);
            } else {
                KSS.toast(error.message, 'error');
            }
        } finally {
            button.disabled = false;
        }
    });

    /* ---------------- Wishlist page: clear, add all ---------------- */
    document.addEventListener('click', async (e) => {
        // Clear wishlist
        if (e.target.closest('[data-wishlist-clear]')) {
            if (!window.confirm('Remove all products from your wishlist?')) return;

            try {
                await KSS.request(wishlistBase(), { method: 'DELETE' });
                window.location.reload();
            } catch (error) {
                KSS.toast(error.message, 'error');
            }
            return;
        }

        // Add every in-stock product on the page to the cart (one of each)
        const addAll = e.target.closest('[data-wishlist-add-all]');
        if (!addAll || addAll.classList.contains('is-busy')) return;

        const buttons = [...document.querySelectorAll('[data-wishlist-item] [data-add-to-cart]:not([disabled])')];
        if (!buttons.length) {
            KSS.toast('None of these products are in stock right now.', 'warning');
            return;
        }

        const original = addAll.innerHTML;
        addAll.classList.add('is-busy');
        addAll.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Adding...';

        let added = 0;
        let failed = 0;
        let last = null;

        for (const button of buttons) {
            try {
                last = await KSS.request(`${cartBase()}/add`, {
                    method: 'POST',
                    body: { product_id: parseInt(button.dataset.addToCart, 10), quantity: 1 },
                });
                added++;
            } catch (error) {
                failed++;
            }
        }

        if (last) KSS.updateCartCount(last.count);

        addAll.classList.remove('is-busy');
        addAll.innerHTML = original;

        if (added > 0) {
            KSS.toast(`${added} ${added === 1 ? 'product was' : 'products were'} added to your cart.` + (failed ? ` ${failed} could not be added.` : ''), failed ? 'warning' : 'success');
        } else {
            KSS.toast('Sorry, nothing could be added to your cart.', 'error');
        }
    });
})();