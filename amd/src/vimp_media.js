// This file is part of Moodle - https://moodle.org/
/** Same-origin ViMP wrappers; the provider document remains untouched. @module local_modalview/vimp_media
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */

export const validRatio = value => {
    const ratio = Number(value);
    return Number.isFinite(ratio) && ratio >= .05 && ratio <= 20 ? ratio : null;
};

export const fallbackRatio = value => {
    if (!/^[1-9][0-9]{0,3}:[1-9][0-9]{0,3}$/.test(String(value))) { return null; }
    const [width, height] = value.split(':').map(Number);
    return validRatio(width / height);
};

/** Keep the author's outer hint after a connection flow returns an unparameterised wrapper URL. */
export const resolveRatio = ({native, activity, embed, url, wrapper}) => validRatio(native)
    || fallbackRatio(activity) || fallbackRatio(embed) || fallbackRatio(url) || fallbackRatio(wrapper) || 16 / 9;

/** Return a media target only after a real embed was rendered, never for a connection/error form. */
export const inspect = (media, nativeDocument, fallback) => {
    if (media.tagName !== 'IFRAME') { return null; }
    const url = new URL(media.getAttribute('src') || 'about:blank', location.href);
    const tiny = url.origin === location.origin && (url.pathname.endsWith('/lib/editor/tiny/plugins/vimp/embedcode.php')
        || media.dataset.vimpWrapper === '1');
    const direct = location.pathname.endsWith('/mod/vimp/view.php') || !!media.closest('[data-vimp-player]');
    if (!tiny && !direct) { return null; }
    const doc = tiny ? nativeDocument(media) : document;
    if (!doc?.body) { return tiny ? {unavailable: true, target: media} : null; }
    const players = [...doc.querySelectorAll('.video-container iframe, [data-vimp-player] iframe')];
    if (players.length !== 1) { return tiny ? {unavailable: true, target: media} : null; }
    const player = players[0];
    const src = new URL(player.getAttribute('src') || 'about:blank', location.href);
    if (!['https:', 'http:'].includes(src.protocol) || src.pathname !== '/media/embed') { return null; }
    const container = player.closest('.video-container');
    const stage = player.closest('[data-vimp-player]') || (tiny ? container : container?.parentElement);
    if (!stage || !container) { return null; }
    const ratio = resolveRatio({native: stage.dataset.vimpNativeRatio, activity: fallback,
        embed: media.dataset.vimpFallbackRatio, url: url.searchParams.get('modalviewratio'),
        wrapper: stage.dataset.vimpFallbackRatio});
    for (const wrapper of new Set([stage, container])) {
        Object.assign(wrapper.style, {width: '100%', maxWidth: 'none', margin: '0', padding: '0',
            height: '100%', position: 'relative', boxSizing: 'border-box'});
    }
    Object.assign(player.style, {position: 'absolute', inset: '0', width: '100%', height: '100%', border: '0'});
    if (tiny) {
        for (const root of [doc.documentElement, doc.body]) {
            Object.assign(root.style, {margin: '0', padding: '0', width: '100%', height: '100%',
                minHeight: '0', background: 'transparent'});
        }
    } else {
        doc.querySelector('[data-vimp-heading]')?.setAttribute('hidden', '');
        // The outer stage gets its height from Modalview's aspect ratio, the nested wrapper fills it.
        stage.style.height = 'auto';
    }
    return {ratio, target: tiny ? media : stage};
};
