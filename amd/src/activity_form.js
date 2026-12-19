// This file is part of Moodle - https://moodle.org/
/** Native activity exceptions use the same colour picker as the theme editor. @module local_modalview/activity_form
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import {init as initColours} from 'local_modalview/colour_picker';

export const init = () => {
    const selector = document.querySelector('[name="local_modalview_colours"]');
    const form = selector?.form;
    if (!form) { return; }
    // The shared picker normalises its initial value. Preserve rejected submissions verbatim.
    const rejected = [...form.querySelectorAll('input[name^="local_modalview_"].is-invalid, '
        + 'input[name^="local_modalview_"][aria-invalid="true"]')]
        .map(input => ({input, value: input.value}));
    initColours();
    for (const {input, value} of rejected) {
        input.value = value;
        input.setAttribute('aria-invalid', 'true');
        input.dispatchEvent(new Event('input', {bubbles: true}));
    }
    selector.addEventListener('change', () => {
        if (selector.value !== 'custom') { return; }
        for (const key of ['background', 'headerbackground']) {
            const input = form.elements.namedItem('local_modalview_' + key);
            if (input.value.trim() === '') {
                input.value = '#ffffff';
                input.dispatchEvent(new Event('input', {bubbles: true}));
            }
        }
    });
    form.elements.namedItem('local_modalview_mediafallback')?.addEventListener('change', event => {
        const input = form.elements.namedItem('local_modalview_mediafallbackcustom');
        if (event.target.value === 'custom' && input.value.trim() === '') {
            input.value = '16:9';
        }
    });
    const invalid = form.querySelector('[name^="local_modalview_"][aria-invalid="true"], '
        + '[name^="local_modalview_"].is-invalid');
    if (invalid) {
        invalid.closest('fieldset')?.querySelector('[aria-expanded="false"]')?.click();
        invalid.focus();
    }
};
