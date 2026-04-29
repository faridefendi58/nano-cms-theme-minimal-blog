import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'themes/trader-mentor/assets/css/app.css',
                'themes/trader-mentor/assets/js/app.js',
                'themes/minimal-blog/assets/css/app.css',
                'themes/minimal-blog/assets/js/app.js',
            ],
            refresh: [
                'themes/**/*.blade.php',
                'resources/views/**/*.blade.php',
                'plugins/**/resources/views/**/*.blade.php',
            ],
        }),
    ],
});
