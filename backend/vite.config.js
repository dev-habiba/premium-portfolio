
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Main Laravel App
                'resources/css/app.css',
                'resources/js/app.js',

                // Authentication Module
                'Modules/Authentication/resources/assets/js/app.js',

                // Core Module
                // 'Modules/Core/resources/assets/js/app.js',

            ],

            refresh: true,

            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),

        vue(),

        tailwindcss(),
    ],

    resolve: {
        alias: {
            // Main App
            '@': path.resolve(__dirname, 'resources/js'),

            // Authentication Module
            '@auth': path.resolve(
                __dirname,
                'Modules/Authentication/resources/assets/js'
            ),

            // Core Module
            // '@core': path.resolve(
            //     __dirname,
            //     'Modules/Core/resources/assets/js'
            // ),

            // All Modules
            '@modules': path.resolve(
                __dirname,
                'Modules'
            ),
        },
    },

    build: {
        chunkSizeWarningLimit: 800,

        rollupOptions: {
            output: {
                manualChunks(id) {

                    // Ziggy
                    if (id.includes('ziggy')) {
                        return 'ziggy';
                    }

                    // Third-party packages
                    // Do not force all node_modules into one vendor chunk.
                },
            },
        },
    },

    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
