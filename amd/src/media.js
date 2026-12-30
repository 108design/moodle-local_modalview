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

/** Only the standalone H5P library may opt in; a video inside a book is not the main content. */
export const h5pContent = doc => {
    const roots = [...doc.querySelectorAll('.h5p-content[data-content-id]')]
        .filter(root => !root.parentElement?.closest('.h5p-content'));
    if (roots.length !== 1) { return {kind: 'pending'}; }
    const root = roots[0];
    const library = doc.defaultView?.H5PIntegration?.contents?.['cid-' + root.dataset.contentId]?.library;
    if (typeof library !== 'string') { return {kind: 'pending'}; }
    if (library.split(' ')[0] !== 'H5P.InteractiveVideo') { return {kind: 'container'}; }
    const surface = root.querySelector('.h5p-interactive-video .h5p-video');
    if (!surface || surface.getBoundingClientRect().height <= 0) { return {kind: 'pending'}; }
    const video = surface.matches('video') ? surface : surface.querySelector('video');
    if (video && !(video.videoWidth > 0 && video.videoHeight > 0)) { return {kind: 'pending'}; }
    return {kind: 'video', surface, video};
};

/** Ignore rounding noise and fail to a stable viewport if repeated changes form a feedback loop. */
export const geometryGate = (send, now = () => performance.now()) => {
    let previous;
    let history = [];
    let locked = false;
    const equal = (a, b) => a && a.mode === b.mode && Math.abs(a.ratio - b.ratio) < .001
        && Math.abs(a.extraWidth - b.extraWidth) <= 1 && Math.abs(a.extraHeight - b.extraHeight) <= 1;
    return next => {
        if (locked || equal(previous, next)) { return; }
        const time = now();
        history = history.filter(entry => time - entry.time < 2000);
        // A-B-A geometry or a sustained burst must not continuously resize the dialog.
        if (next.mode !== 'stable' && (history.length >= 5
                || history.length >= 2 && equal(history[history.length - 2].metrics, next))) {
            locked = true;
            next = {...next, mode: 'stable', extraWidth: 0, extraHeight: 0};
        }
        previous = next;
        history.push({time, metrics: next});
        send('media', next);
    };
};

export const bindDialog = (element, options) => {
    if (options.sizing !== 'media') { return null; }
    let metrics = {mode: 'stable', ratio: ratioValue(options.mediafallback || options.mediaratio),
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
        const size = metrics.mode === 'stable' ? {width: limit('width'), height: limit('height')}
            : fit(options.mediaratio === 'auto' ? metrics.ratio : ratioValue(options.mediaratio),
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
                metrics = {...next, mode: next.mode === 'stable' ? 'stable' : 'media'};
                schedule();
            }
        },
        destroy: () => { stopped = true; observer.disconnect(); window.removeEventListener('resize', schedule); },
    };
};

/** Read one player, including native H5P's same-origin nested frames; never inspect a foreign document. */
export const watchFrame = (choice, send, fallback = '', connectPlayers = null) => {
    let target;
    let queued = false;
    let stopped = false;
    let settle;
    let candidate;
    let publish = geometryGate(send);
    let adapter;
    let adapterRevision;
    const releaseTarget = () => {
        target?.classList.remove('local-modalview-media-target');
        target?.style.removeProperty('--local-modalview-media-ratio');
        target = null;
    };
    const stable = () => {
        clearTimeout(settle);
        candidate = null;
        releaseTarget();
        publish({mode: 'stable', ratio: ratioValue(fallback || '16:9'), extraWidth: 0, extraHeight: 0});
    };
    const commit = metrics => {
        if (candidate && Math.abs(candidate.ratio - metrics.ratio) < .001
                && Math.abs(candidate.extraWidth - metrics.extraWidth) <= 1
                && Math.abs(candidate.extraHeight - metrics.extraHeight) <= 1) { return; }
        candidate = metrics;
        clearTimeout(settle);
        settle = setTimeout(() => { if (!stopped) { publish(metrics); } }, 180);
    };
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
        const videos = [...document.querySelectorAll('video')].filter(video => video.getBoundingClientRect().width > 0);
        const embeds = [...document.querySelectorAll('iframe')]
            .filter(frame => frame.getBoundingClientRect().width > 0);
        const inline = document.querySelector('.h5p-content[data-content-id]');
        let media = inline || (videos.length + embeds.length === 1 ? videos[0] || embeds[0] : null);
        const h5p = !!inline || media?.matches('iframe.h5p-player, iframe.h5p-iframe');
        const vimp = media && inspectVimp(media, nativeDocument, fallback);
        // Keep native players and ambiguous content on their existing paths.
        const selection = players?.select(media, h5p || vimp || videos.length || embeds.length > 1);
        const selected = selection?.ambiguous ? null : selection;
        if (adapter !== selected || adapterRevision !== selected?.revision) {
            // Explicit source dimensions begin a new measurement cycle.
            // Repeated layout measurements of the same source retain the feedback guard.
            adapter = selected;
            adapterRevision = selected?.revision;
            publish = geometryGate(send);
            clearTimeout(settle);
            candidate = null;
        }
        if (selection?.ambiguous || (!media && !adapter)) { stable(); return; }
        if (adapter) { media = adapter.element; }
        if (vimp?.unavailable) {
            releaseTarget();
            const outside = Math.max(0, document.body.getBoundingClientRect().height - media.getBoundingClientRect().height);
            Object.assign(media.style, {width: '100%', height: Math.max(100, innerHeight - outside) + 'px'});
            media.setAttribute('scrolling', 'auto');
            stable();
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
            nativeExtras = inline ? {width: 0, height: 0} : extras(document, media);
            let doc = inline ? document : nativeDocument(media);
            const nested = doc?.querySelector('iframe.h5p-iframe');
            if (nested) {
                const extra = extras(doc, nested);
                nativeExtras.width += extra.width;
                nativeExtras.height += extra.height;
                doc = nativeDocument(nested);
            }
            const content = doc ? h5pContent(doc) : {kind: 'pending'};
            // Loading, container libraries and unknown H5P content keep the theme's bounded viewport.
            if (content.kind !== 'video') { stable(); return; }
            const extra = extras(doc, content.surface);
            nativeExtras.width += extra.width;
            nativeExtras.height += extra.height;
            media = content.video || content.surface;
        }
        const next = adapter?.element || vimp?.target || media.closest('.video-js') || media;
        if (target !== next || h5p) {
            releaseTarget();
            target = h5p ? null : next;
            target?.classList.add('local-modalview-media-target');
        }
        let ratio = ratioValue(choice === 'auto' ? fallback || '16:9' : choice);
        if (choice === 'auto' && adapter) { ratio = adapter.ratio; }
        if (choice === 'auto' && vimp) { ratio = vimp.ratio; }
        if (choice === 'auto' && media.videoWidth > 0 && media.videoHeight > 0) {
            ratio = media.videoWidth / media.videoHeight;
        }
        ratio = Math.min(20, Math.max(.05, ratio));
        // Never derive an intrinsic ratio from an iframe/container already sized by this dialog.
        if (media.tagName === 'VIDEO' && !(media.videoWidth > 0 && media.videoHeight > 0)) { stable(); return; }
        target?.style.setProperty('--local-modalview-media-ratio', String(ratio));
        const bounds = next.getBoundingClientRect();
        const round = value => Math.round(Math.max(0, value));
        const metrics = {mode: 'media', ratio, extraWidth: round(nativeExtras?.width ?? document.documentElement.clientWidth - bounds.width),
            extraHeight: round(nativeExtras?.height ?? document.body.getBoundingClientRect().height - bounds.height)};
        commit(metrics);
    };
    const schedule = () => { if (!queued && !stopped) { queued = true; requestAnimationFrame(measure); } };
    const players = connectPlayers?.(schedule);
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
        players?.disconnect();
        releaseTarget();
        clearTimeout(settle);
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
