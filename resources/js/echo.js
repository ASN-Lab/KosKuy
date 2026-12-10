import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

const key = import.meta.env.VITE_REVERB_APP_KEY;
if (key) {
    const isLocal = ['localhost', '127.0.0.1'].includes(import.meta.env.VITE_REVERB_HOST);
    const scheme = isLocal ? (import.meta.env.VITE_REVERB_SCHEME ?? 'http') : 'https';
    const host = isLocal ? import.meta.env.VITE_REVERB_HOST : window.location.hostname;
    const port = isLocal ? (import.meta.env.VITE_REVERB_PORT ?? 8081) : 443;

    window.Echo = new Echo({
        broadcaster: 'reverb',
        key,
        wsHost: host,
        wsPort: port,
        wssPort: port,
        forceTLS: scheme === 'https',
        enabledTransports: ['ws', 'wss'],
    });
}
