<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native modal theme administration within the parent tabs.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\output;
use local_modalview\local\themes;
defined('MOODLE_INTERNAL') || die();

final class themes_page {
    private ?\local_modalview\form\theme $form = null;
    private string $deleting = '';
    private string $name = '';
    private \moodle_url $base;

    public function __construct(private int $courseid = 0) {
        themes::require_manage($this->courseid);
        $this->base = new \moodle_url('/local/modalview/index.php', ['tab' => 'themes', 'courseid' => $this->courseid]);
        $action = optional_param('action', '', PARAM_ALPHA);
        $key = optional_param('theme', '', PARAM_ALPHANUMEXT);
        if (!in_array($action, ['', 'create', 'edit', 'duplicate', 'delete'], true)) {
            throw new \invalid_parameter_exception('Unknown theme action');
        }
        if ($action === '') {
            $preview = optional_param('preview', 'compact', PARAM_ALPHANUMEXT);
            if (!array_key_exists($preview, themes::choices(false, $this->courseid))) {
                throw new \invalid_parameter_exception('Unknown preview theme');
            }
            return;
        }
        if ($action !== 'create' && !array_key_exists($key, themes::choices(false, $this->courseid))) {
            throw new \invalid_parameter_exception('Unknown Modalview theme');
        }
        if (in_array($action, ['edit', 'delete'], true) && !isset(themes::catalog($this->courseid)[$key])) {
            throw new \invalid_parameter_exception('Supplied templates cannot be changed');
        }
        if ($action === 'delete') {
            if (optional_param('confirm', false, PARAM_BOOL)) {
                require_sesskey();
                if (!data_submitted()) {
                    throw new \invalid_parameter_exception('POST required');
                }
                themes::delete($key, required_param('revision', PARAM_ALPHANUM), $this->courseid);
                redirect($this->base, get_string('themedeleted', 'local_modalview'), null,
                    \core\output\notification::NOTIFY_SUCCESS);
            }
            $this->deleting = $key;
            return;
        }
        $url = new \moodle_url($this->base, ['action' => $action, 'theme' => $key]);
        $editing = $action === 'edit' ? $key : '';
        $this->form = new \local_modalview\form\theme($url, ['editing' => $editing, 'courseid' => $this->courseid]);
        if ($this->form->is_cancelled()) {
            redirect($this->base);
        }
        if ($data = $this->form->get_data()) {
            require_sesskey();
            themes::save($editing, $data->name, \local_modalview\form\theme::options($data), $data->revision, $this->courseid);
            redirect($this->base, get_string('themesaved', 'local_modalview'), null,
                \core\output\notification::NOTIFY_SUCCESS);
        }
        $name = $action === 'edit' ? themes::name($key, $this->courseid) : ($action === 'duplicate'
            ? get_string('themecopy', 'local_modalview', themes::name($key, $this->courseid)) : '');
        $options = themes::options($key ?: 'compact', $this->courseid);
        if (!$options['titlefontsize']) {
            $options['titlefontsize'] = '';
        }
        $this->form->set_data(['name' => $name] + $options);
        $this->name = $name ?: get_string('themecreate', 'local_modalview');
    }

    public function render(): void {
        global $OUTPUT;
        $c = 'local_modalview';
        if ($this->form) {
            echo \html_writer::start_div('local-modalview-theme-heading-row');
            echo $OUTPUT->heading(s($this->name), 2, 'local-modalview-theme-heading');
            echo \html_writer::end_div();
        }
        echo \html_writer::tag('p', get_string($this->courseid ? 'coursethemes_desc' : 'themes_desc', $c) . ' ' . \local_modalview\local\help::icon('themes'));
        if ($this->deleting !== '') {
            if (themes::usage($this->deleting, $this->courseid)) {
                echo $OUTPUT->notification(get_string('themeinuse', $c), \core\output\notification::NOTIFY_WARNING);
                echo $OUTPUT->action_icon($this->base, new \pix_icon('i/return', get_string('back')));
            } else {
                $url = new \moodle_url($this->base, ['action' => 'delete', 'theme' => $this->deleting,
                    'confirm' => 1, 'revision' => themes::revision($this->courseid)]);
                echo $OUTPUT->confirm(get_string('themedeleteconfirm', $c, s(themes::name($this->deleting, $this->courseid))),
                    new \single_button($url, get_string('delete'), 'post'), $this->base);
            }
            return;
        }
        if ($this->form) {
            echo $OUTPUT->action_icon($this->base, new \pix_icon('i/return', get_string('back')));
            echo \html_writer::start_div('local-modalview-theme-editor');
            $this->form->display();
            echo theme_preview::render(optional_param('theme', 'compact', PARAM_ALPHANUMEXT) ?: 'compact', true, null, $this->courseid);
            echo \html_writer::end_div();
            return;
        }
        $preview = optional_param('preview', 'compact', PARAM_ALPHANUMEXT);
        if (!array_key_exists($preview, themes::choices(false, $this->courseid))) {
            throw new \invalid_parameter_exception('Unknown preview theme');
        }
        echo \html_writer::div(\html_writer::link(new \moodle_url($this->base, ['action' => 'create']),
            $OUTPUT->pix_icon('t/add', '') . get_string('themecreate', $c), ['class' => 'btn btn-primary']),
            'local-modalview-theme-toolbar');
        echo theme_preview::render($preview, false, null, $this->courseid);
        $table = new \html_table();
        $table->head = [get_string('name'), get_string('themetype', $c), get_string('themefeatures', $c),
            get_string('themeuses', $c), get_string('actions')];
        $owned = themes::catalog($this->courseid);
        foreach (themes::choices(false, $this->courseid) as $key => $name) {
            $readonly = !isset($owned[$key]);
            $options = themes::options($key, $this->courseid);
            $dimensions = $options['sizing'] === 'media'
                ? [get_string('sizing_media', $c), $options['mediawidth'] . ' ' . $options['mediawidthunit'] . ' × '
                    . $options['mediaheight'] . ' ' . $options['mediaheightunit'],
                    $options['mediaratio'] === 'auto' ? get_string('mediaratio_auto', $c) : $options['mediaratio']]
                : [get_string('option_' . $options['size'], $c), get_string('height_' . $options['height'], $c)];
            $parts = [...$dimensions, $options['padding'] . ' px',
                get_string('chrome_' . $options['chrome'], $c),
                get_string('position_' . $options['position'], $c),
                get_string('surface_' . $options['surface'], $c)];
            foreach (['description', 'completion', 'navigation'] as $feature) {
                if ($options[$feature] === 'show') {
                    $parts[] = get_string('display_' . $feature, $c);
                }
            }
            $usage = themes::usage($key, $this->courseid);
            $actions = $OUTPUT->action_icon(new \moodle_url($this->base, ['action' => 'duplicate', 'theme' => $key]),
                new \pix_icon('t/copy', get_string('duplicate') . ': ' . $name));
            $previewurl = new \moodle_url($this->base, ['preview' => $key]);
            $actions = $OUTPUT->action_icon($previewurl,
                new \pix_icon('i/preview', get_string('preview') . ': ' . $name), null,
                ['data-modalview-preview-theme'=>$key]) . $actions;
            if (!$readonly) {
                $actions = $OUTPUT->action_icon(new \moodle_url($this->base, ['action' => 'edit', 'theme' => $key]),
                    new \pix_icon('t/edit', get_string('edit') . ': ' . $name)) . $actions;
                if (!$usage) {
                    $actions .= $OUTPUT->action_icon(new \moodle_url($this->base, ['action' => 'delete', 'theme' => $key]),
                        new \pix_icon('t/delete', get_string('delete') . ': ' . $name));
                }
            }
            $actioncell = new \html_table_cell(\html_writer::div($actions, 'local-modalview-theme-actions'));
            $actioncell->attributes['class'] = 'local-modalview-theme-actions-cell';
            $table->data[] = [s($name), get_string($readonly ? (in_array($key, themes::BUILTINS, true) ? 'themetemplate' : 'themeglobal') : ($this->courseid ? 'themecourse' : 'themeown'), $c),
                s(implode(' · ', $parts)), $usage, $actioncell];
        }
        echo \html_writer::div(\html_writer::table($table), 'table-responsive local-modalview-theme-table');
    }
}
