// This file is part of Moodle - https://moodle.org/
/** Native activity dialog host. @module local_modalview/host
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import Modal from 'core/modal';
import ModalEvents from 'core/modal_events';
import Ajax from 'core/ajax';
import {getStrings} from 'core/str';
import {confirm} from 'core/notification';
import {load as loadUI} from 'local_modalview/ui';
import {applyTheme, adaptCloseButton} from 'local_modalview/presentation';
import {bindDialog} from 'local_modalview/media';

/** Use Moodle's own modal lifecycle, with one controlled route for every close action. */
class ActivityDialog extends Modal {
    closeRequested = null;
    hide() {
        if (this.closeRequested) {
            this.closeRequested();
            return;
        }
        super.hide();
    }
    closeNow() {
        super.hide();
    }
}

let initialised = false;
export const init = async config => {
    if (initialised) {
        return;
    }
    initialised = true;
    const ui = await loadUI(config.bootstrapmodule);
    const keys = ['loading', 'openpage', 'expand', 'reduce', 'loadfailed', 'dirtytitle', 'dirtybody',
        'discard', 'keepediting', 'busy', 'opensmodal', 'close', 'scormsaving', 'scormsavefailed',
        'scormretry', 'scormcloseanyway', 'scormdiscardtitle', 'scormdiscardbody', 'scormkeepopen'];
    const values = await getStrings(keys.map(key => ({key, component: 'local_modalview'})));
    const strings = Object.fromEntries(keys.map((key, index) => [key, values[index]]));
    const targets = new Map(config.targets.map(target => [target.id, new URL(target.url, location.href)]));
    const hostOrigin = location.origin;
    let active = null;
    const paths = {
        page: 'M14 3h7v7M21 3l-9 9M10 3H3v18h18v-7',
        expand: 'M8 3H3v5M16 3h5v5M3 16v5h5M21 16v5h-5',
        reduce: 'M3 8h5V3M21 8h-5V3M3 16h5v5M21 16h-5v5',
    };
    const icon = path => {
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('viewBox', '0 0 24 24');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('fill', 'none');
        svg.setAttribute('stroke', 'currentColor');
        svg.setAttribute('stroke-width', '1.6');
        const line = document.createElementNS(svg.namespaceURI, 'path');
        line.setAttribute('d', path);
        svg.append(line);
        return svg;
    };
    const targetFor = link => {
        if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) {
            return null;
        }
        let url;
        try {
            url = new URL(link.href, location.href);
        } catch (error) {
            return null;
        }
        const id = Number(url.searchParams.get('id'));
        const canonical = targets.get(id);
        if (!canonical || url.origin !== hostOrigin || url.pathname !== canonical.pathname
                || [...url.searchParams.keys()].some(key => !['id', 'fpnav'].includes(key))) {
            return null;
        }
        return {id, url, originid: Number(url.searchParams.get('fpnav') || 0)};
    };
    const launch = async (target, opener) => {
        if (active) {
            return;
        }
        const state = {host: crypto.randomUUID().replaceAll('-', ''), disposed: false, token: null,
            dirty: false, busy: false, changed: false, target, opener, tooltips: [], confirmed: false};
        active = state;
        let modal;
        try {
            modal = await ActivityDialog.create({title: strings.loading, show: false, large: true,
                removeOnClose: false, returnElement: opener, scrollable: true});
            if (state.disposed) {
                modal.destroy();
                return;
            }
            state.modal = modal;
            const root = modal.getRoot();
            const element = root[0];
            root.addClass('local-modalview-dialog');
            root.on(ModalEvents.outsideClick, event => event.preventDefault());
            const body = modal.getBody()[0];
            const message = document.createElement('p');
            message.className = 'local-modalview-message';
            message.setAttribute('role', 'status');
            message.textContent = strings.loading;
            body.append(message);
            const toolbar = document.createElement('div');
            toolbar.className = 'local-modalview-toolbar';
            const labelAction = (button, label) => {
                button.removeAttribute('title');
                button.setAttribute('aria-label', label);
                ui.setTooltipTitle(button, label);
            };
            const action = (label, path, callback) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'btn btn-link local-modalview-action';
                button.setAttribute('aria-label', label);
                button.append(icon(path));
                button.addEventListener('click', callback);
                toolbar.append(button);
                state.tooltips.push(ui.tooltip(button, label));
                return button;
            };
            let navigateTo = null;
            let closing = false;
            let preparingClose = false;
            const finish = async () => {
                if (closing || preparingClose || state.disposed) {
                    return;
                }
                if (state.busy) {
                    if (history.state?.localModalview !== state.host) {
                        history.pushState({...history.state, localModalview: state.host}, '', location.href);
                    }
                    message.hidden = false;
                    message.textContent = strings.busy;
                    return;
                }
                if (state.dirty && !state.confirmed) {
                    if (history.state?.localModalview !== state.host) {
                        history.pushState({...history.state, localModalview: state.host}, '', location.href);
                    }
                    confirm(strings.dirtytitle, strings.dirtybody, strings.discard, strings.keepediting, () => {
                        state.confirmed = true;
                        finish();
                    });
                    return;
                }
                if (state.closeGuard && !state.allowUnconfirmedClose) {
                    preparingClose = true;
                    message.hidden = false;
                    message.textContent = strings.scormsaving;
                    const request = crypto.randomUUID();
                    const success = await new Promise(resolve => {
                        state.closePreparation = {request, resolve,
                            timeout: setTimeout(() => resolve(false), 35000)};
                        state.iframe.contentWindow.postMessage({channel: 'local_modalview', host: state.host,
                            token: state.token, type: 'prepareclose', request}, hostOrigin);
                    });
                    clearTimeout(state.closePreparation.timeout);
                    state.closePreparation = null;
                    preparingClose = false;
                    if (!success) {
                        if (history.state?.localModalview !== state.host) {
                            history.pushState({...history.state, localModalview: state.host}, '', location.href);
                        }
                        message.textContent = strings.scormsavefailed;
                        const recovery = document.createElement('span');
                        recovery.className = 'local-modalview-recovery d-flex flex-wrap mt-2';
                        const retry = document.createElement('button');
                        retry.type = 'button';
                        retry.className = 'btn btn-primary';
                        retry.textContent = strings.scormretry;
                        retry.addEventListener('click', () => finish());
                        const leave = document.createElement('button');
                        leave.type = 'button';
                        leave.className = 'btn btn-secondary';
                        leave.textContent = strings.scormcloseanyway;
                        leave.addEventListener('click', () => confirm(strings.scormdiscardtitle, strings.scormdiscardbody,
                            strings.scormcloseanyway, strings.scormkeepopen, () => {
                                state.allowUnconfirmedClose = true;
                                state.changed = true;
                                finish();
                            }));
                        recovery.append(retry, leave);
                        message.append(recovery);
                        retry.focus();
                        return;
                    }
                    state.changed = true;
                    message.hidden = true;
                }
                closing = true;
                if (state.confirmed && state.iframe) {
                    state.iframe.contentWindow.postMessage({channel: 'local_modalview', host: state.host,
                        token: state.token, type: 'discard'}, hostOrigin);
                }
                state.disposed = true;
                clearTimeout(state.timeout);
                window.removeEventListener('message', state.receive);
                state.tooltips.forEach(tooltip => tooltip.dispose());
                state.mediaSizing?.destroy();
                modal.closeRequested = null;
                modal.closeNow();
                modal.destroy();
                if (active === state) {
                    active = null;
                }
                if (history.state?.localModalview === state.host) {
                    history.back();
                }
                let refresh = state.changed;
                if (state.token) {
                    try {
                        const result = await Ajax.call([{methodname: 'local_modalview_finish',
                            args: {token: state.token}}])[0];
                        refresh ||= result.state !== state.initialState;
                    } catch (error) {
                        // Rights/availability can change while the activity is open. Refresh through the normal page.
                        refresh = true;
                    }
                }
                if (navigateTo) {
                    location.assign(navigateTo);
                } else if (refresh) {
                    location.reload();
                } else if (opener.isConnected) {
                    opener.focus();
                }
            };
            modal.closeRequested = finish;
            action(strings.openpage, paths.page, () => { navigateTo = state.currentUrl || target.url.href; finish(); });
            const sizeButton = action(strings.expand, paths.expand, () => {
                const expanded = element.classList.toggle('local-modalview-maximised');
                const label = expanded ? strings.reduce : strings.expand;
                labelAction(sizeButton, label);
                sizeButton.replaceChildren(icon(expanded ? paths.reduce : paths.expand));
            });
            const closeButton = element.querySelector('[data-action="hide"]');
            closeButton.removeAttribute('title');
            closeButton.setAttribute('aria-label', strings.close);
            adaptCloseButton(closeButton, icon);
            state.tooltips.push(ui.tooltip(closeButton, strings.close));
            toolbar.append(closeButton);
            element.querySelector('.modal-header').append(toolbar);
            state.failure = () => {
                if (state.iframe) { state.iframe.style.visibility = ''; }
                // A view which never established its bridge must retain the normal-page fallback.
                if (!state.ready) { state.closeGuard = false; }
                message.hidden = false;
                message.textContent = strings.loadfailed;
                const normal = document.createElement('a');
                normal.href = target.url.href;
                normal.textContent = strings.openpage;
                normal.className = 'ml-2 ms-2';
                normal.addEventListener('click', event => { event.preventDefault(); navigateTo = normal.href; finish(); });
                message.append(normal);
            };
            modal.show();
            history.pushState({...history.state, localModalview: state.host}, '', location.href);
            state.receive = event => {
                if (!state.iframe || event.source !== state.iframe.contentWindow || event.origin !== hostOrigin
                        || event.data?.channel !== 'local_modalview' || event.data.host !== state.host
                        || event.data.token !== state.token) {
                    return;
                }
                if (event.data.type === 'ready') {
                    state.ready = true;
                    state.iframe.style.visibility = '';
                    state.closeGuard = event.data.closeGuard === true;
                    clearTimeout(state.timeout);
                    message.hidden = true;
                    state.busy = false;
                    try {
                        const url = new URL(event.data.url);
                        if (url.origin === hostOrigin) {
                            url.searchParams.delete('modalview');
                            state.currentUrl = url.href;
                        }
                    } catch (error) {
                        // A ready message without a URL still completes the normal loading lifecycle.
                    }
                } else if (event.data.type === 'closeprepared' && state.closePreparation
                        && event.data.request === state.closePreparation.request) {
                    if (['unload', 'commit', 'acknowledgement', 'api', 'transport', 'request'].includes(event.data.reason)) {
                        message.dataset.scormFailure = event.data.reason;
                    }
                    state.closePreparation.resolve(event.data.success === true);
                } else if (event.data.type === 'resize' && Number.isFinite(event.data.height)
                        && event.data.height > 0 && event.data.height <= 100000) {
                    element.style.setProperty('--local-modalview-content-height', `${Math.ceil(event.data.height)}px`);
                } else if (event.data.type === 'media') {
                    state.mediaSizing?.update(event.data);
                } else if (event.data.type === 'status') {
                    state.dirty = !!event.data.dirty;
                    state.busy = !!event.data.busy;
                    state.changed ||= !!event.data.changed;
                } else if (event.data.type === 'close') {
                    finish();
                } else if (event.data.type === 'navigate' && typeof event.data.url === 'string') {
                    try {
                        const url = new URL(event.data.url);
                        if (url.protocol === 'https:' || url.protocol === 'http:') {
                            url.searchParams.delete('modalview');
                            navigateTo = url.href;
                            finish();
                        }
                    } catch (error) {
                        state.failure();
                    }
                }
            };
            window.addEventListener('message', state.receive);
            const response = await Ajax.call([{methodname: 'local_modalview_start', args: {
                cmid: target.id, originid: target.originid, host: state.host,
            }}])[0];
            if (state.disposed) {
                Ajax.call([{methodname: 'local_modalview_finish', args: {token: response.token}}])[0].catch(() => {});
                return;
            }
            state.token = response.token;
            state.closeGuard = response.guardclose === true;
            state.initialState = response.state;
            const options = JSON.parse(response.presentation);
            applyTheme(element, options);
            state.mediaSizing = bindDialog(element, options);
            const title = element.querySelector('.modal-title');
            title.replaceChildren();
            const image = document.createElement('img');
            image.src = response.icon;
            image.alt = '';
            image.className = 'local-modalview-icon';
            image.hidden = options.icon === 'hide';
            const name = document.createElement('span');
            name.className = options.title === 'hide' ? 'sr-only visually-hidden' : 'local-modalview-title';
            name.textContent = response.name;
            title.append(image, name);
            if (element.classList.contains('local-modalview-maximised')) {
                labelAction(sizeButton, strings.reduce);
                sizeButton.replaceChildren(icon(paths.reduce));
            }
            const frame = document.createElement('iframe');
            frame.title = response.name;
            frame.name = `modalview${state.host}`;
            frame.src = response.url;
            if (state.closeGuard) { frame.style.visibility = 'hidden'; }
            frame.setAttribute('allowfullscreen', '');
            state.iframe = frame;
            frame.addEventListener('error', state.failure);
            frame.addEventListener('load', () => {
                // Redirects/other-CM links can reject the frame server-side. Continue through the native full page.
                try {
                    const url = new URL(frame.contentWindow.location.href);
                    if (url.origin === hostOrigin && !frame.contentDocument.body?.classList.contains('local-modalview-frame')) {
                        url.searchParams.delete('modalview');
                        navigateTo = url.href;
                        finish();
                    }
                } catch (error) {
                    // Cross-origin/CSP failures keep the existing timeout and explicit normal-page fallback.
                }
            });
            // Same-origin ready messages replace DOM polling; external/CSP-blocked pages remain unread.
            state.timeout = setTimeout(state.failure, 12000);
            body.append(frame);
        } catch (error) {
            if (state.disposed) {
                return;
            }
            if (state.failure) {
                state.failure();
            } else {
                active = null;
                location.assign(target.url.href);
            }
        }
    };
    const observed = new WeakSet();
    // The same owned marker styles must reach both the course document and FP's isolated reader roots.
    const indicatorStyles = '.local-modalview-indicator{display:inline-flex;align-items:center;'
        + 'margin-inline-start:.35rem;vertical-align:super;line-height:1;}'
        + '.local-modalview-indicator svg{display:block;width:.8rem;height:.8rem;}';
    const decorateLink = link => {
        const target = targetFor(link);
        if (!target) {
            return;
        }
        const existing = link.getAttribute('aria-description') || '';
        if (!existing.includes(strings.opensmodal)) {
            link.setAttribute('aria-description', `${existing} ${strings.opensmodal}`.trim());
        }
        const card = link.closest('.local-frontpage-course-module[data-cmid]');
        const kind = link.closest('.activityname, .activityinstance') || link.matches('.courseindex-link')
            || (card && Number(card.dataset.cmid) === target.id) ? 'activity' : 'links';
        const existingMarker = link.querySelector('.local-modalview-indicator');
        if (config.indicators[kind] === false) {
            existingMarker?.remove();
        } else if (!existingMarker) {
            const marker = document.createElement('span');
            marker.className = 'local-modalview-indicator';
            marker.dataset.modalviewIndicatorKind = kind;
            marker.title = strings.opensmodal;
            marker.setAttribute('aria-hidden', 'true');
            marker.append(icon('M3 5h18v14H3zM3 9h18'));
            link.append(marker);
        }
    };
    const observer = new MutationObserver(records => {
        for (const record of records) {
            for (const node of record.addedNodes) {
                if (node.nodeType === Node.ELEMENT_NODE) {
                    if (node.matches('a[href]')) {
                        decorateLink(node);
                    }
                    node.querySelectorAll('a[href]').forEach(decorateLink);
                }
            }
        }
        mountFrontpage();
    });
    const attach = root => {
        if (observed.has(root)) {
            return;
        }
        observed.add(root);
        if (Object.values(config.indicators).some(Boolean)) {
            const style = document.createElement('style');
            style.dataset.modalviewIndicators = '';
            style.textContent = indicatorStyles;
            (root === document ? document.head : root).append(style);
        }
        root.addEventListener('click', event => {
            if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey
                    || active) {
                return;
            }
            const link = event.target.closest?.('a[href]');
            const target = targetFor(link);
            if (!target) {
                return;
            }
            event.preventDefault();
            launch(target, link);
        });
        root.querySelectorAll('a[href]').forEach(decorateLink);
        observer.observe(root === document ? document.body : root, {subtree: true, childList: true});
    };
    attach(document);
    // Explicit adapter for FP's documented open shadow reader boundary; no styles or protected content are changed.
    const mountFrontpage = () => document.querySelectorAll('[data-frontpage-embedded]').forEach(host => {
        if (host.shadowRoot) {
            attach(host.shadowRoot);
        }
    });
    mountFrontpage();
    window.addEventListener('popstate', () => {
        if (active?.modal && history.state?.localModalview !== active.host) {
            active.modal.hide();
        }
    });
};
