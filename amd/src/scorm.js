// This file is part of Moodle - https://moodle.org/
/** Native SCORM player adapter; package content and learning state remain owned by SCORM.
 * @module local_modalview/scorm
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */

/** Acknowledge native datamodel writes in order while a SCO is being unloaded for modal close. */
export const saveQueue = (moduleUrl, cmid, request = fetch) => {
    const endpoint = new URL('datamodel.php', moduleUrl);
    const writes = [];
    let active = false;
    let index = 0;
    return {
        start: () => { active = true; },
        capture: (url, body) => {
            let destination;
            try { destination = new URL(url, moduleUrl); } catch { return false; }
            if (!active || destination.origin !== endpoint.origin || destination.pathname !== endpoint.pathname
                    || typeof body !== 'string' || new URLSearchParams(body).getAll('id').length !== 1
                    || new URLSearchParams(body).get('id') !== String(cmid)) {
                return false;
            }
            writes.push({url: destination.href, body});
            return true;
        },
        flush: async () => {
            while (index < writes.length) {
                const controller = new AbortController();
                const timeout = setTimeout(() => controller.abort(), 10000);
                try {
                    const response = await request(writes[index].url, {method: 'POST', credentials: 'same-origin',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'}, body: writes[index].body,
                        signal: controller.signal});
                    // SCORM 2004 can append sequencing JavaScript after the native acknowledgement.
                    // We acknowledge the save only; a closing player must not execute that navigation.
                    // Native sequencing can print a notification before the final datamodel result.
                    // Require the explicit terminal success pair, optionally followed by native request-valid data.
                    if (!response.ok || !(await response.text()).trim().match(/(?:^|>)true\r?\n0(?:\r?\nadl\.nav\.request_valid\[[^\r\n]+)?$/)) {
                        throw new Error('SCORM save was not acknowledged');
                    }
                    index++;
                } finally { clearTimeout(timeout); }
            }
        },
    };
};

/** Recognise the observed Universal player shell without changing any package-owned element. */
export const stageSize = doc => {
    const stage = doc.querySelector('#content > .universal');
    const player = stage?.querySelector('.playerView');
    if (!player) { return null; }
    const rect = stage.getBoundingClientRect();
    const media = player.getBoundingClientRect();
    if (rect.width < 100 || rect.height < 100 || media.width < 100 || media.height < 100) { return null; }
    // The first complete stage can exceed the provisional iframe height. Its leading gutter
    // is already valid; the far edge must not reduce it to zero during that initial sizing pass.
    const gutter = Math.max(0, Math.min(32, rect.left, rect.top));
    return {ratio: Math.round(rect.width / rect.height * 10000) / 10000, inset: Math.round(gutter * 100) / 100};
};

export const bindScorm = (config, send) => {
    // A standalone full-window layout must not size the player relative to the nested modal viewport.
    // The optional add-on keeps its native API and transport; Modalview owns this validated frame's layout.
    document.body.classList.remove('local-efscorm-fullscreen');
    const queue = saveQueue(new URL(config.navigation.modulepath, location.href).href, config.cmid);
    const documents = new Map();
    const stages = new WeakMap();
    const frames = new Set();
    const clips = new Set();
    let stopped = false;
    let queued = false;
    let closing = false;
    let unloaded = false;
    let originalRequest;
    let wrappedRequest;
    let prerequisite;
    const navigation = new Map();
    let previous = '';
    const ratio = config.media && config.media !== 'auto' ? Number(config.media.split(':')[0])
        / Number(config.media.split(':')[1]) : null;
    const schedule = () => {
        if (!queued && !stopped && !closing) { queued = true; requestAnimationFrame(measure); }
    };
    const escape = event => {
        if (event.key === 'Escape' && !event.defaultPrevented && !event.target.closest('.modal, dialog')
                && !event.target.ownerDocument.querySelector('.modal.show, dialog[open]')) {
            event.preventDefault();
            send('close');
        }
    };
    const measure = () => {
        queued = false;
        if (stopped || closing) { return; }
        const frame = document.getElementById('scorm_object');
        if (!frame) { return; }
        // Moodle can render its native previous/next controls in a floating YUI panel.
        document.querySelectorAll('#nav_prev, #nav_next').forEach(button => {
            button.closest('.yui3-panel')?.classList.add('local-modalview-scorm-floating-navigation');
        });
        if (!frames.has(frame)) {
            frames.add(frame);
            frame.addEventListener('load', schedule);
        }
        let height = 480;
        let stage = null;
        try {
            const doc = frame.contentDocument;
            if (doc?.body) {
                if (!documents.has(doc)) {
                    const resize = new ResizeObserver(schedule);
                    resize.observe(doc.body);
                    const mutations = new MutationObserver(schedule);
                    mutations.observe(doc.body, {subtree: true, childList: true});
                    doc.addEventListener('keydown', escape);
                    doc.addEventListener('load', schedule, true);
                    documents.set(doc, {resize, mutations});
                }
                // Observe intrinsic content. Never hide package scrollbars or restyle arbitrary wrappers.
                height = Math.max(200, Math.min(100000, Math.ceil(Math.max(doc.body.scrollHeight,
                    doc.body.getBoundingClientRect().height))));
                // A responsive player changes its measured ratio while we resize its viewport.
                // Capture its first complete stage once per SCO document; do not feed those changes back continuously.
                const currentStage = stageSize(doc);
                stage = stages.get(doc) || currentStage;
                if (stage && currentStage) {
                    // A maximised start can centre the stage with a larger empty gutter.
                    // Reduce may shrink that gutter; never crop into the current stage.
                    // Only decrease the crop, retaining the intrinsic ratio and avoiding resize feedback.
                    stage.inset = Math.min(stage.inset, currentStage.inset);
                }
                if (stage && !stages.has(doc)) {
                    stages.set(doc, stage);
                    if (config.media) {
                        // This recognised viewport player rounds innerWidth/Height up. At fractional browser
                        // zoom its body can exceed the iframe by a fraction and create two unnecessary scrollbars.
                        // Constrain the body to its real viewport; retain overflow and all package controls.
                        const style = doc.createElement('style');
                        style.textContent = 'html.local-modalview-scorm-stage{height:100%}'
                            + 'html.local-modalview-scorm-stage body{max-width:100%;max-height:100%;'
                            + 'background-color:var(--local-modalview-stage-background,#fff)}';
                        doc.documentElement.style.setProperty('--local-modalview-stage-background',
                            getComputedStyle(document.body).backgroundColor);
                        doc.documentElement.classList.add('local-modalview-scorm-stage');
                        doc.head.append(style);
                        documents.get(doc).style = style;
                    }
                }
            }
        } catch { /* External content retains the native frame with an explicit size fallback. */ }
        // Crop only the recognised empty gutter. Negative margins compensate its layout space.
        // Never reparent a loaded iframe: that would unload/restart the SCO and its tracking session.
        const inset = config.media && stage ? stage.inset : 0;
        frame.classList.toggle('local-modalview-scorm-stage-crop', inset > 0);
        frame.style.setProperty('--local-modalview-stage-inset', `${inset}px`);
        if (inset > 0) { clips.add(frame); } else { clips.delete(frame); }
        const bounds = frame.getBoundingClientRect();
        const before = {width: bounds.width - inset * 2, top: bounds.top + inset, bottom: bounds.bottom - inset};
        const width = before.width;
        const effectiveRatio = ratio || (config.media ? stage?.ratio || 16 / 9 : width / height);
        if (config.media) { height = Math.max(1, width / effectiveRatio); }
        const main = document.querySelector('.embedded-main') || document.body;
        const trailing = Math.max(0, main.getBoundingClientRect().bottom - before.bottom);
        const extraHeight = Math.max(0, before.top) + trailing;
        // clientWidth is integer-rounded; comparing it with fractional frame bounds creates
        // a phantom 0/1px gutter that repeatedly changes the host width at browser zoom.
        // Round the final difference to the nearest pixel so layout-quantum noise cannot recreate that gutter.
        const extraWidth = Math.max(0, document.documentElement.getBoundingClientRect().width - before.width);
        // The preferred content height remains independent of the actual, possibly capped host viewport.
        const preferred = height;
        const available = Math.max(48, window.innerHeight - before.top - trailing);
        const pixels = !config.media && config.height !== 'content' ? Math.floor(available)
            : Math.min(Math.ceil(height), Math.floor(available));
        frame.style.setProperty('--local-modalview-scorm-height', `${pixels}px`);
        const metrics = config.media ? {ratio: effectiveRatio, extraHeight: Math.ceil(extraHeight), extraWidth: Math.round(extraWidth)}
            : {height: Math.min(100000, Math.ceil(preferred + extraHeight))};
        const signature = JSON.stringify(metrics);
        if (signature !== previous) {
            previous = signature;
            if (config.media || config.height === 'content') { send(config.media ? 'media' : 'resize', metrics); }
        }
    };
    const observer = new MutationObserver(schedule);
    observer.observe(document.body, {subtree: true, childList: true});
    const resize = new ResizeObserver(schedule);
    resize.observe(document.body);
    window.addEventListener('resize', schedule);
    schedule();
    return {
        close: async () => {
            closing = true;
            document.body.inert = true;
            queue.start();
            if (!unloaded) {
                const frame = document.getElementById('scorm_object');
                if (frame) {
                    // This is Moodle's player-local transport, not an API replacement inside a package.
                    if (typeof window.DoRequest !== 'function') { throw new Error('SCORM transport is not ready'); }
                    if (!wrappedRequest) {
                        originalRequest = window.DoRequest;
                        wrappedRequest = function(request, url, body, ...args) {
                            return queue.capture(url, body) ? 'true\n0' : originalRequest.call(this, request, url, body, ...args);
                        };
                        window.DoRequest = wrappedRequest;
                        // SCORM 2004 refreshes and reselects its TOC after Terminate. That selection would relaunch the SCO.
                        const owner = window.M?.mod_scorm?.connectPrereqCallback;
                        if (typeof owner?.success === 'function') {
                            const original = owner.success;
                            const wrapped = (...args) => { if (!closing) { return original.apply(owner, args); } };
                            prerequisite = {owner, original, wrapped};
                            owner.success = wrapped;
                        }
                        // LMSFinish may request delayed auto-continue. The modal is ending this player session.
                        for (const name of ['mod_scorm_launch_next_sco', 'mod_scorm_launch_prev_sco', 'mod_scorm_activate_item']) {
                            if (typeof window[name] === 'function') {
                                const original = window[name];
                                const wrapped = (...args) => { if (!closing) { return original(...args); } };
                                navigation.set(name, {original, wrapped});
                                window[name] = wrapped;
                            }
                        }
                    }
                    const api = [window.API_1484_11, window.API].find(candidate =>
                        typeof candidate?.Commit === 'function' || typeof candidate?.LMSCommit === 'function');
                    if (!api) { throw new Error('SCORM API is not ready'); }
                    const result = api.LMSCommit ? api.LMSCommit('') : api.Commit('');
                    const error = String(api.LMSGetLastError ? api.LMSGetLastError() : api.GetLastError());
                    // Not initialised/already terminated is valid when the package has already finished itself.
                    if (String(result) !== 'true' && !['301', '132', '142', '143'].includes(error)) {
                        throw new Error('SCORM commit failed');
                    }
                    await new Promise((resolve, reject) => {
                        const timer = setTimeout(() => reject(new Error('SCORM unload timed out')), 5000);
                        frame.addEventListener('load', () => { clearTimeout(timer); resolve(); }, {once: true});
                        frame.src = 'about:blank';
                    });
                }
                unloaded = true;
            }
            await queue.flush();
        },
        destroy: () => {
            stopped = true;
            observer.disconnect();
            resize.disconnect();
            window.removeEventListener('resize', schedule);
            frames.forEach(frame => frame.removeEventListener('load', schedule));
            clips.forEach(frame => {
                frame.classList.remove('local-modalview-scorm-stage-crop');
                frame.style.removeProperty('--local-modalview-stage-inset');
            });
            documents.forEach(({resize, mutations, style}, doc) => {
                resize.disconnect(); mutations.disconnect();
                style?.remove();
                doc.documentElement.classList.remove('local-modalview-scorm-stage');
                doc.documentElement.style.removeProperty('--local-modalview-stage-background');
                doc.removeEventListener('keydown', escape);
                doc.removeEventListener('load', schedule, true);
            });
            if (window.DoRequest === wrappedRequest) { window.DoRequest = originalRequest; }
            if (prerequisite && prerequisite.owner.success === prerequisite.wrapped) { prerequisite.owner.success = prerequisite.original; }
            navigation.forEach(({original, wrapped}, name) => {
                if (window[name] === wrapped) { window[name] = original; }
            });
        },
    };
};
