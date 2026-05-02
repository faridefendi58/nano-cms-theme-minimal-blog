import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { readdirSync, existsSync } from 'fs';

// Auto-discover theme asset entry points at build time.
// Any theme directory that contains assets/css/app.css or assets/js/app.js
// is included automatically — add or remove a theme folder and Vite adjusts
// without any manual registration here.
const themeAssets = readdirSync('themes', { withFileTypes: true })
    .filter(entry => entry.isDirectory())
    .flatMap(({ name }) => [
        `themes/${name}/assets/css/app.css`,
        `themes/${name}/assets/js/app.js`,
    ])
    .filter(path => existsSync(path));

export default defineConfig({
    plugins: [
        laravel({
            input: themeAssets,
            refresh: [
                'themes/**/*.blade.php',
                'resources/views/**/*.blade.php',
                'plugins/**/resources/views/**/*.blade.php',
            ],
        }),
    ],
});
