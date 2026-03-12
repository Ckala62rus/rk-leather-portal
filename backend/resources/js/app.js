import './bootstrap';
import '../css/app.css';
import 'element-plus/dist/index.css';
import 'sweetalert2/dist/sweetalert2.min.css';
import 'toastr/build/toastr.min.css';
import 'tinymce/skins/ui/oxide/skin.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import store from './store';
import ElementPlus from 'element-plus';
import { ClientTable, ServerTable } from 'v-tables-3';
import VueSweetalert2 from 'vue-sweetalert2';
import toastr from 'toastr';

const appName = import.meta.env.VITE_APP_NAME || 'Корпоративный портал';
toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-right',
    timeOut: 5000,
    extendedTimeOut: 2000,
};
window.toastr = toastr;

createInertiaApp({
    title: (title) => title ? `${title} - ${appName}` : appName,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(store)
            .use(ElementPlus)
            .use(ClientTable)
            .use(ServerTable)
            .use(VueSweetalert2)
            .mount(el);
    },
    progress: {
        color: '#7c2d36',
        showSpinner: false,
    },
});
