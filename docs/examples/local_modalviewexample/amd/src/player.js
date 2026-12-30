// SPDX-License-Identifier: GPL-3.0-or-later
// Copyright 2026 Andreas Giesen.
import {register} from 'local_modalview/player_adapter';

const mounted = new WeakSet();

/** Adapt marked player wrappers in a Page activity. */
export const init = () => {
    document.querySelectorAll('[data-modalviewexample-player]').forEach(surface => {
        if (mounted.has(surface)) { return; }
        const handle = register({
            version: 1,
            element: surface,
            width: Number(surface.dataset.sourceWidth),
            height: Number(surface.dataset.sourceHeight),
            onResize: ({width, height}) => {
                const frame = surface.querySelector('iframe');
                if (frame) {
                    frame.style.width = width + 'px';
                    frame.style.height = height + 'px';
                }
            },
        });
        if (!handle) { return; }
        mounted.add(surface);
        const sourceChanged = event => {
            // Same-document integration event. Provider messages must be validated by their integration.
            if (event.target === surface) { handle.update(event.detail); }
        };
        surface.addEventListener('modalviewexample:sourcechange', sourceChanged);
        window.addEventListener('pagehide', () => {
            surface.removeEventListener('modalviewexample:sourcechange', sourceChanged);
            handle.unregister();
            mounted.delete(surface);
        }, {once: true});
    });
};
