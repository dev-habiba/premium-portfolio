import '../../../../../resources/js/bootstrap'
import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { ZiggyVue } from 'ziggy-js'
import { Ziggy } from '../../../../../resources/js/ziggy'
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";
import '@fortawesome/fontawesome-free/css/all.min.css';

// 👇 IMPORTANT: Core Pages path
const pages = {
    ...import.meta.glob('./Pages/**/*.vue'),
    ...import.meta.glob('../../../../*/resources/assets/js/Pages/**/*.vue'),
}
// console.log('Pages:', Object.keys(pages));

createInertiaApp({
    resolve: async (name) => {
        let pagePath = null;

        if (name.includes('/')) {
            pagePath = `../../../${name.split('/')[0]}/resources/js/Pages/${name.split('/').slice(1).join('/')}.vue`;
        } else {
            pagePath = Object.keys(pages).find(path =>
                path.endsWith(`/Pages/${name}.vue`)
            );
        }

        if (!pagePath || !pages[pagePath]) {
            console.log('Available Pages:', Object.keys(pages));
            throw new Error(`Page not found: ${name}`);
        }

        return await pages[pagePath]();
    },

    setup({ el, App, props, plugin }) {
        const vue_app = createApp({ render: () => h(App, props) })
        vue_app.use(plugin)
        vue_app.use(ZiggyVue, Ziggy)
        vue_app.use(Toast)
        vue_app.config.devtools = true
        vue_app.mount(el)
    },
})
