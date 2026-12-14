// This file is part of Moodle - https://moodle.org/
/**
 * File documentation for amd/src/group_colour_picker.js.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   108design source-available software license; see LICENSE.md
 */
// This file is part of a 108design source-available software product.
// Copyright (C) 2026 Andreas Giesen <andreas@108design.com>
// Licensed under the Software License in LICENSE.md.

const clamp = (value, minimum = 0, maximum = 1) => Math.min(maximum, Math.max(minimum, value));

const directHex = value => {
    const match = String(value || '').trim().match(/^#([0-9a-f]{3}|[0-9a-f]{6})$/i);
    if (!match) {
        return '';
    }
    const digits = match[1].length === 3
        ? [...match[1]].map(character => character + character).join('')
        : match[1];
    return `#${digits.toUpperCase()}`;
};

const resolvedHex = value => {
    const direct = directHex(value);
    if (direct) {
        return direct;
    }
    value = String(value || '').trim();
    if (!value || !CSS.supports('color', value)) {
        return '';
    }
    const canvas = document.createElement('canvas');
    canvas.width = 1;
    canvas.height = 1;
    const context = canvas.getContext('2d');
    if (!context) {
        return '';
    }
    context.clearRect(0, 0, 1, 1);
    context.fillStyle = value;
    context.fillRect(0, 0, 1, 1);
    const [red, green, blue] = context.getImageData(0, 0, 1, 1).data;
    const channel = number => number.toString(16).padStart(2, '0').toUpperCase();
    return `#${channel(red)}${channel(green)}${channel(blue)}`;
};

const hexToRgb = hex => {
    hex = directHex(hex) || '#000000';
    return [1, 3, 5].map(index => parseInt(hex.slice(index, index + 2), 16));
};

const rgbToHex = rgb => `#${rgb.map(channel => Math.round(clamp(channel, 0, 255))
    .toString(16).padStart(2, '0').toUpperCase()).join('')}`;

const rgbToHsv = ([red, green, blue]) => {
    red /= 255;
    green /= 255;
    blue /= 255;
    const maximum = Math.max(red, green, blue);
    const minimum = Math.min(red, green, blue);
    const delta = maximum - minimum;
    let hue = 0;
    if (delta) {
        if (maximum === red) {
            hue = 60 * (((green - blue) / delta) % 6);
        } else if (maximum === green) {
            hue = 60 * (((blue - red) / delta) + 2);
        } else {
            hue = 60 * (((red - green) / delta) + 4);
        }
    }
    return [(hue + 360) % 360, maximum ? delta / maximum : 0, maximum];
};

const hsvToRgb = ([hue, saturation, value]) => {
    const chroma = value * saturation;
    const part = hue / 60;
    const intermediate = chroma * (1 - Math.abs((part % 2) - 1));
    const [red, green, blue] = part < 1 ? [chroma, intermediate, 0]
        : part < 2 ? [intermediate, chroma, 0]
            : part < 3 ? [0, chroma, intermediate]
                : part < 4 ? [0, intermediate, chroma]
                    : part < 5 ? [intermediate, 0, chroma] : [chroma, 0, intermediate];
    const match = value - chroma;
    return [red, green, blue].map(channel => (channel + match) * 255);
};

const rgbToOklch = ([red, green, blue]) => {
    const linear = channel => {
        channel /= 255;
        return channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
    };
    red = linear(red);
    green = linear(green);
    blue = linear(blue);
    const l = Math.cbrt(0.4122214708 * red + 0.5363325363 * green + 0.0514459929 * blue);
    const m = Math.cbrt(0.2119034982 * red + 0.6806995451 * green + 0.1073969566 * blue);
    const s = Math.cbrt(0.0883024619 * red + 0.2817188376 * green + 0.6299787005 * blue);
    const lightness = 0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s;
    const a = 1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s;
    const b = 0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s;
    const chroma = Math.sqrt(a * a + b * b);
    const hue = (Math.atan2(b, a) * 180 / Math.PI + 360) % 360;
    return `oklch(${(lightness * 100).toFixed(2)}% ${chroma.toFixed(4)} ${hue.toFixed(2)})`;
};

const normaliseOklch = value => {
    value = String(value || '').trim().replace(/\s+/g, ' ');
    return /^oklch\(/i.test(value) && CSS.supports('color', value) ? value.toLowerCase() : '';
};

const makeElement = (tag, className = '', attributes = {}) => {
    const element = document.createElement(tag);
    element.className = className;
    Object.entries(attributes).forEach(([name, value]) => element.setAttribute(name, value));
    return element;
};

const enhance = input => {
    if (!input.id || input.dataset.colourPickerEnhanced === 'true') {
        return;
    }
    const german = document.documentElement.lang.toLowerCase().startsWith('de');
    const label = input.labels?.[0]?.textContent?.trim() || input.name;
    const fallback = resolvedHex(input.dataset.colourFallback)
        || resolvedHex(getComputedStyle(document.body).getPropertyValue('--bs-primary')) || '#000000';
    let hex = resolvedHex(input.value) || fallback;
    let hsv = rgbToHsv(hexToRgb(hex));
    let preferredFormat = normaliseOklch(input.value) ? 'oklch' : 'hex';
    if (input.dataset.colourPreferredFormat === 'oklch' && preferredFormat === 'hex') {
        preferredFormat = 'oklch';
        input.value = rgbToOklch(hexToRgb(hex));
    }

    const control = makeElement('span', 'local-colour-picker-control');
    const trigger = makeElement('button', 'local-colour-picker-trigger', {
        type: 'button', 'aria-label': `${label}: ${german ? 'Farbe wählen' : 'Choose colour'}`,
        'aria-haspopup': 'dialog', 'aria-expanded': 'false',
    });
    const swatch = makeElement('span', 'local-colour-picker-swatch', {'aria-hidden': 'true'});
    trigger.append(swatch);
    const formatGroup = makeElement('span', 'btn-group local-colour-picker-format-toggle', {
        role: 'group', 'aria-label': german ? 'Format des Farbwerts' : 'Colour value format',
    });
    const hexFormat = makeElement('button', 'btn btn-outline-secondary btn-sm', {
        type: 'button', 'aria-pressed': 'false', title: german ? 'Als HEX darstellen' : 'Show as HEX',
    });
    hexFormat.textContent = 'HEX';
    const oklchFormat = makeElement('button', 'btn btn-outline-secondary btn-sm', {
        type: 'button', 'aria-pressed': 'false', title: german ? 'Als OKLCH darstellen' : 'Show as OKLCH',
    });
    oklchFormat.textContent = 'OKLCH';
    formatGroup.append(hexFormat, oklchFormat);
    const popover = makeElement('span', 'local-colour-picker-popover shadow', {
        role: 'dialog', 'aria-label': label,
    });
    popover.hidden = true;
    const header = makeElement('span', 'local-colour-picker-popover-header');
    const title = makeElement('strong', 'small');
    title.textContent = label;
    const close = makeElement('button', 'close local-colour-picker-close', {
        type: 'button', 'aria-label': german ? 'Schließen' : 'Close',
    });
    close.setAttribute('aria-hidden', 'false');
    close.innerHTML = "<svg class=\"design108-panel-close-icon\" viewBox=\"0 0 16 16\" width=\"16\" height=\"16\" aria-hidden=\"true\" focusable=\"false\" style=\"display:block;flex:none;margin:auto\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.5\" stroke-linecap=\"round\"><path d=\"M3 3l10 10M13 3L3 13\"/></svg>";
    header.append(title, close);
    const surface = makeElement('span', 'local-colour-picker-surface', {
        tabindex: '0', role: 'slider', 'aria-label': german ? 'Sättigung und Helligkeit' : 'Saturation and brightness',
    });
    const marker = makeElement('span', 'local-colour-picker-marker');
    surface.append(marker);
    const hueLabel = makeElement('label', 'form-label small mb-1');
    hueLabel.textContent = german ? 'Farbton' : 'Hue';
    const hue = makeElement('input', 'custom-range form-range local-colour-picker-hue', {
        type: 'range', min: '0', max: '360', step: '1', 'aria-label': hueLabel.textContent,
    });
    const fields = makeElement('span', 'local-colour-picker-fields');
    const hexGroup = makeElement('label', 'local-colour-picker-field form-label');
    const hexLabel = makeElement('span', 'small');
    hexLabel.textContent = 'HEX';
    const hexInput = makeElement('input', 'form-control form-control-sm text-ltr', {
        type: 'text', maxlength: '7', spellcheck: 'false', autocomplete: 'off',
    });
    hexGroup.append(hexLabel, hexInput);
    const oklchGroup = makeElement('label', 'local-colour-picker-field form-label');
    const oklchLabel = makeElement('span', 'small');
    oklchLabel.textContent = 'OKLCH';
    const oklchInput = makeElement('input', 'form-control form-control-sm text-ltr', {
        type: 'text', maxlength: '120', spellcheck: 'false', autocomplete: 'off',
    });
    oklchGroup.append(oklchLabel, oklchInput);
    fields.append(hexGroup, oklchGroup);
    popover.append(header, surface, hueLabel, hue, fields);
    input.insertAdjacentElement('beforebegin', control);
    control.append(trigger, formatGroup, input, popover);

    const updateInputWidth = () => {
        const minimum = preferredFormat === 'oklch' ? 22 : 9;
        const columns = Math.round(clamp(String(input.value || input.placeholder || '').length + 1, minimum, 48));
        input.style.setProperty('--local-colour-picker-value-columns', String(columns));
    };

    const updateFormatControls = () => {
        [[hexFormat, 'hex'], [oklchFormat, 'oklch']].forEach(([button, format]) => {
            const active = preferredFormat === format;
            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', String(active));
        });
        input.placeholder = input.dataset.colourEmptyLabel || (preferredFormat === 'oklch' ? 'oklch(62% 0.18 275)' : '#RRGGBB');
        input.dataset.colourFormat = preferredFormat;
        updateInputWidth();
    };

    const updatePresentation = (keepOklch = false) => {
        const rgb = hexToRgb(hex);
        const inherited = Boolean(input.dataset.colourEmptyLabel) && !input.value.trim();
        swatch.classList.toggle('local-colour-picker-swatch-inherited', inherited);
        swatch.style.backgroundColor = inherited ? '' : normaliseOklch(input.value) || hex;
        trigger.title = inherited ? input.dataset.colourEmptyLabel : input.value.trim();
        surface.style.setProperty('--local-colour-picker-hue', `hsl(${hsv[0]} 100% 50%)`);
        marker.style.left = `${hsv[1] * 100}%`;
        marker.style.top = `${(1 - hsv[2]) * 100}%`;
        hue.value = String(Math.round(hsv[0]));
        hexInput.value = hex;
        if (!keepOklch) {
            oklchInput.value = rgbToOklch(rgb);
        }
        updateFormatControls();
        surface.setAttribute('aria-valuetext', `${Math.round(hsv[1] * 100)}%, ${Math.round(hsv[2] * 100)}%`);
    };

    const commitVisual = () => {
        hex = rgbToHex(hsvToRgb(hsv));
        const oklch = rgbToOklch(hexToRgb(hex));
        input.value = preferredFormat === 'oklch' ? oklch : hex;
        updatePresentation();
        input.dispatchEvent(new Event('input', {bubbles: true}));
        input.dispatchEvent(new Event('change', {bubbles: true}));
    };

    const updateSurface = event => {
        const bounds = surface.getBoundingClientRect();
        hsv[1] = clamp((event.clientX - bounds.left) / bounds.width);
        hsv[2] = 1 - clamp((event.clientY - bounds.top) / bounds.height);
        commitVisual();
    };
    surface.addEventListener('pointerdown', event => {
        surface.setPointerCapture(event.pointerId);
        updateSurface(event);
    });
    surface.addEventListener('pointermove', event => {
        if (surface.hasPointerCapture(event.pointerId)) {
            updateSurface(event);
        }
    });
    surface.addEventListener('keydown', event => {
        const step = event.shiftKey ? 0.1 : 0.01;
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            hsv[1] = clamp(hsv[1] + (event.key === 'ArrowRight' ? step : -step));
        } else if (event.key === 'ArrowUp' || event.key === 'ArrowDown') {
            hsv[2] = clamp(hsv[2] + (event.key === 'ArrowUp' ? step : -step));
        } else {
            return;
        }
        event.preventDefault();
        commitVisual();
    });
    hue.addEventListener('input', () => {
        hsv[0] = Number(hue.value);
        commitVisual();
    });
    hexInput.addEventListener('input', () => {
        const value = directHex(hexInput.value);
        hexInput.classList.toggle('is-invalid', !value);
        if (!value) {
            return;
        }
        preferredFormat = 'hex';
        hex = value;
        hsv = rgbToHsv(hexToRgb(hex));
        input.value = hex;
        updatePresentation();
        input.dispatchEvent(new Event('input', {bubbles: true}));
    });
    oklchInput.addEventListener('input', () => {
        const value = normaliseOklch(oklchInput.value);
        const converted = resolvedHex(value);
        oklchInput.classList.toggle('is-invalid', !converted);
        if (!converted) {
            return;
        }
        preferredFormat = 'oklch';
        hex = converted;
        hsv = rgbToHsv(hexToRgb(hex));
        input.value = value;
        updatePresentation(true);
        input.dispatchEvent(new Event('input', {bubbles: true}));
    });
    input.addEventListener('input', () => {
        updateInputWidth();
        const converted = resolvedHex(input.value);
        if (!converted) {
            if (!input.value.trim()) { updatePresentation(); }
            return;
        }
        preferredFormat = normaliseOklch(input.value) ? 'oklch' : 'hex';
        hex = converted;
        hsv = rgbToHsv(hexToRgb(hex));
        updatePresentation(preferredFormat === 'oklch');
        if (preferredFormat === 'oklch') {
            oklchInput.value = normaliseOklch(input.value);
        }
    });

    const switchFormat = format => {
        if (format === preferredFormat) {
            return;
        }
        const raw = String(input.value || '').trim();
        if (!raw) {
            preferredFormat = format;
            updateFormatControls();
            input.focus();
            return;
        }
        const converted = resolvedHex(raw);
        if (!converted) {
            input.focus();
            return;
        }
        preferredFormat = format;
        hex = converted;
        hsv = rgbToHsv(hexToRgb(hex));
        input.value = format === 'oklch' ? rgbToOklch(hexToRgb(hex)) : hex;
        updatePresentation();
        input.dispatchEvent(new Event('input', {bubbles: true}));
        input.dispatchEvent(new Event('change', {bubbles: true}));
        input.focus();
        input.select();
    };
    hexFormat.addEventListener('click', () => switchFormat('hex'));
    oklchFormat.addEventListener('click', () => switchFormat('oklch'));

    const setOpen = open => {
        popover.hidden = !open;
        trigger.setAttribute('aria-expanded', String(open));
        if (open) {
            hexInput.focus();
            hexInput.select();
        }
    };
    trigger.addEventListener('click', () => setOpen(popover.hidden));
    close.addEventListener('click', () => {
        setOpen(false);
        trigger.focus();
    });
    document.addEventListener('pointerdown', event => {
        if (!popover.hidden && !control.contains(event.target)) {
            setOpen(false);
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !popover.hidden) {
            setOpen(false);
            trigger.focus();
        }
    });
    input.dataset.colourPickerEnhanced = 'true';
    updatePresentation(preferredFormat === 'oklch');
    if (preferredFormat === 'oklch') {
        oklchInput.value = normaliseOklch(input.value);
    }
};

export const init = () => document.querySelectorAll('[data-colour-input]').forEach(enhance);
