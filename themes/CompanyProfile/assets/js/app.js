import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Dark / light theme store.
 * Company Profile defaults to light mode — dark is opt-in via the toggle.
 */
Alpine.store('theme', {
    dark: false,
    init() {
        this.dark = localStorage.getItem('theme') === 'dark';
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
