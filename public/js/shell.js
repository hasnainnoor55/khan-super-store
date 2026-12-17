/* =====================================================================
   KHAN SUPER STORE: shell (announcement bar, search shortcut)
   Small helpers for the new header. store.js still runs the search panel,
   the sticky header and the mobile menu.
   ===================================================================== */
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const desktop = window.matchMedia('(min-width: 992px)');

    document.addEventListener('DOMContentLoaded', () => {

        /* ---------- Announcement bar: closable for this visit ---------- */
        const bar = $('#kssAnnounce');

        try {
            if (sessionStorage.getItem('kssAnnounceClosed') === '1') bar?.remove();
        } catch (e) { /* private mode: just keep the bar */ }

        $('#announceClose')?.addEventListener('click', () => {
            bar?.remove();
            try { sessionStorage.setItem('kssAnnounceClosed', '1'); } catch (e) { /* ignore */ }
        });

        /* ---------- "/" jumps to the search box ---------- */
        document.addEventListener('keydown', (e) => {
            if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;

            const active = document.activeElement;
            const tag = (active?.tagName || '').toLowerCase();
            if (['input', 'textarea', 'select'].includes(tag) || active?.isContentEditable) return;

            const input = $('#searchInput');
            if (!input) return;

            e.preventDefault();

            // On phones the search panel has to be opened first
            const panel = $('#searchPanel');
            if (panel && !desktop.matches && !panel.classList.contains('open')) {
                $('#searchToggle')?.click();
            }
            input.focus();
        });

        /* ---------- Search panel is always visible on desktop: keep aria honest ---------- */
        const syncSearchAria = () => {
            const panel = $('#searchPanel');
            if (!panel) return;

            if (desktop.matches) {
                panel.removeAttribute('aria-hidden');
            } else if (!panel.classList.contains('open')) {
                panel.setAttribute('aria-hidden', 'true');
            }
        };

        syncSearchAria();
        desktop.addEventListener('change', syncSearchAria);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setTimeout(syncSearchAria, 0);
        });
    });
})();