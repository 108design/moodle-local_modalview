<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Independent shared-pattern contextual help.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();
final class help {
    private static bool $prepared = false;
    private const TOPICS = ['inheritance', 'appearance', 'themes', 'preview', 'frontpage', 'scorm', 'compatibility'];

    public static function prepare(): void {
        global $PAGE;
        if ($PAGE->url->get_path() !== (new \moodle_url('/local/modalview/index.php'))->get_path()) {
            throw new \coding_exception('Unknown Modalview help page');
        }
        require_capability($PAGE->context->contextlevel === CONTEXT_SYSTEM ? 'moodle/site:config'
            : 'local/modalview:manage', $PAGE->context);
        self::$prepared = true;
        $PAGE->requires->css(new \moodle_url('/local/modalview/styles/context_help.css',
            ['rev' => get_config('local_modalview', 'version')]));
        $PAGE->requires->js_call_amd('local_modalview/help', 'init', [[
            'topic' => optional_param('modalviewhelp', '', PARAM_ALPHA),
            'bootstrapmodule' => compatibility::bootstrap_module(),
        ]]);
    }

    public static function navbar(\renderer_base $renderer): string {
        if (!self::$prepared) {
            return '';
        }
        $label = get_string('help');
        return \html_writer::tag('button', $renderer->pix_icon('i/circleinfo', ''), [
            'type' => 'button', 'class' => 'nav-link icon-no-margin local-modalview-help-navbar',
            'data-modalview-help-open' => '', 'aria-label' => $label, 'title' => $label,
            'aria-controls' => 'local-modalview-context-help', 'aria-expanded' => 'false',
        ]);
    }

    public static function icon(string $topic): string {
        global $PAGE;
        if (!in_array($topic, self::TOPICS, true)) {
            throw new \coding_exception('Unknown Modalview help topic');
        }
        $url = new \moodle_url($PAGE->url, ['modalviewhelp' => $topic]);
        $helplink = \html_writer::link($url, get_string('helpmore', 'local_modalview'));
        return \html_writer::tag('button', $PAGE->get_renderer('core')->pix_icon('i/circleinfo', ''), [
            'class' => 'btn btn-link p-0 icon-no-margin help-icon local-modalview-info', 'type' => 'button',
            'data-modalview-content' => get_string('help_' . $topic . '_brief', 'local_modalview') . ' ' . $helplink,
            'aria-label' => get_string('help_' . $topic, 'local_modalview'),
        ]);
    }

    public static function footer(\core\hook\output\before_footer_html_generation $hook): void {
        $hook->add_html(output::frame_controls());
        if (self::$prepared) {
            $hook->add_html(self::render());
        }
    }

    private static function render(): string {
        global $OUTPUT;
        $select = [];
        $articles = '';
        foreach (self::TOPICS as $topic) {
            $title = get_string('help_' . $topic, 'local_modalview');
            $select[$topic] = $title;
            $articles .= \html_writer::tag('article', \html_writer::tag('h3', $title,
                ['class' => 'h5', 'tabindex' => '-1']) . get_string('help_' . $topic . '_article', 'local_modalview'),
                ['data-modalview-article' => $topic, 'hidden' => 'hidden']);
        }
        $choices = \html_writer::tag('label', get_string('helptopics', 'local_modalview'),
            ['for' => 'local-modalview-help-topic'])
            . \html_writer::select($select, 'modalview_topic', 'inheritance', null,
                ['id' => 'local-modalview-help-topic', 'class' => 'custom-select form-select']);
        $close = \html_writer::tag('button', '<svg class="design108-panel-close-icon" viewBox="0 0 16 16"'
            . ' width="16" height="16" aria-hidden="true" focusable="false"'
            . ' fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M3 3l10 10M13 3L3 13"/></svg>', [
                'type' => 'button', 'class' => 'btn btn-secondary btn-sm local-modalview-help-close',
                'data-modalview-help-close' => '', 'aria-label' => get_string('closebuttontitle'),
            ]);
        $brand = \html_writer::empty_tag('img', ['src' => $OUTPUT->image_url('helpbrand', 'local_modalview'),
            'alt' => get_string('pluginname', 'local_modalview'), 'class' => 'local-modalview-help-brand', 'width' => 25, 'height' => 24]);
        return \html_writer::tag('aside',
            \html_writer::tag('header', \html_writer::div($choices, 'local-modalview-help-choices') . $brand . $close,
                ['class' => 'local-modalview-help-header'])
            . \html_writer::div($articles, 'local-modalview-help-content'), [
                'id' => 'local-modalview-context-help', 'class' => 'local-modalview-context-help',
                'aria-label' => get_string('help'), 'hidden' => 'hidden',
            ]);
    }
}
