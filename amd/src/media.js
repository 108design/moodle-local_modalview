// This file is part of Moodle - https://moodle.org/
/** Bounded media geometry shared by real activity frames and theme previews. @module local_modalview/media
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import {inspect as inspectVimp} from 'local_modalview/vimp_media';

export const ratioValue = value => {
    const [width, height] = String(value).split(':').map(Number);
    return width > 0 && height > 0 ? width / height : 16 / 9;
};

/** Limits include the entire modal; padding and chrome reduce the available media area. */
export const fit = (ratio, maxWidth, maxHeight, extraWidth = 0, extraHeight = 0) => {
    // When surrounding activity content consumes the limit, keep a usable viewport and let it scroll.
    if (extraWidth >= maxWidth || extraHeight >= maxHeight) { return {width: maxWidth, height: maxHeight}; }
    const width = Math.max(0, Math.min(maxWidth - extraWidth, (maxHeight - extraHeight) * ratio));
    return {width: Math.min(maxWidth, width + extraWidth), height: Math.min(maxHeight, width / ratio + extraHeight)};
};

export const bindDialog = (element, options) => {
    if (options.sizing !== 'media') { return null; }
    let metrics = {ratio: ratioValue(options.mediafallback || options.mediaratio),
        extraWidth: options.padding * 2, extraHeight: options.padding * 2};
    let pending = false;
    let stopped = false;
    const measure = () => {
        pending = false;
        if (stopped) { return; }
        const viewport = {width: document.documentElement.clientWidth, height: innerHeight};
        const available = {width: Math.max(1, viewport.width - 32), height: Math.max(1, viewport.height - 32)};
        const limit = axis => {
            const value = Number(options['media' + axis]);
            const unit = options['media' + axis + 'unit'];
            return Math.min(available[axis], unit === 'px' ? value : value * (unit === '%' ? available[axis] : viewport[axis]) / 100);
        };
        const header = element.querySelector('.modal-header');
        const content = element.querySelector('.modal-content');
        const border = getComputedStyle(content);
        const extraWidth = metrics.extraWidth + parseFloat(border.borderLeftWidth) + parseFloat(border.borderRightWidth);
        const extraHeight = metrics.extraHeight + parseFloat(border.borderTopWidth) + parseFloat(border.borderBottomWidth)
            + (getComputedStyle(header).position === 'absolute' ? 0 : header.getBoundingClientRect().height);
        const size = fit(options.mediaratio === 'auto' ? metrics.ratio : ratioValue(options.mediaratio),
            limit('width'), limit('height'), extraWidth, extraHeight);
        element.style.setProperty('--local-modalview-media-width', `${size.width.toFixed(2)}px`);
        element.style.setProperty('--local-modalview-media-height', `${size.height.toFixed(2)}px`);
    };
    const schedule = () => { if (!pending && !stopped) { pending = true; requestAnimationFrame(measure); } };
    const observer = new ResizeObserver(schedule);
    observer.observe(element.querySelector('.modal-header'));
    window.addEventListener('resize', schedule, {passive: true});
    schedule();
    return {
        update: next => {
            if (Number.isFinite(next.ratio) && next.ratio >= .05 && next.ratio <= 20
                    && ['extraWidth', 'extraHeight'].every(key => Number.isFinite(next[key]) && next[key] >= 0 && next[key] <= 100000)) {
                metrics = next;
                schedule();
            }
        },
        destroy: () => { stopped = true; observer.disconnect(); window.removeEventListener('resize', schedule); },
    };
};

/** Read one player, including native H5P's same-origin nested frames; never inspect a foreign document. */
export const watchFrame = (choice, send, fallback = '') => {
    let target;
    let previous = '';
    let queued = false;
    let stopped = false;
    const documents = new Map();
    const frames = new Set();
    const nativeDocument = frame => {
        try {
            const url = new URL(frame.src || 'about:blank', location.href);
            if (url.href !== 'about:blank' && url.origin !== location.origin) { return null; }
            if (!frames.has(frame)) {
                frames.add(frame);
                frame.addEventListener('load', schedule);
                frameObserver.observe(frame);
            }
            const doc = frame.contentDocument;
            if (doc?.body && !documents.has(doc)) {
                const observer = new ResizeObserver(schedule);
                observer.observe(doc.body);
                const mutations = new MutationObserver(schedule);
                mutations.observe(doc.body, {subtree: true, childList: true});
                doc.addEventListener('loadedmetadata', schedule, true);
                doc.addEventListener('load', schedule, true);
                documents.set(doc, {observer, mutations});
            }
            return doc;
        } catch { return null; }
    };
    const measure = () => {
        queued = false;
        if (stopped) { return; }
        const videos = [...document.querySelectorAll('video')];
        const embeds = [...document.querySelectorAll('iframe')]
            .filter(frame => frame.getBoundingClientRect().width > 0);
        let media = videos.length === 1 ? videos[0] : videos.length === 0 && embeds.length === 1 ? embeds[0] : null;
        if (!media) { return; }
        const h5p = media.matches('iframe.h5p-player, iframe.h5p-iframe');
        const vimp = inspectVimp(media, nativeDocument, fallback);
        if (vimp?.unavailable) {
            target?.classList.remove('local-modalview-media-target');
            target = null;
            const outside = Math.max(0, document.body.getBoundingClientRect().height - media.getBoundingClientRect().height);
            Object.assign(media.style, {width: '100%', height: Math.max(100, innerHeight - outside) + 'px'});
            media.setAttribute('scrolling', 'auto');
            const identity = 'vimp-unavailable';
            if (previous !== identity) {
                previous = identity;
                send('media', {ratio: ratioValue(fallback || '16:9'), extraWidth: 0, extraHeight: 100000});
            }
            return;
        }
        let nativeExtras;
        if (h5p) {
            // H5P keeps control of its own height and interactions. Only observe its native same-origin tree.
            const extras = (doc, child) => {
                // Native embedded bodies can have min-height:100% from an older resize message.
                const content = doc === document ? doc.body
                    : doc.querySelector('.embedded-main, .h5p-content') || doc.body;
                return {
                    width: Math.max(0, doc.documentElement.clientWidth - child.getBoundingClientRect().width),
                    height: Math.max(0, content.getBoundingClientRect().height - child.getBoundingClientRect().height),
                };
            };
            nativeExtras = extras(document, media);
            let doc = nativeDocument(media);
            const nested = doc?.querySelector('iframe.h5p-iframe');
            if (nested) {
                const extra = extras(doc, nested);
                nativeExtras.width += extra.width;
                nativeExtras.height += extra.height;
                doc = nativeDocument(nested);
            }
            const players = doc ? [...doc.querySelectorAll('video')] : [];
            const player = players.length === 1 ? players[0] : doc?.querySelector('.h5p-interactive-video .h5p-video')
                || doc?.querySelector('.h5p-content');
            // Metadata and H5P's resize messages arrive separately. Never treat a stale iframe height as chrome.
            if (!player || player.getBoundingClientRect().height <= 0) { return; }
            const extra = extras(doc, player);
            nativeExtras.width += extra.width;
            nativeExtras.height += extra.height;
            media = player;
        }
        const next = vimp?.target || media.closest('.video-js') || media;
        if (target !== next || h5p) {
            target?.classList.remove('local-modalview-media-target');
            target = h5p ? null : next;
            target?.classList.add('local-modalview-media-target');
        }
        let ratio = ratioValue(choice === 'auto' ? fallback || '16:9' : choice);
        if (choice === 'auto' && vimp) { ratio = vimp.ratio; }
        if (choice === 'auto' && media.videoWidth > 0 && media.videoHeight > 0) {
            ratio = media.videoWidth / media.videoHeight;
        }
        ratio = Math.min(20, Math.max(.05, ratio));
        if (choice === 'auto' && h5p && !media.videoWidth) {
            const rect = media.getBoundingClientRect();
            if (rect.height > 0) { ratio = Math.min(20, Math.max(.05, rect.width / rect.height)); }
        }
        target?.style.setProperty('--local-modalview-media-ratio', String(ratio));
        const bounds = next.getBoundingClientRect();
        const round = value => Math.round(Math.max(0, value) * 100) / 100;
        const metrics = {ratio, extraWidth: round(nativeExtras?.width ?? document.documentElement.clientWidth - bounds.width),
            extraHeight: round(nativeExtras?.height ?? document.body.getBoundingClientRect().height - bounds.height)};
        const identity = JSON.stringify(metrics);
        if (identity !== previous) { previous = identity; send('media', metrics); }
    };
    const schedule = () => { if (!queued && !stopped) { queued = true; requestAnimationFrame(measure); } };
    const frameObserver = new ResizeObserver(schedule);
    const resized = event => {
        // H5P can replace its about:blank body during startup. Native resize messages only trigger a fresh DOM read.
        if (event.origin === location.origin && [...frames].some(frame => event.source === frame.contentWindow)) { schedule(); }
    };
    window.addEventListener('message', resized);
    window.addEventListener('resize', schedule, {passive: true});
    const observer = new ResizeObserver(schedule);
    observer.observe(document.body);
    const mutations = new MutationObserver(schedule);
    mutations.observe(document.body, {subtree: true, childList: true});
    document.addEventListener('loadedmetadata', schedule, true);
    document.addEventListener('load', schedule, true);
    document.fonts?.ready.then(schedule);
    window.addEventListener('pagehide', () => {
        stopped = true;
        frameObserver.disconnect();
        frames.forEach(frame => frame.removeEventListener('load', schedule));
        frames.clear();
        window.removeEventListener('message', resized);
        window.removeEventListener('resize', schedule);
        observer.disconnect();
        mutations.disconnect();
        documents.forEach(({observer, mutations}, doc) => {
            observer.disconnect();
            mutations.disconnect();
            doc.removeEventListener('loadedmetadata', schedule, true);
            doc.removeEventListener('load', schedule, true);
        });
        documents.clear();
    }, {once: true});
    schedule();
};
