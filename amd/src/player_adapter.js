// This file is part of Moodle - https://moodle.org/
/**
 * Public player sizing API. Registrations belong to one activity document.
 * @module local_modalview/player_adapter
 * @copyright 2026 Andreas Giesen
 * @license See LICENSE.md
 */

export const VERSION = 1;

const players = new Map();
let notify;
let active;

const readRatio = ({width, height, aspectRatio}) => {
    const dimensions = width !== undefined || height !== undefined;
    if (dimensions && (aspectRatio !== undefined || !Number.isFinite(width) || !Number.isFinite(height)
            || width <= 0 || height <= 0)) {
        return null;
    }
    const ratio = dimensions ? width / height : aspectRatio;
    return Number.isFinite(ratio) && ratio >= .05 && ratio <= 20 ? ratio : null;
};

/**
 * Register the mounted player surface in this activity. See README for the v1 contract.
 * @param {Object} options Version, element, intrinsic dimensions or aspectRatio, optional onResize.
 * @returns {Object|null} An update/unregister handle, or null if registration was declined.
 */
export const register = options => {
    const {version, element, onResize} = options ?? {};
    if (version !== VERSION || !(element instanceof HTMLElement) || !document.body?.contains(element)
            || element === document.body || !document.body.classList.contains('local-modalview-media-frame')
            || document.body.classList.contains('local-modalview-scorm-activity')
            || document.body.classList.contains('local-modalview-scorm-frame')
            || players.has(element) || (onResize !== undefined && typeof onResize !== 'function')) {
        return null;
    }
    const ratio = readRatio(options);
    if (!ratio) { return null; }

    const player = {element, ratio, revision: 0};
    // An adapter reports intrinsic dimensions. Never use its resized viewport as the source ratio.
    let callback = onResize;
    let lastSize;
    player.resized = () => {
        if (active !== player || !callback) { return; }
        const {width, height} = element.getBoundingClientRect();
        if (width <= 0 || height <= 0 || (lastSize?.width === width && lastSize.height === height)) { return; }
        lastSize = {width, height};
        try {
            Promise.resolve(callback({...lastSize})).catch(() => { callback = null; });
        } catch {
            callback = null;
        }
    };
    const observer = new ResizeObserver(() => notify?.());
    const unregister = () => {
        if (players.get(element) !== player) { return; }
        observer.disconnect();
        players.delete(element);
        if (active === player) { active = null; }
        notify?.();
    };
    player.unregister = unregister;
    players.set(element, player);
    observer.observe(element);
    notify?.();
    return {
        update: size => {
            const next = readRatio(size ?? {});
            if (!next || players.get(element) !== player) { return false; }
            if (next !== player.ratio) {
                player.ratio = next;
                player.revision++;
                notify?.();
            }
            return true;
        },
        unregister,
    };
};

/** @private Connect only the validated activity frame to its own registrations. */
export const connect = schedule => {
    notify = schedule;
    return {
        select: (media, reserved) => {
            active = null;
            let single;
            let ambiguous = false;
            for (const player of players.values()) {
                const {element} = player;
                if (!document.body.contains(element)) {
                    player.unregister();
                    continue;
                }
                if (reserved || element.getBoundingClientRect().width <= 0) { continue; }
                if (single || (media && !element.contains(media))) { ambiguous = true; }
                single = player;
            }
            if (ambiguous) { return {ambiguous: true}; }
            active = single;
            if (single) { requestAnimationFrame(single.resized); }
            return single;
        },
        disconnect: () => {
            notify = null;
            for (const player of players.values()) { player.unregister(); }
        },
    };
};
