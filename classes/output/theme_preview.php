<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Inert sketch and example-modal templates; no activity is opened.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\output;
use local_modalview\local\themes;
defined('MOODLE_INTERNAL') || die();

final class theme_preview {
    public static function render(string $key = 'compact', bool $editor = false, ?array $inherited = null, int $courseid = 0): string {
        global $OUTPUT;
        $c = 'local_modalview';
        $catalog = [];
        foreach (themes::choices(false, $courseid) as $id => $name) {
            $catalog[$id] = ['name' => $name, 'options' => themes::options($id, $courseid)];
        }
        if ($inherited !== null) {
            $catalog['inherit'] = ['name' => get_string('profile_inherit', $c), 'options' => $inherited];
        }
        $body = \html_writer::div(
            \html_writer::tag('p', get_string('previewdescription', $c), ['data-preview-part' => 'description'])
            . \html_writer::tag('h3', get_string('previewcontent', $c), ['class' => 'h4'])
            . \html_writer::tag('p', get_string('previewbody', $c)), 'local-modalview-sample-content');
        $body .= \html_writer::div('✓ ' . get_string('display_completion', $c), 'local-modalview-completion',
            ['data-preview-part' => 'completion']);
        $body .= \html_writer::div('← ' . get_string('display_navigation', $c) . ' →', 'local-modalview-navigation',
            ['data-preview-part' => 'navigation']);
        $html = \html_writer::tag('template', $body, ['data-modalview-sample' => '']);
        $html .= \html_writer::tag('template', \html_writer::div(
            '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 3v18l15-9z"/></svg>',
            'local-modalview-sample-media', ['role' => 'img', 'aria-label' => get_string('previewmedia', $c)]),
            ['data-modalview-sample-media' => '']);
        $html .= \html_writer::tag('template', $OUTPUT->pix_icon('i/preview', '', 'core'),
            ['data-modalview-preview-icon' => '']);
        if ($editor) {
            $html .= \html_writer::span(\local_modalview\local\help::icon('preview'), '',
                ['data-sketch-help' => '', 'hidden' => 'hidden']);
            $svg = '<svg viewBox="0 0 320 190" class="local-modalview-sketch" aria-hidden="true">'
                . '<rect x="1" y="1" width="318" height="188" rx="8" class="local-modalview-sketch-window"/>'
                . '<g data-sketch-part="frame" data-sketch-area="segment"><rect data-sketch-outline rx="5" fill="none"/><rect data-sketch-modal rx="5"/></g>'
                . '<g data-sketch-part="header" data-sketch-area="heading"><rect data-sketch-header/><rect data-sketch-titlebar rx="2"/></g>'
                . '<g data-sketch-part="content" data-sketch-area="content"><rect data-sketch-description rx="2"/>'
                . '<rect data-sketch-line="0" rx="2"/><rect data-sketch-line="1" rx="2"/>'
                . '<rect data-sketch-line="2" rx="2"/><rect data-sketch-completion rx="2"/>'
                . '<rect data-sketch-navigation rx="2"/></g>'
                . '<g data-sketch-part="spacing" data-sketch-area="spacing"><rect data-sketch-padding/></g>'
                . '<g data-sketch-part="controls" data-sketch-area="controls"><rect data-sketch-actions rx="3"/></g></svg>';
            $legend = '';
            foreach (['segment' => 'sketchframe', 'heading' => 'chrome_header', 'content' => 'previewcontent',
                    'spacing' => 'themepadding', 'controls' => 'themechrome'] as $area => $string) {
                $label = get_string($string, $c);
                $button = \html_writer::tag('button', $label, ['type' => 'button',
                    'data-sketch-jump' => $area, 'aria-label' => get_string('sketchjump', $c, $label)]);
                $legend .= \html_writer::tag('li', $button, ['data-sketch-area' => $area]);
            }
            $html .= \html_writer::tag('template',
                \html_writer::tag('h2', get_string('sketchtitle', $c), ['class' => 'h6 mb-0', 'data-sketch-title' => ''])
                . \html_writer::div($svg, '', ['data-sketch-canvas' => '', 'aria-hidden' => 'true'])
                . \html_writer::tag('ul', $legend, ['class' => 'local-modalview-sketch-legend', 'data-sketch-legend' => ''])
                . \html_writer::div('', 'local-modalview-sketch-toggle-space', ['aria-hidden' => 'true'])
                . \html_writer::tag('p', get_string('previewinvalid', $c), ['hidden' => 'hidden',
                    'data-sketch-invalid' => '', 'class' => 'small mb-0', 'role' => 'status']),
                ['data-modalview-sketch' => '']);
        }
        return \html_writer::div($html, '', ['data-modalview-preview-config' => '',
            'data-bootstrap-module' => \local_modalview\local\compatibility::bootstrap_module(),
            'data-preview-icon' => $OUTPUT->image_url('monologo', 'mod_page')->out(false),
            'data-preview-options' => json_encode(themes::options($key, $courseid), JSON_THROW_ON_ERROR),
            'data-preview-themes' => json_encode($catalog, JSON_THROW_ON_ERROR),
            'data-preview-selector' => $inherited !== null ? 'mv_profile' : '',
            'data-preview-open' => $editor ? '' : optional_param('preview', '', PARAM_ALPHANUMEXT)]);
    }
}
