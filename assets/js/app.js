// Small UI helpers for the main branch foundation.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            if (!window.confirm(element.dataset.confirm || 'Continue?')) {
                event.preventDefault();
            }
        });
    });
});
