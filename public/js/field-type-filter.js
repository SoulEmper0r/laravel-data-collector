/**
 * Фильтрация полей формы по значению select[name="type"] (или кастомные селекторы).
 * Vanilla JS, модульная структура без сборщика.
 */
(function initFieldTypeFilter(global) {
    'use strict';

    const dom = {
        /**
         * @param {ParentNode} root
         * @param {string} selector
         * @returns {HTMLElement[]}
         */
        queryFields(root, selector) {
            return Array.from(root.querySelectorAll(selector));
        },
    };

    const filter = {
        /**
         * @param {HTMLSelectElement} select
         * @param {HTMLElement[]} fields
         */
        apply(select, fields) {
            const raw = select.value;
            const token = raw.trim().toLowerCase();

            if (token === '') {
                fields.forEach((el) => {
                    el.hidden = false;
                    el.removeAttribute('aria-hidden');
                });
                return;
            }

            fields.forEach((el) => {
                const name = (el.getAttribute('name') || '').toLowerCase();
                const visible = name.includes(token);
                el.hidden = !visible;
                el.setAttribute('aria-hidden', visible ? 'false' : 'true');
            });
        },
    };

    const app = {
        /**
         * @param {Object} options
         * @param {string} [options.selectSelector='select[name="type"]']
         * @param {string} [options.fieldSelector='[data-type-field]']
         * @param {ParentNode} [options.root=document]
         */
        mount(options = {}) {
            const root = options.root || document;
            const selectSelector = options.selectSelector || 'select[name="type"]';
            const fieldSelector = options.fieldSelector || '[data-type-field]';

            const selectEl = root.querySelector(selectSelector);
            if (!(selectEl instanceof HTMLSelectElement)) {
                console.warn('[field-type-filter] select not found:', selectSelector);
                return;
            }

            const fields = dom.queryFields(root, fieldSelector);
            if (fields.length === 0) {
                console.warn('[field-type-filter] no fields for', fieldSelector);
            }

            const run = () => filter.apply(selectEl, fields);

            selectEl.addEventListener('change', run);
            run();
        },
    };

    global.FieldTypeFilter = app;
})(window);
