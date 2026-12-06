import '../css/app.css';
import './bootstrap';

import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';

const fallbackAppName = import.meta.env.VITE_APP_NAME || 'Laravel';

function siteNameFromPage(page) {
    return page?.props?.site?.name || fallbackAppName;
}

let applicationName = fallbackAppName;

createInertiaApp({
    title: (title) => (title ? `${title} - ${applicationName}` : applicationName),
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.jsx`,
            import.meta.glob('./Pages/**/*.jsx'),
        ),
    setup({ el, App, props }) {
        const root = createRoot(el);

        applicationName = siteNameFromPage(props.initialPage);

        router.on('navigate', (event) => {
            applicationName = siteNameFromPage(event.detail.page);
        });

        root.render(<App {...props} />);
    },
    progress: {
        color: '#4B5563',
    },
});
