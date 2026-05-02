import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Dark / light theme store.
 * Modern Shop defaults to the system preference, falling back to dark.
 */
Alpine.store('theme', {
    dark: true,
    init() {
        const stored = localStorage.getItem('theme');
        if (stored) {
            this.dark = stored === 'dark';
        } else {
            this.dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        }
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
