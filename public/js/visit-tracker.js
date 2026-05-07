/**
 * Отправка данных визита на backend. IP и User-Agent выставляет сервер по HTTP-запросу.
 */
(function initVisitTracker(global) {
    'use strict';

    const api = {
        /**
         * @param {string} endpoint
         * @param {{ city?: string|null }} body
         */
        async post(endpoint, body) {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(body),
                credentials: 'omit',
            });

            if (!response.ok) {
                const text = await response.text();
                throw new Error(`Track failed ${response.status}: ${text}`);
            }

            return response.json();
        },
    };

    const tracker = {
        /**
         * @param {Object} opts
         * @param {string} opts.endpoint полный URL или путь, например /api/track
         * @param {() => (string|null|undefined)} [opts.getCity] клиентский «город» (геолокация, ввод пользователя)
         */
        async send(opts) {
            const endpoint = opts.endpoint;
            if (!endpoint) {
                throw new Error('endpoint is required');
            }

            const cityRaw = opts.getCity ? opts.getCity() : null;
            const city =
                typeof cityRaw === 'string' && cityRaw.trim() !== '' ? cityRaw.trim() : null;

            return api.post(endpoint, { city });
        },
    };

    global.VisitTracker = tracker;
})(window);
