// This file is part of Moodle - https://moodle.org/
/** Shared presentation for real dialogs and theme previews. @module local_modalview/presentation
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import {normalise as normaliseColour} from 'local_modalview/colour';

/** Use the same luminance comparison as the server-owned theme validator. */
export const contrast = colour => {
    const channels = colour.slice(1).match(/../g).map(hex => {
        const value = parseInt(hex, 16) / 255;
        return value <= .04045 ? value / 12.92 : ((value + .055) / 1.055) ** 2.4;
    });
    const luminance = channels[0] * .2126 + channels[1] * .7152 + channels[2] * .0722;
    return (luminance + .05) / .05 >= 1.05 / (luminance + .05) ? '#000000' : '#ffffff';
};

/** Initial state is independent of the normal/media dimensions retained for Reduce. */
export const initiallyMaximised = options => options.initialstate === 'maximised' || options.size === 'maximised';

/** Values originate from server validation or the bounded draft reader below. */
export const applyTheme = (element, options) => {
    // The core modal supplies fs-5; its !important utility would override a theme's title size.
    element.querySelector('.modal-title')?.classList.remove('fs-5');
    for (const surface of ['white', 'site', 'colour']) {
        element.classList.toggle(`local-modalview-surface-${surface}`, options.surface === surface);
    }
    for (const height of ['content', 'viewport', 'custom']) {
        element.classList.toggle(`local-modalview-height-${height}`, options.height === height);
    }
    for (const position of ['top', 'centre', 'bottom']) {
        element.classList.toggle(`local-modalview-position-${position}`, options.position === position);
    }
    element.classList.toggle('local-modalview-overlay', options.chrome === 'overlay');
    element.classList.toggle('local-modalview-actionrow', options.chrome === 'toolbar');
    element.classList.toggle('local-modalview-media', options.sizing === 'media');
    element.classList.toggle('local-modalview-standard', options.size === 'standard');
    element.classList.toggle('local-modalview-customwidth', options.size === 'custom');
    element.classList.toggle('local-modalview-maximised', initiallyMaximised(options));
    for (const key of ['background', 'foreground', 'header-background', 'header-foreground', 'close-filter']) {
        element.style.removeProperty(`--local-modalview-${key}`);
    }
    element.style.setProperty('--local-modalview-padding', `${options.padding}px`);
    element.style.setProperty('--local-modalview-custom-height', `${options.customheight}${options.heightunit}`);
    element.style.setProperty('--local-modalview-custom-width', `${options.customwidth}${options.widthunit}`);
    for (const border of ['site', 'none', 'custom']) {
        element.classList.toggle(`local-modalview-border-${border}`, options.border === border);
    }
    element.style.setProperty('--local-modalview-border-width', `${options.borderwidth}px`);
    element.style.setProperty('--local-modalview-border-colour', options.bordercolour);
    element.classList.toggle('local-modalview-outline-custom', options.outline === 'custom');
    element.style.setProperty('--local-modalview-outline-width', `${options.outlinewidth}px`);
    element.style.setProperty('--local-modalview-outline-colour', options.outlinecolour);
    element.style.setProperty('--local-modalview-title-size', options.titlefontsize ? `${options.titlefontsize}px` : '1.25rem');
    element.classList.toggle('local-modalview-title-customweight', options.titleweight !== 'site');
    element.style.setProperty('--local-modalview-title-weight', options.titleweight === 'bold' ? '700' : '400');
    if (options.surface === 'colour') {
        element.style.setProperty('--local-modalview-background', options.background);
        element.style.setProperty('--local-modalview-foreground', options.foreground);
        element.style.setProperty('--local-modalview-header-background', options.headerbackground);
        element.style.setProperty('--local-modalview-header-foreground', options.headerforeground);
        element.style.setProperty('--local-modalview-close-filter',
            options.headerforeground === '#ffffff' ? 'invert(1)' : 'none');
    }
};

/** Keep incomplete colours/numbers at their last valid values without writing into the form. */
export const readDraft = (form, previous) => {
    const options = {...previous};
    let valid = true;
    const read = name => form.elements.namedItem(name)?.value ?? previous[name];
    for (const key of ['title', 'icon', 'description', 'completion', 'navigation', 'size', 'chrome', 'surface', 'height',
        'heightunit', 'widthunit', 'initialstate', 'position', 'border', 'titleweight', 'outline', 'sizing', 'mediaratio',
        'mediawidthunit', 'mediaheightunit', 'scormtoc', 'scormnavigation', 'scormheader', 'scormentry']) {
        options[key] = read(key);
    }
    for (const [axis, maximum] of [['width', 3840], ['height', 2000]]) {
        const key = 'media' + axis;
        const raw = String(read(key));
        const pixels = options[key + 'unit'] === 'px';
        if (/^\d{1,4}$/.test(raw) && Number(raw) >= (pixels ? 100 : 10) && Number(raw) <= (pixels ? maximum : 100)) {
            options[key] = Number(raw);
        } else if (options.sizing === 'media') {
            valid = false;
            options[key + 'unit'] = previous[key + 'unit'];
        }
    }
    for (const key of ['background', 'headerbackground', 'bordercolour', 'outlinecolour']) {
        const value = normaliseColour(read(key));
        if (value) {
            options[key] = value;
        } else if (key.endsWith('colour') ? options[key.replace('colour', '')] === 'custom' : options.surface === 'colour') {
            valid = false;
        }
    }
    for (const [key, minimum, maximum, active] of [
        ['borderwidth', 0, 12, options.border === 'custom'], ['outlinewidth', 1, 12, options.outline === 'custom'],
        ['titlefontsize', 0, 48, options.title === 'show' && options.chrome === 'header'],
    ]) {
        const raw = String(read(key));
        const value = raw === '' && key === 'titlefontsize' ? 0 : Number(raw);
        if ((/^\d{1,2}$/.test(raw) || (raw === '' && key === 'titlefontsize')) && value <= maximum
                && value >= minimum && (key !== 'titlefontsize' || value === 0 || value >= 10)) {
            options[key] = value;
        } else if (active) {
            valid = false;
        }
    }
    for (const [key, min, max] of [['padding', 0, 64],
        ['customheight', options.heightunit === 'px' ? 200 : 10, options.heightunit === 'px' ? 2000 : 100],
        ['customwidth', options.widthunit === 'px' ? 200 : 10, options.widthunit === 'px' ? 3840 : 100]]) {
        const value = String(read(key));
        if (/^\d{1,4}$/.test(value) && Number(value) >= min && Number(value) <= max) {
            options[key] = Number(value);
        } else if (key === 'padding' || (options.sizing !== 'media' && ((key === 'customheight' && options.height === 'custom')
                || (key === 'customwidth' && options.size === 'custom')))) {
            valid = false;
            if (key !== 'padding') {
                const unit = key.slice(6) + 'unit';
                options[unit] = previous[unit];
            }
        }
    }
    options.foreground = contrast(options.background);
    options.headerforeground = contrast(options.headerbackground);
    return {options, valid};
};

/** Preserve Moodle's native close action while matching the other two SVG controls. */
export const adaptCloseButton = (button, makeIcon) => {
    button.classList.remove('btn-close');
    button.classList.add('btn', 'btn-link', 'local-modalview-action');
    button.replaceChildren(makeIcon('M3 3l18 18M21 3L3 21'));
};
