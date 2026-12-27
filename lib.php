<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native Moodle integration.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();

/** One common collapsible region, independent of the installed module's form implementation. */
function local_modalview_coursemodule_standard_elements($formwrapper, $mform): void {
    global $PAGE;
    $context = $formwrapper->get_context();
    if (!has_capability('local/modalview:manage', $context)
            || !has_capability('moodle/course:manageactivities', $context)) {
        return;
    }
    // Native form data identifies the type before a new activity has a course-module record.
    $modname = (string)($formwrapper->get_current()->modulename ?? '');
    if ($modname === '' || \local_modalview\local\activity_types::status($modname) !== 'enabled') {
        return;
    }
    $courseid = (int)$context->get_course_context()->instanceid;
    $inherited = \local_modalview\local\policy::inherited_rule($courseid, $modname, true);
    \local_modalview\form\rule::add_fields($mform, 'local_modalview_', true, $courseid, $inherited);
    $PAGE->requires->css(new moodle_url('/local/modalview/styles/colour_picker.css',
        ['rev' => get_config('local_modalview', 'version')]));
    $PAGE->requires->js_call_amd('local_modalview/activity_form', 'init');
    $mform->addElement('hidden', 'local_modalview_present', 1);
    $mform->setType('local_modalview_present', PARAM_BOOL);
    $cm = $formwrapper->get_coursemodule();
    if ($cm) {
        $rule = (new \local_modalview\local\repository())->get((int)$cm->course, '', (int)$cm->id);
        foreach (\local_modalview\form\rule::defaults($rule, 'local_modalview_') as $name => $value) {
            $mform->setDefault($name, $value);
        }
        $cminfo = get_fast_modinfo((int)$cm->course)->get_cm((int)$cm->id);
        $decision = \local_modalview\local\policy::resolve($cminfo);
        if (!isset($rule['presentation']['activity']['colours'])) {
            foreach (['background', 'headerbackground'] as $key) {
                $mform->setDefault('local_modalview_' . $key, $decision['presentation'][$key]);
            }
        }
        $text = get_string('effectivevalue', 'local_modalview', (object)[
            'mode' => get_string('mode_' . $decision['mode'], 'local_modalview'),
            'source' => get_string('source_' . $decision['source'], 'local_modalview'),
        ]);
        if ($decision['reason']) {
            $text .= ' ' . get_string('reason_' . $decision['reason'], 'local_modalview');
        }
        $mform->addElement('static', 'local_modalview_effective', get_string('effective', 'local_modalview'), $text);
        if (in_array($decision['reason'], ['frontpagecourse', 'frontpageembedded'], true)) {
            $mform->freeze('local_modalview_mode');
        }
    } else {
        $mform->addElement('static', 'local_modalview_effective', '', get_string('newactivity', 'local_modalview'));
    }
    // Keep later plugins' shared fields in their existing region, outside this plugin's own section.
    if ($mform->elementExists('modstandardelshdr')) {
        foreach (['header', 'mode', 'inheritedmode', 'profile', 'mediafallback', 'mediafallbackcustom', 'initialstate', 'colours',
                'background', 'headerbackground', 'present', 'effective'] as $suffix) {
            $name = 'local_modalview_' . $suffix;
            $mform->insertElementBefore($mform->removeElement($name, false), 'modstandardelshdr');
        }
    }
}

/** Persist only after Moodle validated and saved the actual module. */
function local_modalview_coursemodule_edit_post_actions($data, $course) {
    if (empty($data->local_modalview_present) || !isset($data->local_modalview_mode) || empty($data->coursemodule)) {
        return $data;
    }
    $cm = get_coursemodule_from_id(null, (int)$data->coursemodule, (int)$course->id, false, MUST_EXIST);
    $context = context_module::instance($cm->id);
    require_capability('local/modalview:manage', $context);
    require_capability('moodle/course:manageactivities', $context);
    (new \local_modalview\local\repository())->save((int)$course->id, '', (int)$cm->id,
        (string)$data->local_modalview_mode, \local_modalview\form\rule::values($data, 'local_modalview_', (int)$course->id));
    return $data;
}

/** Reject malformed preferences before Moodle persists the activity itself. */
function local_modalview_coursemodule_validation($formwrapper, $data): array {
    $data = (object)$data;
    if (empty($data->local_modalview_present)) {
        return [];
    }
    $errors = \local_modalview\form\rule::activity_errors($data, 'local_modalview_');
    if (!in_array($data->local_modalview_mode ?? '', ['inherit', 'page', 'modal'], true)) {
        $errors['local_modalview_mode'] = get_string('invaliddata', 'error');
    }
    try {
        \local_modalview\form\rule::values($data, 'local_modalview_', (int)$formwrapper->get_context()->get_course_context()->instanceid);
    } catch (\invalid_parameter_exception $exception) {
        if (!$errors) { $errors['local_modalview_profile'] = get_string('invaliddata', 'error'); }
    }
    return $errors;
}

/** Ordinary course settings entry, with no block dependency. */
function local_modalview_extend_navigation_course(navigation_node $navigation, stdClass $course, context $context): void {
    if (has_capability('local/modalview:manage', $context)) {
        $navigation->add(get_string('pluginname', 'local_modalview'),
            new moodle_url('/local/modalview/index.php', ['courseid' => $course->id]),
            navigation_node::TYPE_SETTING, null, 'local_modalview', new pix_icon('adminbrand', '', 'local_modalview'));
    }
}

/** Exactly one independent help entry, only on the plugin's own authorised pages. */
function local_modalview_render_navbar_output(renderer_base $renderer): string {
    return \local_modalview\local\help::navbar($renderer);
}
