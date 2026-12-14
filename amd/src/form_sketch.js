// This file is part of Moodle - https://moodle.org/
/**
 * Shared live diagram for native segment forms.
 *
 * @module local_modalview/segment_form_sketch
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design source-available software license; see LICENSE.md
 */
// This file is part of a 108design source-available software product.
// Copyright (C) 2026 Andreas Giesen <andreas@108design.com>.
// Licensed under the Software License in LICENSE.md.

/** Bind a segment-specific template and field groups to the shared preview pane. */
export const mount = (form, fieldItem, {template, groups, labels, render}) => {
    const areas = new Set();
    for (const [area, part, names] of groups) {
        names.split(' ').forEach(name => {
            const row = fieldItem(form, name);
            if (row) {
                row.dataset.sketchArea = area;
                row.dataset.sketchRegion = part;
                areas.add(area);
            }
        });
    }
    if (!areas.size) {
        return;
    }
    const pane = document.createElement('aside');
    pane.id = form.id + '-layout-sketch';
    pane.className = 'local-modalview-sketch-pane';
    pane.hidden = true;
    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'btn btn-outline-secondary btn-sm';
    toggle.textContent = labels.show;
    toggle.setAttribute('aria-controls', pane.id);
    toggle.setAttribute('aria-expanded', 'false');
    const toolbar = document.createElement('div');
    toolbar.className = 'local-modalview-sketch-toolbar';
    toolbar.append(toggle);
    form.prepend(toolbar, pane);

    let diagram;
    let legendItems;
    let animationFrame;
    const place = () => {
        if (pane.hidden) {
            return;
        }
        const bounds = form.getBoundingClientRect();
        const rtl = getComputedStyle(form).direction === 'rtl';
        const viewport = document.documentElement.clientWidth;
        const rem = parseFloat(getComputedStyle(document.documentElement).fontSize);
        form.classList.toggle('local-modalview-sketch-wide', bounds.width >= 68 * rem);
        form.style.setProperty('--fp-sketch-edge', Math.max(rem, rtl ? bounds.left : viewport - bounds.right) + 'px');
    };
    const close = () => {
        pane.hidden = true;
        form.classList.remove('local-modalview-sketch-open');
        toggle.textContent = labels.show;
        toggle.setAttribute('aria-expanded', 'false');
    };
    const refresh = () => {
        animationFrame = undefined;
        if (pane.hidden) {
            return;
        }
        render(form, diagram);
        const active = document.activeElement.closest('[data-sketch-region]');
        diagram.querySelectorAll('[data-sketch-part]').forEach(part => {
            part.classList.toggle('is-active', part.dataset.sketchPart === active?.dataset.sketchRegion);
        });
        legendItems.forEach(item => {
            item.classList.toggle('is-active', item.dataset.sketchArea === active?.dataset.sketchArea);
        });
    };
    const schedule = () => {
        if (!pane.hidden && animationFrame === undefined) {
            animationFrame = requestAnimationFrame(refresh);
        }
    };
    toggle.addEventListener('click', () => {
        if (!pane.hidden) {
            close();
            return;
        }
        if (!diagram) {
            pane.append(template.content.cloneNode(true));
            diagram = pane.querySelector('[data-sketch-canvas]');
            const title = pane.querySelector('[data-sketch-title]');
            title.id = pane.id + '-title';
            pane.setAttribute('aria-labelledby', title.id);
            legendItems = pane.querySelectorAll('[data-sketch-legend] [data-sketch-area]');
            legendItems.forEach(item => {
                item.hidden = !areas.has(item.dataset.sketchArea);
            });
        }
        pane.hidden = false;
        form.classList.add('local-modalview-sketch-open');
        toggle.textContent = labels.hide;
        toggle.setAttribute('aria-expanded', 'true');
        place();
        refresh();
    });
    new ResizeObserver(place).observe(form);
    window.addEventListener('resize', place, {passive: true});
    form.addEventListener('input', schedule);
    form.addEventListener('change', schedule);
    // Keep an interactive diagram's focused control alive until its click or key action runs.
    form.addEventListener('focusin', event => {
        if (!pane.contains(event.target)) {
            schedule();
        }
    });
    form.addEventListener('focusout', event => {
        if (!pane.contains(event.relatedTarget)) {
            schedule();
        }
    });
    toggle.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !pane.hidden) {
            event.preventDefault();
            close();
        }
    });
};
