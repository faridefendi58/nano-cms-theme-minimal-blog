import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Dark / light theme store.
 * Persists preference to localStorage. Defaults to dark.
 */
Alpine.store('theme', {
    dark: true,
    init() {
        this.dark = localStorage.getItem('theme') !== 'light';
        this.apply();
    },
    toggle() {
        this.dark = !this.dark;
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        this.apply();
    },
    apply() {
        document.documentElement.classList.toggle('dark', this.dark);
    },
});

Alpine.start();
