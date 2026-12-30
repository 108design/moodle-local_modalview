// This file is part of Moodle - https://moodle.org/
/** Display-only iframe bridge; all access is checked by Moodle on every request. @module local_modalview/frame
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import {connect} from 'local_modalview/player_adapter';
import {watchFrame} from 'local_modalview/media';
import {bindScorm} from 'local_modalview/scorm';
export const init = config => {
    if (window.parent === window) {
        return;
    }
    const origin = location.origin;
    let dirty = false;
    let busy = false;
    let changed = false;
    const send = (type, extra = {}) => window.parent.postMessage({channel: 'local_modalview',
        host: config.host, token: config.token, type, ...extra}, origin);
    const status = () => send('status', {dirty, busy, changed});
    const scorm = config.scorm ? bindScorm(config, send) : null;
    let preparingClose = false;
    window.addEventListener('pagehide', () => scorm?.destroy(), {once: true});
    window.addEventListener('message', async event => {
        if (event.source === window.parent && event.origin === origin
                && event.data?.channel === 'local_modalview' && event.data.host === config.host
                && event.data.token === config.token) {
            if (event.data.type === 'discard') { dirty = false; }
            if (event.data.type === 'prepareclose' && config.scormactivity && !preparingClose
                    && typeof event.data.request === 'string') {
                preparingClose = true;
                try {
                    await scorm?.close();
                    changed = true;
                    send('closeprepared', {request: event.data.request, success: true});
                } catch (error) {
                    const reasons = {'SCORM unload timed out': 'unload', 'SCORM commit failed': 'commit',
                        'SCORM save was not acknowledged': 'acknowledgement', 'SCORM API is not ready': 'api',
                        'SCORM transport is not ready': 'transport'};
                    send('closeprepared', {request: event.data.request, success: false, reason: reasons[error.message] || 'request'});
                } finally { preparingClose = false; }
            }
        }
    });
    const rewrite = url => {
        url.searchParams.set('modalview', config.token);
        return url.href;
    };
    // Candidate routes stay inside this module directory. The server verifies the real CM on every new page.
    const localReader = url => url.origin === origin && url.pathname.startsWith(config.navigation.modulepath)
        && /^[a-z][a-z0-9_]*\.php$/.test(url.pathname.slice(config.navigation.modulepath.length))
        && !config.navigation.excludedparams.some(key => url.searchParams.get(key)
            && url.searchParams.get(key) !== '0');
    document.addEventListener('click', event => {
        const link = event.target.closest('a[href]');
        if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')
                || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) {
            return;
        }
        const url = new URL(link.href, location.href);
        if (url.protocol !== 'http:' && url.protocol !== 'https:') {
            return;
        }
        if (url.pathname === location.pathname && url.search === location.search && url.hash) {
            return;
        }
        if (localReader(url) && !link.closest('.local-modalview-navigation')) {
            link.href = rewrite(url);
        } else {
            event.preventDefault();
            send('navigate', {url: url.href});
        }
    });
    document.addEventListener('input', event => {
        if (event.target.closest('form.mform')) {
            dirty = true;
            status();
        }
    });
    document.addEventListener('change', event => {
        if (event.target.closest('form.mform')) {
            dirty = true;
            status();
        }
    });
    document.addEventListener('submit', event => {
        if (event.defaultPrevented) {
            return;
        }
        const form = event.target;
        const url = new URL(form.action || location.href, location.href);
        if (!localReader(url)) {
            // Unsupported submissions remain on a full page; ask the host to leave after its dirty check.
            event.preventDefault();
            send('navigate', {url: location.href});
            return;
        }
        form.action = rewrite(url);
        if (form.method.toLowerCase() === 'get' && !form.querySelector('[name="modalview"]')) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'modalview';
            input.value = config.token;
            form.append(input);
        }
        busy = true;
        changed = true;
        dirty = false;
        status();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !event.defaultPrevented
                && !event.target.closest('.modal, dialog') && !document.querySelector('.modal.show, dialog[open]')) {
            event.preventDefault();
            send('close');
        }
    });
    window.addEventListener('beforeunload', event => {
        if (dirty) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
    if (config.media && !scorm && !config.scormlaunch) {
        watchFrame(config.media, send, config.mediafallback, config.scormactivity ? null : connect);
    }
    if (config.height === 'content' && !config.media && !scorm && !config.scormlaunch) {
        let queued = false;
        let lastHeight = 0;
        const measure = () => {
            queued = false;
            const height = Math.min(100000, Math.max(48, Math.ceil(Math.max(
                document.body.getBoundingClientRect().height, document.body.scrollHeight))));
            if (height !== lastHeight) {
                lastHeight = height;
                send('resize', {height});
            }
        };
        const schedule = () => {
            if (!queued) {
                queued = true;
                requestAnimationFrame(measure);
            }
        };
        // Measure the intrinsic body, not the viewport-sized document element, so dialogs can shrink too.
        const observer = new ResizeObserver(schedule);
        observer.observe(document.body);
        document.addEventListener('load', schedule, true);
        document.fonts?.ready.then(schedule);
        window.addEventListener('resize', schedule, {passive: true});
        window.addEventListener('pagehide', () => observer.disconnect(), {once: true});
        schedule();
    }
    if (config.scormlaunch) {
        // Retain native attempt/mode fields and our normal same-module submission handling.
        const button = document.querySelector(`#scormviewform button[name="mode"][value="${config.scormlaunch}"]`);
        if (button) { button.click(); return; }
    }
    send('ready', {url: config.url, closeGuard: !!config.scormactivity});
    status();
};
