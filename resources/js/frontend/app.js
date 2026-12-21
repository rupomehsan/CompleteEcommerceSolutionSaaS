import "./Plugins/axios_setup.js";
import "./Plugins/sweet_alert.js";
import '@fortawesome/fontawesome-free/css/all.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import { createApp, h } from "vue";
import { createInertiaApp, Link, Head } from "@inertiajs/vue3";
import { createPinia } from "pinia";

import Layout from "./Shared/Layout.vue";

const pinia = createPinia();

createInertiaApp({
    // Lazy: a shop only downloads its own theme's JS and CSS (Pages/Themes/*)
    resolve: async (name) => {
        const pages = import.meta.glob(["./Pages/**/*.vue", "!./Pages/**/Components/**"]);
        const load = pages[`./Pages/${name}.vue`];
        if (!load) throw new Error(`Page not found: ${name}`);

        const page = await load();
        page.default.layout = page.default.layout || Layout;

        return page;
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        app.use(plugin);
        app.use(pinia);
        app.component("Link", Link);
        app.component("Head", Head);
        app.mount(el);
    },

    title: (title) => title,
});
