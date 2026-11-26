import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['scss/app.scss', 'js/app.js'],
            publicDirectory: '../backend/public',
            buildDirectory: 'build',
            hotFile: '../backend/public/hot',
            refresh: ['views/**/*.blade.php', 'scss/**/*.scss', 'js/**/*.js'],
        }),
    ],
    build: {
        emptyOutDir: true,
    },
});
