// This file is part of Moodle - https://moodle.org/
/** Independent contextual help with native Bootstrap. @module local_modalview/help
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import {load as loadUI} from 'local_modalview/ui';
import {publish, subscribe} from 'core/pubsub';
import DrawerEvents from 'core/drawer_events';
import Drawers from 'theme_boost/drawers';

export const init = async config => {
    const panel = document.getElementById('local-modalview-context-help');
    if (!panel || panel.dataset.initialised) {
        return;
    }
    const ui = await loadUI(config.bootstrapmodule);
    panel.dataset.initialised = '1';
    document.body.append(panel);
    const select = panel.querySelector('select');
    let opener;
    let ownsSpace = false;
    const exclusive = !!DrawerEvents.DRAWER_EXCLUSIVE_REQUESTED;
    const close = (focus = true, release = true) => {
        panel.hidden = true;
        document.body.classList.remove('local-modalview-help-open');
        document.querySelectorAll('[data-modalview-help-open]').forEach(node => node.setAttribute('aria-expanded', 'false'));
        // Releasing can synchronously reopen a native drawer and re-enter close().
        const releaseSpace = ownsSpace && release;
        ownsSpace = false;
        if (releaseSpace) {
            publish(DrawerEvents.DRAWER_EXCLUSIVE_RELEASED, {region: 'right'});
        }
        if (focus && opener?.isConnected) {
            opener.focus();
        }
    };
    const topic = key => {
        if (![...select.options].some(option => option.value === key)) {
            return false;
        }
        select.value = key;
        panel.querySelectorAll('article').forEach(node => { node.hidden = node.dataset.modalviewArticle !== key; });
        return true;
    };
    const show = (key, trigger) => {
        if (!topic(key || select.value)) {
            return;
        }
        opener = trigger || document.querySelector('[data-modalview-help-open]');
        const nav = document.querySelector('.navbar.fixed-top');
        panel.style.setProperty('--local-modalview-help-top', `${Math.max(0, nav?.getBoundingClientRect().bottom || 0) + 12}px`);
        if (exclusive && panel.hidden) {
            publish(DrawerEvents.DRAWER_EXCLUSIVE_REQUESTED, {region: 'right'});
            ownsSpace = true;
        }
        panel.hidden = false;
        document.body.classList.add('local-modalview-help-open');
        document.querySelectorAll('[data-modalview-help-open]').forEach(node => node.setAttribute('aria-expanded', 'true'));
        panel.querySelector('article:not([hidden]) h3').focus();
    };
    const popovers = [...document.querySelectorAll('.local-modalview-info')].map(node => ui.popover(node));
    document.addEventListener('click', event => {
        if (!event.target.closest('.local-modalview-info, .popover')) {
            popovers.forEach(popover => popover.hide());
        }
        if (event.target.closest('[data-modalview-help-close]')) {
            close();
            return;
        }
        const button = event.target.closest('[data-modalview-help-open]');
        const link = event.target.closest('a[href]');
        let requested;
        if (link) {
            const url = new URL(link.href, location.href);
            if (url.origin === location.origin && url.pathname === location.pathname) {
                requested = url.searchParams.get('modalviewhelp');
            }
        }
        if (button || requested) {
            event.preventDefault();
            popovers.forEach(popover => popover.hide());
            if (button && !panel.hidden) {
                close();
            } else {
                show(requested, button);
            }
        }
    });
    select.addEventListener('change', () => topic(select.value));
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !panel.hidden && !document.querySelector('.modal.show')) {
            event.preventDefault();
            close();
        }
    });
    if (exclusive) {
        subscribe(DrawerEvents.DRAWER_EXCLUSIVE_REQUESTED, ({region} = {}) => {
            if (region === 'right' && ownsSpace) {
                close(false, false);
            }
        });
    }
    document.addEventListener(Drawers.eventTypes.drawerShow, event => {
        if (event.target.classList.contains('drawer-right')) {
            close(false);
        }
    });
    // Position this page's one help entry once, retaining the native user area and other tools.
    const entry = document.querySelector('[data-modalview-help-open]');
    const anchor = document.querySelector('#usernavigation .divider') || document.querySelector('#user-menu-toggle')?.parentElement;
    if (entry && anchor?.parentElement) {
        anchor.before(entry);
    }
    if (config.topic) {
        show(config.topic);
    }
};
