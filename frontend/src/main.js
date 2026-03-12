import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { createStore } from 'vuex';
import ElementPlus from 'element-plus';
import 'element-plus/dist/index.css';
import 'element-plus/theme-chalk/dark/css-vars.css';
import '../css/app.css';

// Vuex store
import store from './store';

// Inertia app
createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./pages/**/*.vue', { eager: true });
        return pages[`./pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        
        app.use(plugin);
        app.use(store);
        app.use(ElementPlus);
        
        app.mount(el);
    },
    title: (title) => title ? `${title} - Корпоративный портал` : 'Корпоративный портал',
});
