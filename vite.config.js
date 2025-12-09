import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import path from 'path'

export default defineConfig({
    base: '/build/', 
    plugins: [
        laravel({
            input: ['resources/js/app.js','resources/css/app.css'],
            refresh: true,
        }),
        vue(),
    ],
    server: {
      proxy: {
        '/images': 'http://127.0.0.1:8000/', // Proxy image requests to Laravel backend
      },
     },
    resolve: {
        alias: {
        '@': path.resolve(__dirname, './public'),
        },
    } 
});

