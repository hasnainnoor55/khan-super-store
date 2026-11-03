/* =========================================================
   KHAN SUPER STORE - MAIN JAVASCRIPT
   ========================================================= */

(() => {

    'use strict';


    /* =====================================================
       HELPERS
       ===================================================== */

    const $ = (selector, root = document) =>
        root.querySelector(selector);


    const csrf = () =>
        document.querySelector('meta[name="csrf-token"]')?.content ?? '';


    /* =====================================================
       TOAST
       ===================================================== */

    const TOAST_ICONS = {
        success: 'fa-circle-check',
        error: 'fa-circle-xmark',
        warning: 'fa-triangle-exclamation',
        info: 'fa-circle-info',
    };


    function toast(
        message,
        type = 'success',
        duration = 4000
    ) {

        const box = $('#toastContainer');

        if (!box || !message) return;


        const el = document.createElement('div');

        el.className = `kss-toast kss-toast--${type}`;

        el.setAttribute(
            'role',
            type === 'error' ? 'alert' : 'status'
        );

        el.style.setProperty(
            '--toast-duration',
            `${duration}ms`
        );


        el.innerHTML = `
            <i class="fa-solid ${TOAST_ICONS[type] || TOAST_ICONS.info} kss-toast-icon"></i>

            <div class="kss-toast-body"></div>

            <button type="button"
                    class="kss-toast-close"
                    aria-label="Close">

                <i class="fa-solid fa-xmark"></i>

            </button>
        `;


        el.querySelector('.kss-toast-body')
            .textContent = message;


        const remove = () => {

            el.classList.add('hide');

            el.addEventListener(
                'animationend',
                () => el.remove(),
                { once: true }
            );

        };


        el.querySelector('.kss-toast-close')
            .addEventListener('click', remove);


        setTimeout(remove, duration);


        box.appendChild(el);


        while (box.children.length > 4) {

            box.firstElementChild.remove();

        }

    }


    /* =====================================================
       CART BADGE
       ===================================================== */

    function updateCartCount(count) {

        const badge = $('#cartCount');

        if (!badge) return;


        count = Math.max(
            0,
            parseInt(count, 10) || 0
        );


        badge.textContent = count;

        badge.hidden = count < 1;


        badge.classList.remove('bump');

        void badge.offsetWidth;

        badge.classList.add('bump');

    }


    /* =====================================================
       AJAX REQUEST HELPER
       ===================================================== */

    async function request(
        url,
        {
            method = 'GET',
            body = null,
            headers = {}
        } = {}
    ) {

        const options = {

            method,

            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
                ...headers
            }

        };


        if (method !== 'GET') {

            options.headers['X-CSRF-TOKEN'] = csrf();

        }


        if (body instanceof FormData) {

            options.body = body;

        } else if (body) {

            options.headers['Content-Type'] =
                'application/json';

            options.body = JSON.stringify(body);

        }


        const response = await fetch(
            url,
            options
        );


        const data =
            await response.json().catch(() => ({}));


        if (!response.ok) {

            const error = new Error(
                data.message ||
                'Something went wrong. Please try again.'
            );

            error.status = response.status;

            error.data = data;

            throw error;

        }


        return data;

    }


    /* =====================================================
       MONEY FORMAT
       ===================================================== */

    const formatMoney = (amount) =>

        'Rs. ' +
        new Intl.NumberFormat(
            'en-PK',
            {
                maximumFractionDigits: 0
            }
        ).format(amount);


    /* =====================================================
       SCROLL REVEAL
       ===================================================== */

    let revealObserver = null;


    function reveal(root = document) {

        const items =
            root.querySelectorAll(
                '[data-reveal]:not(.is-visible)'
            );


        if (!items.length) return;


        if (!('IntersectionObserver' in window)) {

            items.forEach((el) =>
                el.classList.add('is-visible')
            );

            return;

        }


        revealObserver ??=
            new IntersectionObserver(

                (entries) => {

                    entries.forEach((entry) => {

                        if (!entry.isIntersecting)
                            return;


                        const el = entry.target;


                        const delay =
                            parseInt(
                                el.dataset.delay,
                                10
                            );


                        if (delay) {

                            el.style.transitionDelay =
                                `${delay}ms`;

                        }


                        el.classList.add(
                            'is-visible'
                        );


                        revealObserver.unobserve(el);

                    });

                },

                {
                    threshold: 0.12,

                    rootMargin:
                        '0px 0px -40px 0px'
                }

            );


        items.forEach((el) =>
            revealObserver.observe(el)
        );

    }


    /* =====================================================
       GLOBAL KSS OBJECT
       ===================================================== */

    window.KSS = {

        toast,

        updateCartCount,

        request,

        formatMoney,

        reveal

    };


    /* =====================================================
       DOM READY
       ===================================================== */

    document.addEventListener(
        'DOMContentLoaded',
        () => {

            /* Scroll Reveal */

            reveal();


            /* Flash Messages */

            Object.entries(
                window.KSS_FLASH || {}
            ).forEach(
                ([type, message]) =>
                    toast(message, type)
            );


            /* Header */

            const header =
                $('#kssHeader');


            /* Back To Top */

            const topBtn =
                $('#backToTop');


            const onScroll = () => {

                const y =
                    window.scrollY;


                header?.classList.toggle(
                    'scrolled',
                    y > 40
                );


                topBtn?.classList.toggle(
                    'show',
                    y > 500
                );

            };


            onScroll();


            window.addEventListener(
                'scroll',
                onScroll,
                {
                    passive: true
                }
            );


            topBtn?.addEventListener(
                'click',
                () => {

                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });

                }
            );


            /* Search Panel */

            const panel =
                $('#searchPanel');


            const toggle =
                $('#searchToggle');


            const input =
                $('#searchInput');


            const setSearch = (open) => {

                if (!panel || !toggle)
                    return;


                panel.classList.toggle(
                    'open',
                    open
                );


                panel.setAttribute(
                    'aria-hidden',
                    String(!open)
                );


                toggle.setAttribute(
                    'aria-expanded',
                    String(open)
                );


                if (open) {

                    setTimeout(
                        () => input?.focus(),
                        250
                    );

                }

            };


            toggle?.addEventListener(
                'click',
                () => {

                    setSearch(
                        !panel.classList.contains(
                            'open'
                        )
                    );

                }
            );


            /* Escape closes search */

            document.addEventListener(
                'keydown',
                (e) => {

                    if (e.key === 'Escape') {

                        setSearch(false);

                    }

                }
            );


            /* Mobile Navigation */

            const nav =
                $('#mainNav');


            nav?.querySelectorAll(
                'a.nav-link:not(.dropdown-toggle), a.dropdown-item, .kss-auth a'
            ).forEach(
                (link) => {

                    link.addEventListener(
                        'click',
                        () => {

                            if (
                                nav.classList.contains(
                                    'show'
                                )
                            ) {

                                bootstrap
                                    .Collapse
                                    .getOrCreateInstance(
                                        nav
                                    )
                                    .hide();

                            }

                        }
                    );

                }
            );

        }
    );


    /* =====================================================
       PAGE LOADER
       ===================================================== */

    const hideLoader = () => {

        const loader =
            $('#kssLoader');


        if (
            !loader ||
            loader.classList.contains('hide')
        ) {

            return;

        }


        loader.classList.add('hide');


        setTimeout(
            () => loader.remove(),
            700
        );

    };


    window.addEventListener(
        'load',
        () => {

            setTimeout(
                hideLoader,
                150
            );

        }
    );


    /* Safety fallback */

    setTimeout(
        hideLoader,
        3500
    );


})();












/* =========================================
   QUANTITY STEPPER + CART UPDATE
========================================= */

function updateQuantityButtons(stepper, value, min, max) {

    const minusButton = stepper.querySelector('[data-qty-minus]');
    const plusButton = stepper.querySelector('[data-qty-plus]');

    if (minusButton) {
        minusButton.disabled = value <= min;
    }

    if (plusButton) {
        plusButton.disabled = value >= max;
    }
}


/* =========================================
   UPDATE CART SUMMARY
========================================= */

function updateCartSummary(cart) {

    const itemsElement = document.querySelector('[data-cart-items]');
    const subtotalElement = document.querySelector('[data-cart-subtotal]');
    const deliveryElement = document.querySelector('[data-cart-delivery]');
    const totalElement = document.querySelector('[data-cart-total]');

    if (itemsElement) {
        itemsElement.textContent = cart.items;
    }

    if (subtotalElement) {
        subtotalElement.textContent = cart.subtotal_formatted;
    }

    if (deliveryElement) {
        deliveryElement.textContent = cart.free_delivery
            ? 'FREE'
            : cart.delivery_formatted;
    }

    if (totalElement) {
        totalElement.textContent = cart.total_formatted;
    }

   window.KSS.updateCartCount(cart.count);
}


/* =========================================
   UPDATE QUANTITY IN LARAVEL
========================================= */

async function updateCartQuantity(stepper, quantity) {

    const productId = stepper.dataset.productId;

    if (!productId) {
        return;
    }

    const input = stepper.querySelector('[data-qty-input]');
    const buttons = stepper.querySelectorAll('button');

    buttons.forEach(button => {
        button.disabled = true;
    });

    try {

       const data = await window.KSS.request('/cart/update', {
            method: 'PATCH',
            body: {
                product_id: Number(productId),
                quantity: Number(quantity)
            }
        });

        if (!data.success) {
            throw new Error(
                data.message || 'Unable to update cart.'
            );
        }

        /* Update cart totals */
        if (data.cart) {
            updateCartSummary(data.cart);
        }

        /* Backend may adjust quantity because of stock */
        if (data.cart && Number(quantity) > 0) {

            const currentQuantity =
                Number(input.value);

            const min =
                parseInt(input.min, 10) || 1;

            const max =
                parseInt(input.max, 10) || 99;

            updateQuantityButtons(
                stepper,
                currentQuantity,
                min,
                max
            );
        }

        /* Show success message */
     window.KSS.toast(
    data.message || 'Cart updated successfully.',
    'success',
    2500
);
        /*
         * If product was removed,
         * refresh cart page.
         */
        if (
            data.message &&
            data.message.toLowerCase().includes('removed')
        ) {
            window.location.reload();
        }

    } catch (error) {

        console.error(
            'Cart quantity update error:',
            error
        );

        toast(
            error.message ||
            'Unable to update cart.',
            'error'
        );

        /*
         * Restore correct server quantity
         * if request fails.
         */
        window.location.reload();

    } finally {

        if (document.body.contains(stepper)) {

            const currentValue =
                parseInt(input.value, 10) || 1;

            const min =
                parseInt(input.min, 10) || 1;

            const max =
                parseInt(input.max, 10) || 99;

            updateQuantityButtons(
                stepper,
                currentValue,
                min,
                max
            );
        }
    }
}


/* =========================================
   PLUS / MINUS BUTTONS
========================================= */

document.addEventListener('click', function (event) {

    const plusButton =
        event.target.closest('[data-qty-plus]');

    const minusButton =
        event.target.closest('[data-qty-minus]');

    if (!plusButton && !minusButton) {
        return;
    }

    const stepper =
        event.target.closest('[data-qty-stepper]');

    if (!stepper) {
        return;
    }

    const input =
        stepper.querySelector('[data-qty-input]');

    if (!input) {
        return;
    }

    const min =
        parseInt(input.min, 10) || 1;

    const max =
        parseInt(input.max, 10) || 99;

    let value =
        parseInt(input.value, 10) || min;


    /* PLUS */

    if (plusButton) {
        value = Math.min(value + 1, max);
    }


    /* MINUS */

    if (minusButton) {
        value = Math.max(value - 1, min);
    }


    input.value = value;

    updateQuantityButtons(
        stepper,
        value,
        min,
        max
    );

    updateCartQuantity(
        stepper,
        value
    );

});


/* =========================================
   MANUAL QUANTITY INPUT
========================================= */

document.addEventListener('change', function (event) {

    const input =
        event.target.closest('[data-qty-input]');

    if (!input) {
        return;
    }

    const stepper =
        input.closest('[data-qty-stepper]');

    if (!stepper) {
        return;
    }

    const min =
        parseInt(input.min, 10) || 1;

    const max =
        parseInt(input.max, 10) || 99;

    let value =
        parseInt(input.value, 10) || min;

    value =
        Math.max(
            min,
            Math.min(value, max)
        );

    input.value = value;

    updateQuantityButtons(
        stepper,
        value,
        min,
        max
    );

    updateCartQuantity(
        stepper,
        value
    );

});