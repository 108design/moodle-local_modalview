// This file is part of Moodle - https://moodle.org/
/* @copyright 2026 Andreas Giesen <andreas@108design.com> @license See the consuming plugin's LICENSE.md for the full terms. */
import {init as initSearchBar} from './search_bar';

export const init = (modules = []) => {
    document.querySelectorAll('form[data-search-bar]').forEach(form => {
        initSearchBar(form);
        if (form.dataset.searchManagerReady === '1') return;
        form.dataset.searchManagerReady = '1';
        form.addEventListener('search-bar-updated', () => {
            for (const item of modules) {
                require(['local_modalview/' + item.name], module => module.init(...(item.args || [])));
            }
        });
    });
};
