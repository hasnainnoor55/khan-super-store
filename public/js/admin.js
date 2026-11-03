/* =====================================================================
   KHAN SUPER STORE: admin panel (mobile sidebar)
   ===================================================================== */
(() => {
    'use strict';

    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('adminOverlay');
    const button = document.getElementById('adminMenuBtn');
    if (!sidebar || !overlay || !button) return;

    const setOpen = (open) => {
        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('show', open);
        document.body.style.overflow = open ? 'hidden' : '';
    };

    button.addEventListener('click', () => setOpen(!sidebar.classList.contains('open')));
    overlay.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });

    // Close the menu after choosing a page on mobile
    sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));

    // Reset when the window becomes wide again
    window.addEventListener('resize', () => { if (window.innerWidth >= 992) setOpen(false); });
})();