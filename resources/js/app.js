import './bootstrap';

import Alpine from 'alpinejs';

// Prevent double initialization (VERY IMPORTANT)
if (!window.Alpine) {
    window.Alpine = Alpine;

    document.addEventListener('DOMContentLoaded', () => {
        Alpine.start();
    });
}