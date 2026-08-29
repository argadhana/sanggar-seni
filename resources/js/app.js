import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue, route as ziggyRoute } from '../../vendor/tightenco/ziggy';

createInertiaApp({
    title: (title) => {
        const siteName = window.__SITE_NAME__ || 'Sanggar Seni Samudra';

        return title ? `${title} - ${siteName}` : siteName;
    },
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        window.__SITE_NAME__ = props.initialPage.props.site?.name || 'Sanggar Seni Samudra';
        const serverZiggy = globalThis.Ziggy || window.Ziggy || {};
        const ziggy = {
            ...serverZiggy,
            url: window.location.origin,
            port: window.location.port || null,
        };

        window.Ziggy = ziggy;
        window.route = (name, params, absolute, config = ziggy) => ziggyRoute(name, params, absolute, config);

        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, ziggy)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
