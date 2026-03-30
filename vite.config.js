import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import path from 'path'
import tailwindcss from '@tailwindcss/vite'

function craftTwigFullReload() {
    return {
        name: 'craft-twig-full-reload',
        handleHotUpdate({ file, server }) {
            if (!file.endsWith('.twig')) {
                return
            }

            server.ws.send({ type: 'full-reload' })
            return []
        },
    }
}

// https://vite.dev/config/
export default defineConfig({
    base: '',

    server: {
        port: 4018,
    },

    // Prevent copying images
    publicDir: false,

    build: {
        emptyOutDir: true,
        manifest: 'manifest.json',
        outDir: './public/dist/',

        rollupOptions: {
            input: {
                app: './resources/js/app.js',
            },
        },
    },

    css: {
        devSourcemap: true,
    },

    plugins: [
        tailwindcss(),
        craftTwigFullReload(),

        vue({
            template: {
                transformAssetUrls: false,
            },
        }),
    ],

    resolve: {
        alias: {
            '~': path.resolve(__dirname, 'resources/js'),
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
})
