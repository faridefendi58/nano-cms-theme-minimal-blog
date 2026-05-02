import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'themes/TraderMentor/assets/css/app.css',
                'themes/TraderMentor/assets/js/app.js',
                'themes/MinimalBlog/assets/css/app.css',
                'themes/MinimalBlog/assets/js/app.js',
                'themes/CompanyProfile/assets/css/app.css',
                'themes/CompanyProfile/assets/js/app.js',
                'themes/ModernShop/assets/css/app.css',
                'themes/ModernShop/assets/js/app.js',
            ],
            refresh: [
                'themes/**/*.blade.php',
                'resources/views/**/*.blade.php',
                'plugins/**/resources/views/**/*.blade.php',
            ],
        }),
    ],
});
