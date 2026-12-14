
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/global.css',
                'resources/css/home.css',
                'resources/css/about.css',
                'resources/css/service.css',
                'resources/css/portfolio.css',
                'resources/css/contact.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
