// This file is part of Moodle - https://moodle.org/
/** Status tooltips for the shared site/course activity type list. @module local_modalview/type_list
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import {load as loadUI} from 'local_modalview/ui';

export const init = async config => {
    const ui = await loadUI(config.bootstrap);
    const tips = [];
    document.querySelectorAll('[data-modalview-type-status]').forEach(element => {
        if (element.dataset.tooltipReady) { return; }
        element.dataset.tooltipReady = '1';
        const tip = ui.tooltip(element, element.getAttribute('aria-label'));
        element.addEventListener('keydown', event => {
            if (event.key === 'Escape') { tip.hide(); }
        });
        tips.push(tip);
    });
    window.addEventListener('pagehide', () => tips.forEach(tip => tip.dispose()), {once: true});
};
