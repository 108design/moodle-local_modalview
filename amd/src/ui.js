// This file is part of Moodle - https://moodle.org/
/** Native Bootstrap adapters for Moodle 4.5–5.3. @module local_modalview/ui
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import $ from 'jquery';

const modules = new Map();

/** Load the server-selected native module; Moodle 5.3 removed theme_boost/index. */
export const load = moduleName => {
    if (!['bootstrap', 'theme_boost/index'].includes(moduleName)) {
        return Promise.reject(new Error('Unknown Modalview UI module'));
    }
    if (!modules.has(moduleName)) {
        modules.set(moduleName, new Promise((resolve, reject) => {
            require([moduleName], Bootstrap => {
                const owned = new WeakMap();
                const create = (type, element, options) => {
                    if (Bootstrap.Tooltip.VERSION.startsWith('4.')) {
                        // Bootstrap 4's public plugin API registers the instance used by click handlers.
                        // A bare constructor would leave that registration empty and create a second instance.
                        const node = $(element);
                        const plugin = type.toLowerCase();
                        node[plugin](options);
                        return {hide: () => node[plugin]('hide'), dispose: () => node[plugin]('dispose')};
                    }
                    return new Bootstrap[type](element, options);
                };
                resolve({
                    tooltip: (element, label) => {
                        let title = label;
                        element.removeAttribute('title');
                        const instance = create('Tooltip', element, {title: () => title, container: 'body', animation: false});
                        const handle = {
                            hide: () => instance.hide(),
                            dispose: () => { owned.delete(element); instance.dispose(); },
                            setTitle: value => { title = value; instance.hide(); },
                        };
                        owned.set(element, handle);
                        return handle;
                    },
                    setTooltipTitle: (element, label) => owned.get(element)?.setTitle(label),
                    popover: element => create('Popover', element, {
                        container: 'body', html: true, trigger: 'click', animation: false,
                        content: element.getAttribute('data-modalview-content'),
                    }),
                });
            }, reject);
        }));
    }
    return modules.get(moduleName);
};
