import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';
import components from 'unplugin-vue-components/vite';
import AutoImport from 'unplugin-auto-import/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.ts'],
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),
        tailwindcss(),
        wayfinder({
            formVariants: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        components({
            dirs: ['resources/js/Components' , 'resources/js/Layouts'],
            extensions: ['vue'],
            deep: true,
        }),
        AutoImport({
            imports: [
                'vue',
                {
                    '@inertiajs/vue3': ['useForm', 'usePage', 'router'],
                },
            ],
            dts: 'resources/js/auto-imports.d.ts',
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});
