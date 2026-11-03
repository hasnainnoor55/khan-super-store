/* =====================================================================
   KHAN SUPER STORE: visual effects
   3D card tilt, hero mouse-follow, scroll parallax, animated counters.
   ===================================================================== */
(() => {
    'use strict';

    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------------- 3D tilt for [data-tilt] elements ---------------- */
    function initTilt(root = document) {
        if (!finePointer || reduceMotion) return;

        root.querySelectorAll('[data-tilt]:not([data-tilt-ready])').forEach((card) => {
            card.dataset.tiltReady = '1';
            const max = parseFloat(card.dataset.tilt) || 8;
            let frame = null;

            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width;
                const py = (e.clientY - rect.top) / rect.height;

                cancelAnimationFrame(frame);
                frame = requestAnimationFrame(() => {
                    card.style.setProperty('--ry', ((px - 0.5) * 2 * max).toFixed(2) + 'deg');
                    card.style.setProperty('--rx', ((0.5 - py) * 2 * max).toFixed(2) + 'deg');
                    card.style.setProperty('--gx', (px * 100).toFixed(1) + '%');
                    card.style.setProperty('--gy', (py * 100).toFixed(1) + '%');
                });
            });

            card.addEventListener('pointerleave', () => {
                cancelAnimationFrame(frame);
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
            });
        });
    }

    /* ---------------- Hero: mouse-follow depth effect ---------------- */
    function initHeroStage() {
        const stage = document.getElementById('heroStage');
        if (!stage || !finePointer || reduceMotion) return;

        const area = stage.closest('.hero') || stage;
        let frame = null;

        area.addEventListener('pointermove', (e) => {
            const rect = area.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
            const y = ((e.clientY - rect.top) / rect.height - 0.5) * 2;

            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => {
                stage.style.setProperty('--mx', x.toFixed(3));
                stage.style.setProperty('--my', y.toFixed(3));
            });
        });

        area.addEventListener('pointerleave', () => {
            stage.style.setProperty('--mx', 0);
            stage.style.setProperty('--my', 0);
        });
    }

    /* ---------------- Scroll parallax for [data-parallax="speed"] ---------------- */
    function initParallax() {
        const items = [...document.querySelectorAll('[data-parallax]')];
        if (!items.length || reduceMotion) return;

        let ticking = false;
        const update = () => {
            const y = Math.min(window.scrollY, 1200);
            items.forEach((el) => {
                const speed = parseFloat(el.dataset.parallax) || 0.1;
                el.style.transform = `translate3d(0, ${(y * speed).toFixed(1)}px, 0)`;
            });
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) { ticking = true; requestAnimationFrame(update); }
        }, { passive: true });
        update();
    }

    /* ---------------- Animated counters for [data-counter="number"] ---------------- */
    function initCounters() {
        const items = document.querySelectorAll('[data-counter]');
        if (!items.length) return;

        const run = (el) => {
            const target = parseInt(el.dataset.counter, 10) || 0;
            if (reduceMotion) { el.textContent = target.toLocaleString(); return; }

            const duration = 1600;
            const start = performance.now();
            const tick = (now) => {
                const t = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - t, 3);
                el.textContent = Math.round(target * eased).toLocaleString();
                if (t < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        };

        if (!('IntersectionObserver' in window)) {
            items.forEach(run);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                run(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.4 });

        items.forEach((el) => observer.observe(el));
    }

    /* ---------------- Boot ---------------- */
    window.KSS = Object.assign(window.KSS || {}, { initTilt });

    document.addEventListener('DOMContentLoaded', () => {
        initTilt();
        initHeroStage();
        initParallax();
        initCounters();
    });
})();