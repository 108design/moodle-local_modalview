// This file is part of Moodle - https://moodle.org/
/** Opaque sRGB adapter matching local/colour.php. @module local_modalview/colour
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
export const normalise = value => {
    value = String(value).trim().toLowerCase();
    if (/^#[a-f\d]{6}$/.test(value)) { return value; }
    if (/^#[a-f\d]{3}$/.test(value)) { return '#' + [...value.slice(1)].map(c => c + c).join(''); }
    const n = '([+-]?(?:\\d+(?:\\.\\d+)?|\\.\\d+))';
    const m = value.match(new RegExp('^oklch\\(\\s*' + n + '(%)?\\s+' + n + '\\s+' + n
        + '(deg|grad|rad|turn)?(?:\\s*\\/\\s*' + n + '(%)?)?\\s*\\)$'));
    if (!m || value.length > 120) { return null; }
    const light = Number(m[1]) / (m[2] ? 100 : 1);
    const chroma = Number(m[3]);
    const hue = Number(m[4]) * ({grad:.9, rad:180 / Math.PI, turn:360}[m[5]] || 1);
    const alpha = m[6] === undefined ? 1 : Number(m[6]) / (m[7] ? 100 : 1);
    if (![light, chroma, hue].every(Number.isFinite) || chroma < 0 || chroma > 1 || alpha !== 1) { return null; }
    const L = Math.max(0, Math.min(1, light));
    const a = chroma * Math.cos((hue % 360) * Math.PI / 180);
    const b = chroma * Math.sin((hue % 360) * Math.PI / 180);
    const l = (L + .3963377774 * a + .2158037573 * b) ** 3;
    const mid = (L - .1055613458 * a - .0638541728 * b) ** 3;
    const s = (L - .0894841775 * a - 1.2914855480 * b) ** 3;
    return '#' + [4.0767416621 * l - 3.3077115913 * mid + .2309699292 * s,
        -1.2684380046 * l + 2.6097574011 * mid - .3413193965 * s,
        -.0041960863 * l - .7034186147 * mid + 1.7076147010 * s].map(v => {
        v = Math.max(0, Math.min(1, v));
        v = v <= .0031308 ? 12.92 * v : 1.055 * v ** (1 / 2.4) - .055;
        return Math.round(v * 255).toString(16).padStart(2, '0');
    }).join('');
};
