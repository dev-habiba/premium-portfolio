import '../../../../../resources/js/bootstrap';
import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { ZiggyVue } from 'ziggy-js'
import { Ziggy } from '../../../../../resources/js/ziggy'
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";

// Import all pages automatically
const pages = import.meta.glob('./Pages/**/*.vue')

createInertiaApp({
    resolve: async (name) => {
        const pagePath = `./Pages/${name}.vue`
        const page = pages[pagePath]

        if (!page) {
            throw new Error(`Page ${name} not found Auth. Expected: ${pagePath}`)
        }

        return await page()
    },

    setup({ el, App, props, plugin }) {
        const vueApp = createApp({
            render: () => h(App, props)
        })

        vueApp.use(plugin)
        vueApp.use(ZiggyVue, Ziggy)
        vueApp.use(Toast)

        vueApp.config.devtools = true

        vueApp.mount(el)
    },
})
