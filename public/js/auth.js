/* =====================================================================
   KHAN SUPER STORE: auth pages
   Show/hide password and the password strength meter.
   ===================================================================== */
(() => {
    'use strict';

    // Show / hide password
    document.addEventListener('click', (e) => {
        const button = e.target.closest('[data-toggle-password]');
        if (!button) return;

        const input = button.closest('.kss-password')?.querySelector('input');
        if (!input) return;

        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.querySelector('i').className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });

    // Password strength meter
    const levels = [
        { text: 'Too short', css: 's0' },
        { text: 'Weak', css: 's1' },
        { text: 'Fair', css: 's2' },
        { text: 'Good', css: 's3' },
        { text: 'Strong', css: 's4' },
    ];

    document.querySelectorAll('[data-password-strength]').forEach((input) => {
        const meter = document.querySelector(input.dataset.passwordStrength);
        if (!meter) return;

        const bar = meter.querySelector('.kss-strength-bar');
        const label = meter.querySelector('.kss-strength-label');

        input.addEventListener('input', () => {
            const value = input.value;

            if (!value) {
                bar.className = 'kss-strength-bar';
                label.textContent = '';
                return;
            }

            let score = 0;
            if (value.length >= 8) score++;
            if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
            if (/\d/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value) || value.length >= 12) score++;

            const level = value.length < 8 ? levels[0] : levels[Math.max(1, score)];
            bar.className = `kss-strength-bar ${level.css}`;
            label.textContent = level.text;
        });
    });
})(); 