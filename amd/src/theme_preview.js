// This file is part of Moodle - https://moodle.org/
/** Floating form sketch and native sample dialogs. @module local_modalview/theme_preview
 * @copyright 2026 Andreas Giesen @license See LICENSE.md */
import Modal from 'core/modal';
import ModalEvents from 'core/modal_events';
import {getStrings} from 'core/str';
import {load as loadUI} from 'local_modalview/ui';
import {applyTheme, readDraft, adaptCloseButton, initiallyMaximised} from 'local_modalview/presentation';
import {mount} from 'local_modalview/form_sketch';
import {init as initColours} from 'local_modalview/colour_picker';
import {bindDialog, fit, ratioValue} from 'local_modalview/media';

const icon = path => {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    for (const [key, value] of Object.entries({viewBox:'0 0 24 24', 'aria-hidden':'true', fill:'none',
        stroke:'currentColor', 'stroke-width':'1.6'})) { svg.setAttribute(key, value); }
    const line = document.createElementNS(svg.namespaceURI, 'path');
    line.setAttribute('d', path);
    svg.append(line);
    return svg;
};

export const init = async () => {
    const config = document.querySelector('[data-modalview-preview-config]');
    if (!config) { return; }
    const ui = await loadUI(config.dataset.bootstrapModule);
    const keys = ['sketchshow', 'sketchhide', 'previewactivity', 'expand', 'reduce', 'openpage', 'close', 'previewselected'];
    const values = await getStrings(keys.map(key => ({key, component:'local_modalview'})));
    const strings = Object.fromEntries(keys.map((key, index) => [key, values[index]]));
    const catalog = JSON.parse(config.dataset.previewThemes);
    const form = document.querySelector('.local-modalview-theme-editor form');
    if (form) {
        const seedCustom = () => {
            const fields = form.elements;
            const mode = name => fields.namedItem(name)?.value;
            const seed = (name, value) => {
                const input = fields.namedItem(name);
                if (input && input.value.trim() === '') {
                    input.value = value;
                    input.dispatchEvent(new Event('input', {bubbles:true}));
                }
            };
            for (const [name, width, colour] of [['border', 1, '#dee2e6'], ['outline', 4, '#312450']]) {
                if (mode(name) === 'custom') { seed(name + 'width', width); seed(name + 'colour', colour); }
            }
            for (const [axis, selector, pixels, relative] of [['width', 'size', 960, 80], ['height', 'height', 480, 70]]) {
                if (mode(selector) === 'custom') {
                    seed('custom' + axis, mode(axis + 'unit') === 'px' ? pixels : relative);
                }
                if (mode('sizing') === 'media') {
                    seed('media' + axis, mode('media' + axis + 'unit') === 'px' ? pixels : axis === 'width' ? 80 : 60);
                }
            }
            if (mode('surface') === 'colour') { seed('background', '#ffffff'); seed('headerbackground', '#ffffff'); }
        };
        if (!form.querySelector('[aria-invalid="true"], .is-invalid')) { seedCustom(); }
        form.addEventListener('change', event => {
            if (['border', 'outline', 'size', 'height', 'surface', 'sizing'].includes(event.target.name)) { seedCustom(); }
        });
        const invalid = form.querySelector('input.is-invalid, select.is-invalid, input[aria-invalid="true"], select[aria-invalid="true"]');
        if (invalid) {
            invalid.closest('fieldset')?.querySelector('[aria-expanded="false"]')?.click();
            invalid.focus();
        }
        initColours();
        let options = JSON.parse(config.dataset.previewOptions);
        mount(form, (owner, name) => owner.elements.namedItem(name)?.closest('.fitem'), {
            template: config.querySelector('[data-modalview-sketch]'),
            labels:{show:strings.sketchshow, hide:strings.sketchhide},
            groups:[
                ['segment', 'frame', 'outline outlinewidth outlinecolour border borderwidth bordercolour size height initialstate position customwidth widthunit customheight heightunit sizing mediaratio mediawidth mediawidthunit mediaheight mediaheightunit'],
                ['heading', 'header', 'title titlefontsize titleweight icon headerbackground'],
                ['content', 'content', 'surface background description completion navigation scormentry scormheader scormtoc scormnavigation'],
                ['spacing', 'spacing', 'padding'], ['controls', 'controls', 'chrome'],
            ],
            render: (owner, diagram) => {
                const draft = readDraft(owner, options);
                options = draft.options;
                diagram.closest('aside').querySelector('[data-sketch-invalid]').hidden = draft.valid;
                applyTheme(diagram, options);
                const maximised = initiallyMaximised(options);
                let width = maximised ? 316 : options.size === 'standard' ? 214
                    : options.size === 'custom' ? Math.min(290, Math.max(70, options.widthunit === 'px'
                        ? options.customwidth / 4 : options.customwidth * 2.9)) : 270;
                const header = options.chrome === 'overlay' ? 0 : options.chrome === 'toolbar' ? 12
                    : Math.max(22, (options.titlefontsize || 16) * .5 + 10);
                const padding = Math.min(20, options.padding * .4);
                let height = maximised || options.height === 'viewport' ? 174
                    : options.height === 'custom' ? Math.min(174, Math.max(55, options.heightunit === 'px'
                        ? options.customheight / 5 : options.customheight * 1.74)) : Math.min(174, 88 + header + 2 * padding);
                if (options.sizing === 'media' && !maximised) {
                    const media = fit(ratioValue(options.mediaratio),
                        options.mediawidthunit === 'px' ? Math.min(300, options.mediawidth / 5) : options.mediawidth * 3,
                        options.mediaheightunit === 'px' ? Math.min(174, options.mediaheight / 5) : options.mediaheight * 1.74,
                        padding * 2, header + padding * 2);
                    width = media.width; height = media.height;
                }
                const x = (320 - width) / 2;
                const y = maximised ? 8 : options.position === 'centre' ? (190 - height) / 2
                    : options.position === 'bottom' ? 182 - height : 8;
                const rect = (selector, left, top, w, h, visible = true) => {
                    const element = diagram.querySelector(selector);
                    for (const [key, value] of Object.entries({x:left, y:top, width:w, height:h})) {
                        element.setAttribute(key, Math.max(0, value));
                    }
                    element.style.display = visible ? '' : 'none';
                };
                rect('[data-sketch-modal]', x, y, width, height);
                rect('[data-sketch-outline]', x, y, width, height);
                const ring = diagram.querySelector('[data-sketch-outline]');
                ring.style.stroke = options.outline === 'custom' ? options.outlinecolour : '#8c939b';
                ring.style.strokeWidth = options.outline === 'custom' ? String(options.outlinewidth) : '3';
                const outline = diagram.querySelector('[data-sketch-modal]');
                outline.style.stroke = options.border === 'custom' ? options.bordercolour : '#8c939b';
                outline.style.strokeWidth = options.border === 'none' ? '0'
                    : options.border === 'custom' ? String(options.borderwidth * .5) : '1';
                rect('[data-sketch-header]', x + 1, y + 1, width - 2, header, header > 0);
                rect('[data-sketch-titlebar]', x + 8, y + 8, width * .4,
                    (options.titlefontsize || 16) * (options.titleweight === 'bold' ? .4 : .3),
                    options.chrome === 'header' && options.title === 'show');
                rect('[data-sketch-actions]', x + width - 30, y + 3, 23, options.chrome === 'header' ? 10 : 7);
                rect('[data-sketch-padding]', x + padding, y + header + padding, width - 2 * padding,
                    height - header - 2 * padding);
                const left = x + padding + 5;
                const top = y + header + padding + 8;
                rect('[data-sketch-description]', left, top, (width - 2 * padding) * .85, 4, options.description === 'show');
                for (let i = 0; i < 3; i++) {
                    rect(`[data-sketch-line="${i}"]`, left, top + 14 + i * 10, (width - 2 * padding) * (.8 - i * .12), 4);
                }
                rect('[data-sketch-completion]', left, y + height - 19, 47, 5, options.completion === 'show');
                rect('[data-sketch-navigation]', x + width - 54, y + height - 19, 41, 5, options.navigation === 'show');
            },
        });
        const help = config.querySelector('[data-sketch-help]');
        help.hidden = false;
        const toolbar = form.querySelector('.local-modalview-sketch-toolbar');
        const pane = form.querySelector('.local-modalview-sketch-pane');
        const toggle = toolbar.querySelector('button');
        const heading = document.querySelector('.local-modalview-theme-heading-row');
        toolbar.append(help);
        heading.append(toolbar);
        const dock = () => {
            const bounds = form.getBoundingClientRect();
            const title = heading.getBoundingClientRect();
            const rtl = getComputedStyle(form).direction === 'rtl';
            const edge = Math.max(16, rtl ? bounds.left : document.documentElement.clientWidth - bounds.right);
            form.style.setProperty('--fp-sketch-edge', edge + 'px');
            const nav = document.querySelector('nav.navbar, .navbar.fixed-top')?.getBoundingClientRect();
            const minimum = Math.max(68, (nav?.bottom || 60) + 8);
            const controlHeight = toolbar.getBoundingClientRect().height;
            const top = Math.max(minimum + controlHeight + 16, bounds.top);
            form.style.setProperty('--local-modalview-sketch-top', top + 'px');
            form.style.setProperty('--local-modalview-sketch-space', Math.max(80, innerHeight - top - 16) + 'px');
            const open = !pane.hidden;
            const floating = title.top < minimum;
            toolbar.classList.toggle('local-modalview-sketch-docked', floating);
            if (floating) {
                let y = Math.max(minimum, title.top + (title.height - controlHeight) / 2);
                if (open && form.classList.contains('local-modalview-sketch-wide') && title.bottom < minimum) {
                    const last = pane.getBoundingClientRect().bottom - controlHeight - 12;
                    y = Math.min(last, minimum + minimum - title.bottom);
                }
                toolbar.style.top = Math.max(minimum, y) + 'px';
                toolbar.style.insetInlineEnd = edge + 'px';
            } else {
                toolbar.style.removeProperty('top');
                toolbar.style.removeProperty('inset-inline-end');
            }
        };
        let queued = false;
        const scheduleDock = () => {
            if (!queued) { queued = true; requestAnimationFrame(() => { queued = false; dock(); }); }
        };
        toggle.addEventListener('click', dock);
        new ResizeObserver(scheduleDock).observe(form);
        new ResizeObserver(scheduleDock).observe(heading);
        window.addEventListener('resize', scheduleDock, {passive:true});
        document.addEventListener('scroll', scheduleDock, {capture:true, passive:true});
        pane.addEventListener('click', event => {
            const area = event.target.closest('[data-sketch-jump]')?.dataset.sketchJump;
            if (!area) { return; }
            const rows = [...form.querySelectorAll(`.fitem[data-sketch-area="${area}"]`)];
            const row = rows.find(row => !row.hidden && getComputedStyle(row).display !== 'none')
                || form.elements.namedItem('chrome')?.closest('.fitem');
            const target = row?.querySelector('select, input:not([type="hidden"]), textarea');
            target?.closest('fieldset')?.querySelector('[aria-expanded="false"]')?.click();
            target?.focus({preventScroll:true});
            row?.scrollIntoView({block:'start', behavior:matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'});
        });
        dock();
        return;
    }
    let active = false;
    const show = async (key, opener) => {
        if (active || !catalog[key]) { return; }
        active = true;
        const theme = catalog[key];
        try {
            const modal = await Modal.create({title:strings.previewactivity, show:false, large:true, scrollable:true,
                removeOnClose:true, returnElement:opener});
            const root = modal.getRoot();
            const element = root[0];
            element.classList.add('local-modalview-dialog', 'local-modalview-sample-dialog');
            element.dataset.modalviewSampleTheme = key;
            applyTheme(element, theme.options);
            const title = element.querySelector('.modal-title');
            const image = document.createElement('img');
            image.src = config.dataset.previewIcon; image.alt = ''; image.className = 'local-modalview-icon';
            image.hidden = theme.options.icon === 'hide';
            const name = document.createElement('span');
            name.className = theme.options.title === 'hide' ? 'sr-only visually-hidden' : 'local-modalview-title';
            name.textContent = strings.previewactivity;
            title.replaceChildren(image, name);
            modal.getBody()[0].append(config.querySelector('[data-modalview-sample]').content.cloneNode(true));
            if (theme.options.sizing === 'media') {
                const content = element.querySelector('.local-modalview-sample-content');
                content.querySelector('h3')?.remove();
                content.querySelector('p:not([data-preview-part])')?.remove();
                content.append(config.querySelector('[data-modalview-sample-media]').content.cloneNode(true));
                content.querySelector('.local-modalview-sample-media').style.setProperty('--local-modalview-media-ratio',
                    String(ratioValue(theme.options.mediaratio)));
            }
            for (const part of ['description', 'completion', 'navigation']) {
                element.querySelector(`[data-preview-part="${part}"]`).hidden = theme.options[part] === 'hide';
            }
            const toolbar = document.createElement('div');
            toolbar.className = 'local-modalview-toolbar';
            const page = document.createElement('button');
            page.type = 'button'; page.disabled = true;
            page.className = 'btn btn-link local-modalview-action';
            page.setAttribute('aria-label', strings.openpage);
            page.append(icon('M14 3h7v7M21 3l-9 9M10 3H3v18h18v-7'));
            const expand = document.createElement('button');
            expand.type = 'button'; expand.className = 'btn btn-link local-modalview-action';
            const update = () => {
                const maximised = element.classList.contains('local-modalview-maximised');
                const label = maximised ? strings.reduce : strings.expand;
                expand.setAttribute('aria-label', label);
                ui.setTooltipTitle(expand, label);
                expand.replaceChildren(icon(maximised ? 'M3 8h5V3M21 8h-5V3M3 16h5v5M21 16h-5v5'
                    : 'M8 3H3v5M16 3h5v5M3 16v5h5M21 16v5h-5'));
            };
            update();
            expand.addEventListener('click', () => { element.classList.toggle('local-modalview-maximised'); update(); });
            toolbar.append(page, expand);
            const close = element.querySelector('[data-action="hide"]');
            close.removeAttribute('title'); close.setAttribute('aria-label', strings.close);
            adaptCloseButton(close, icon);
            toolbar.append(close);
            element.querySelector('.modal-header').append(toolbar);
            const tips = [ui.tooltip(expand, expand.getAttribute('aria-label')), ui.tooltip(close, strings.close)];
            const mediaSizing = bindDialog(element, theme.options);
            root.one(ModalEvents.hidden, () => { tips.forEach(tip => tip.dispose()); mediaSizing?.destroy(); active = false; });
            modal.show();
            if (mediaSizing) {
                const content = element.querySelector('.local-modalview-sample-content');
                const media = element.querySelector('.local-modalview-sample-media');
                const body = modal.getBody()[0];
                const updateMedia = () => mediaSizing.update({ratio: ratioValue(theme.options.mediaratio),
                    extraWidth: content.offsetWidth - media.offsetWidth,
                    extraHeight: [...body.children].reduce((sum, node) => sum + node.getBoundingClientRect().height, 0)
                        - media.getBoundingClientRect().height});
                const observer = new ResizeObserver(updateMedia);
                observer.observe(content);
                root.one(ModalEvents.hidden, () => observer.disconnect());
                updateMedia();
            }
        } catch (error) {
            active = false;
            throw error;
        }
    };
    const selector = config.dataset.previewSelector && document.getElementById('id_' + config.dataset.previewSelector);
    if (selector) {
        const button = document.createElement('button');
        button.type = 'button'; button.className = 'btn btn-link local-modalview-rule-preview';
        button.setAttribute('aria-label', strings.previewselected);
        button.append(config.querySelector('[data-modalview-preview-icon]').content.cloneNode(true));
        button.addEventListener('click', () => show(selector.value, button));
        const group = document.createElement('span');
        group.className = 'local-modalview-rule-theme-control';
        selector.insertAdjacentElement('beforebegin', group);
        group.append(selector, button);
        const tip = ui.tooltip(button, strings.previewselected);
        button.addEventListener('click', () => tip.hide());
    }
    document.addEventListener('click', event => {
        const link = event.target.closest('[data-modalview-preview-theme]');
        if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) { return; }
        event.preventDefault();
        show(link.dataset.modalviewPreviewTheme, link);
    });
    if (config.dataset.previewOpen) {
        const opener = [...document.querySelectorAll('[data-modalview-preview-theme]')]
            .find(link => link.dataset.modalviewPreviewTheme === config.dataset.previewOpen);
        show(config.dataset.previewOpen, opener);
    }
};
