/* =====================================================================
   KHAN SUPER STORE: shopping cart
   Add to cart / Buy Now (everywhere) and the /cart page interactions.
   ===================================================================== */
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const base = () => (window.KSS_ROUTES && window.KSS_ROUTES.cart) || '/cart';
    const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => (
        { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
    ));




    const getQuantity = (button) => {
    const wrapper =
        button.closest('[data-product-box]') ||
        button.closest('.kss-product') ||
        button.closest('[data-product]') ||
        button.parentElement;

    const input = wrapper?.querySelector('[data-qty-input]');
    const value = parseInt(input?.value, 10);

    return Number.isFinite(value) && value > 0 ? value : 1;
};

    /* ---------------- Fly-to-cart animation ---------------- */
    function flyToCart(button) {
        const target = $('#cartCount')?.closest('a');
        if (!target || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const source = button.closest('.kss-product')?.querySelector('.kss-media')
            || button.closest('[data-product-box]')?.querySelector('.kss-media')
            || button;

        const from = source.getBoundingClientRect();
        const to = target.getBoundingClientRect();
        if (!from.width || !to.width) return;

        const size = 64;
        const ghost = document.createElement('div');
        ghost.className = 'kss-fly';

        const img = source.querySelector('img');
        const emoji = source.querySelector('.kss-art-emoji');
        if (img) {
            const clone = document.createElement('img');
            clone.src = img.currentSrc || img.src;
            clone.alt = '';
            ghost.appendChild(clone);
        } else {
            ghost.textContent = emoji ? emoji.textContent : '🛒';
        }

        const startX = from.left + from.width / 2;
        const startY = from.top + from.height / 2;
        ghost.style.left = `${startX - size / 2}px`;
        ghost.style.top = `${startY - size / 2}px`;
        document.body.appendChild(ghost);

        const dx = to.left + to.width / 2 - startX;
        const dy = to.top + to.height / 2 - startY;

        const animation = ghost.animate([
            { transform: 'translate(0, 0) scale(1)', opacity: 1 },
            { transform: `translate(${dx * 0.5}px, ${dy * 0.5 - 70}px) scale(.8)`, opacity: .95, offset: .5 },
            { transform: `translate(${dx}px, ${dy}px) scale(.25)`, opacity: .3 },
        ], { duration: 800, easing: 'ease-in-out' });

        animation.onfinish = () => {
            ghost.remove();
            target.classList.add('cart-shake');
            setTimeout(() => target.classList.remove('cart-shake'), 650);
        };
    }

    /* ---------------- Add to cart ---------------- */
    function setBusy(btn, busy) {
        if (busy) {
            btn.dataset.html = btn.innerHTML;
            btn.classList.add('is-busy');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Please wait...';
        } else {
            btn.classList.remove('is-busy');
            if (btn.dataset.html !== undefined) {
                btn.innerHTML = btn.dataset.html;
                delete btn.dataset.html;
            }
        }
    }

    function flashAdded(btn) {
        const original = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
        setTimeout(() => { btn.innerHTML = original; }, 1100);
    }

    /** Returns the server response, or null when it failed. */
    async function addToCart(btn, productId, { quiet = false } = {}) {
        const id = parseInt(productId, 10);
        if (!id || btn.disabled || btn.classList.contains('is-busy')) return null;

        setBusy(btn, true);
        try {
            const data = await KSS.request(`${base()}/add`, {
                method: 'POST',
                body: { product_id: id, quantity: getQuantity(btn) },
            });

            KSS.updateCartCount(data.count);
            if (!quiet) {
                KSS.toast(data.message, data.type || 'success');
                flyToCart(btn);
            }
            return data;
        } catch (error) {
            KSS.toast(error.message, 'error');
            return null;
        } finally {
            setBusy(btn, false);
        }
    }

    document.addEventListener('click', async (e) => {
        const add = e.target.closest('[data-add-to-cart]');
        if (add) {
            e.preventDefault();
            const data = await addToCart(add, add.dataset.addToCart);
            if (data) flashAdded(add);
            return;
        }

        const buy = e.target.closest('[data-buy-now]');
        if (buy) {
            e.preventDefault();
            const data = await addToCart(buy, buy.dataset.buyNow, { quiet: true });
            if (data) window.location.href = (window.KSS_ROUTES && window.KSS_ROUTES.checkout) || base();
        }
    });












    /* ---------------- Cart page ---------------- */
const page = $('[data-cart-page]');
if (!page) return;


/* ---------------- Quantity helpers ---------------- */

const refreshQty = (row) => {

    if (!row) return;

    const input =
        $('[data-qty-input]', row);

    if (!input) return;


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


    const minus =
        $('[data-qty-minus]', row);

    const plus =
        $('[data-qty-plus]', row);


    if (minus) {
        minus.disabled =
            value <= min;
    }


    if (plus) {
        plus.disabled =
            value >= max;
    }
};


/* ---------------- Remove row ---------------- */

const removeRow = (row) => {

    if (!row) return;

    row.classList.add(
        'is-removing'
    );


    setTimeout(() => {
        row.remove();
    }, 350);
};


/* ---------------- Summary text ---------------- */

const setText = (
    key,
    value
) => {

    page.querySelectorAll(
        `[data-sum="${key}"]`
    ).forEach((el) => {

        el.textContent = value;

    });
};


/* ---------------- Apply Laravel response ---------------- */

function applyResponse(data) {

    window.KSS.updateCartCount(
        data.count
    );


    if (
        !data.summary ||
        data.summary.items === 0
    ) {

        window.location.reload();

        return;
    }


    page.querySelectorAll(
        '[data-cart-line]'
    ).forEach((row) => {

        const info =
            data.lines?.[
                row.dataset.id
            ];


        if (!info) {

            removeRow(row);

            return;
        }


        row.dataset.qty =
            String(info.quantity);


        const input =
            $('[data-qty-input]', row);


        if (input) {

            input.value =
                info.quantity;

        }


        const lineTotal =
            $('[data-line-total]', row);


        if (lineTotal) {

            lineTotal.textContent =
                info.total_formatted;

        }


        refreshQty(row);

    });


    const s =
        data.summary;


    setText(
        'count',
        s.count
    );

    setText(
        'subtotal',
        s.subtotal_formatted
    );

    setText(
        'delivery',
        s.delivery_formatted
    );

    setText(
        'total',
        s.total_formatted
    );


    const free =
        $('[data-free-delivery]');


    if (
        free &&
        s.free_delivery?.enabled
    ) {

        const bar =
            $('[data-free-bar]', free);

        const text =
            $('[data-free-text]', free);


        if (bar) {

            bar.style.width =
                `${s.free_delivery.percent}%`;

        }


        if (text) {

            text.innerHTML =
                s.free_delivery.qualified
                    ? '🎉 You have unlocked <strong>free delivery</strong>!'
                    : `Add <strong>${esc(s.free_delivery.remaining_formatted)}</strong> more to get <strong>free delivery</strong>`;

        }

    }

}


/* ---------------- Send request ---------------- */

async function send(
    row,
    url,
    options
) {

    if (row) {

        row.classList.add(
            'is-updating'
        );

    }


    try {

        const data =
            await window.KSS.request(
                url,
                options
            );


        applyResponse(data);


        if (
            data.message &&
            (
                data.type !== 'success' ||
                options.method === 'DELETE'
            )
        ) {

            window.KSS.toast(
                data.message,
                data.type || 'success'
            );

        }


    } catch (error) {

        /* Restore old quantity */

        if (row) {

            const input =
                $('[data-qty-input]', row);


            if (input) {

                input.value =
                    row.dataset.qty || 1;

            }


            refreshQty(row);

        }


        console.error(
            'Cart request error:',
            error
        );


        window.KSS.toast(
            error.message ||
            'Unable to update cart.',
            'error'
        );


    } finally {

        if (row) {

            row.classList.remove(
                'is-updating'
            );

        }

    }

}


/* ---------------- Debounce quantity update ---------------- */

const timers =
    new Map();


const queueUpdate = (
    row
) => {

    if (!row) return;


    clearTimeout(
        timers.get(row)
    );


    timers.set(
        row,
        setTimeout(() => {

            const input =
                $('[data-qty-input]', row);


            if (!input) return;


            const quantity =
                parseInt(
                    input.value,
                    10
                ) || 1;


            /*
             * Server quantity already same hai,
             * to unnecessary request nahi jayegi.
             */

            if (
                String(quantity) ===
                String(row.dataset.qty)
            ) {

                return;

            }


            send(
                row,
                `${base()}/${row.dataset.id}`,
                {
                    method: 'PATCH',

                    body: {
                        quantity
                    }
                }
            );

        }, 400)
    );

};


/* =========================================================
   PLUS / MINUS
   IMPORTANT:
   Cart page par quantity ka sirf ye handler chalega.
========================================================= */

document.addEventListener(
    'click',
    (e) => {

        const button =
            e.target.closest(
                '[data-qty-minus], [data-qty-plus]'
            );


        if (!button) {
            return;
        }


        const row =
            button.closest(
                '[data-cart-line]'
            );


        if (!row) {
            return;
        }


        const input =
            $('[data-qty-input]', row);


        if (!input) {
            return;
        }


        const min =
            parseInt(
                input.min,
                10
            ) || 1;


        const max =
            parseInt(
                input.max,
                10
            ) || 99;


        let value =
            parseInt(
                input.value,
                10
            ) || min;


        /* PLUS */

        if (
            button.matches(
                '[data-qty-plus]'
            )
        ) {

            value =
                Math.min(
                    value + 1,
                    max
                );

        }


        /* MINUS */

        if (
            button.matches(
                '[data-qty-minus]'
            )
        ) {

            value =
                Math.max(
                    value - 1,
                    min
                );

        }


        input.value =
            value;


        refreshQty(row);


        /*
         * Quantity ko dobara store.js/shop.js
         * process na kare.
         */

        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();


        queueUpdate(row);

    },
    true
);


/* =========================================================
   MANUAL QUANTITY INPUT
========================================================= */

document.addEventListener(
    'change',
    (e) => {

        const input =
            e.target.closest(
                '[data-qty-input]'
            );


        if (!input) {
            return;
        }


        const row =
            input.closest(
                '[data-cart-line]'
            );


        if (!row) {
            return;
        }


        const min =
            parseInt(
                input.min,
                10
            ) || 1;


        const max =
            parseInt(
                input.max,
                10
            ) || 99;


        let value =
            parseInt(
                input.value,
                10
            ) || min;


        value =
            Math.max(
                min,
                Math.min(
                    value,
                    max
                )
            );


        input.value =
            value;


        refreshQty(row);


        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();


        queueUpdate(row);

    },
    true
);


/* =========================================================
   REMOVE + CLEAR CART
========================================================= */

page.addEventListener(
    'click',
    (e) => {

        /* REMOVE */

        const remove =
            e.target.closest(
                '[data-cart-remove]'
            );


        if (remove) {

            const row =
                remove.closest(
                    '[data-cart-line]'
                );


            if (row) {

                send(
                    row,
                    `${base()}/${row.dataset.id}`,
                    {
                        method: 'DELETE'
                    }
                );

            }

            return;
        }


        /* CLEAR */

        const clear =
            e.target.closest(
                '[data-cart-clear]'
            );


        if (clear) {

            if (
                !window.confirm(
                    'Remove all items from your cart?'
                )
            ) {

                return;

            }


            window.KSS.request(
                base(),
                {
                    method: 'DELETE'
                }
            )

                .then(() => {

                    window.location.reload();

                })

                .catch((error) => {

                    window.KSS.toast(
                        error.message,
                        'error'
                    );

                });

        }

    }
);


/* ---------------- Initial quantity state ---------------- */

page.querySelectorAll(
    '[data-cart-line]'
).forEach((row) => {

    refreshQty(row);

});


})();

//     /* ---------------- Cart page ---------------- */
//     const page = $('[data-cart-page]');
//     if (!page) return;

//     const removeRow = (row) => {
//         row.classList.add('is-removing');
//         setTimeout(() => row.remove(), 350);
//     };

//     const setText = (key, value) => {
//         page.querySelectorAll(`[data-sum="${key}"]`).forEach((el) => { el.textContent = value; });
//     };

//     function applyResponse(data) {
//         KSS.updateCartCount(data.count);

//         if (!data.summary || data.summary.items === 0) {
//             window.location.reload();
//             return;
//         }

//         page.querySelectorAll('[data-cart-line]').forEach((row) => {
//             const info = data.lines[row.dataset.id];
//             if (!info) {
//                 removeRow(row);
//                 return;
//             }
//             row.dataset.qty = info.quantity;
//             $('[data-qty-input]', row).value = info.quantity;
//             $('[data-line-total]', row).textContent = info.total_formatted;
//             KSS.initQty(row);
//         });

//         const s = data.summary;
//         setText('count', s.count);
//         setText('subtotal', s.subtotal_formatted);
//         setText('delivery', s.delivery_formatted);
//         setText('total', s.total_formatted);

//         const free = $('[data-free-delivery]');
//         if (free && s.free_delivery.enabled) {
//             $('[data-free-bar]', free).style.width = `${s.free_delivery.percent}%`;
//             $('[data-free-text]', free).innerHTML = s.free_delivery.qualified
//                 ? '🎉 You have unlocked <strong>free delivery</strong>!'
//                 : `Add <strong>${esc(s.free_delivery.remaining_formatted)}</strong> more to get <strong>free delivery</strong>`;
//         }
//     }

//     async function send(row, url, options) {
//         row?.classList.add('is-updating');
//         try {
//             const data = await KSS.request(url, options);
//             applyResponse(data);
//             if (data.message && (data.type !== 'success' || options.method === 'DELETE')) {
//                 KSS.toast(data.message, data.type || 'success');
//             }
//         } catch (error) {
//             // Put the old quantity back
//             if (row) {
//                 $('[data-qty-input]', row).value = row.dataset.qty;
//                 KSS.initQty(row);
//             }
//             KSS.toast(error.message, 'error');
//         } finally {
//             row?.classList.remove('is-updating');
//         }
//     }

//     // Quantity changes are sent a moment after the last click (so quick clicks are batched)
//     const timers = new Map();
//     const queueUpdate = (row) => {
//         clearTimeout(timers.get(row));
//         timers.set(row, setTimeout(() => {
//             const quantity = parseInt($('[data-qty-input]', row).value, 10) || 1;
//             if (String(quantity) === row.dataset.qty) return;
//             send(row, `${base()}/${row.dataset.id}`, { method: 'PATCH', body: { quantity } });
//         }, 400));
//     };

//     // shop.js has already changed the number when these handlers run
//     page.addEventListener('click', (e) => {
//         if (e.target.closest('[data-qty-minus], [data-qty-plus]')) {
//             const row = e.target.closest('[data-cart-line]');
//             if (row) queueUpdate(row);
//         }

//         const remove = e.target.closest('[data-cart-remove]');
//         if (remove) {
//             const row = remove.closest('[data-cart-line]');
//             send(row, `${base()}/${row.dataset.id}`, { method: 'DELETE' });
//         }

//         if (e.target.closest('[data-cart-clear]')) {
//             if (!window.confirm('Remove all items from your cart?')) return;
//             KSS.request(base(), { method: 'DELETE' })
//                 .then(() => window.location.reload())
//                 .catch((error) => KSS.toast(error.message, 'error'));
//         }
//     });

//     page.addEventListener('change', (e) => {
//         if (!e.target.closest('[data-qty-input]')) return;
//         const row = e.target.closest('[data-cart-line]');
//         if (row) queueUpdate(row);
//     });
// })();