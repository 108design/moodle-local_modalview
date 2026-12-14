<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native site/course policy management.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/lib.php');

$courseid = optional_param('courseid', 0, PARAM_INT);
$modname = optional_param('modname', '', PARAM_PLUGIN);
$tab = optional_param('tab', 'settings', PARAM_ALPHA);
$query = optional_param('q', '', PARAM_TEXT);
$filtertype = optional_param('activitytype', '', PARAM_PLUGIN);
if (!in_array($tab, ['settings', 'activities', 'themes'], true)) {
    throw new invalid_parameter_exception('Invalid view');
}
$course = $courseid ? get_course($courseid) : null;
if ($course) {
    require_login($course);
    $context = context_course::instance($courseid);
    require_capability('local/modalview:manage', $context);
    $PAGE->set_course($course);
    $PAGE->set_context($context);
    $PAGE->set_pagelayout('incourse');
    $PAGE->set_heading($course->fullname);
} else {
    require_login();
    require_capability('moodle/site:config', context_system::instance());
    admin_externalpage_setup('local_modalview');
    $PAGE->set_heading(get_string('pluginname', 'local_modalview'));
}
$url = new moodle_url('/local/modalview/index.php', ['courseid' => $courseid, 'tab' => $tab]);
if ($modname !== '') {
    if (!array_key_exists($modname, \core_component::get_plugin_list('mod'))) {
        throw new invalid_parameter_exception('Unknown activity type');
    }
    $url->param('modname', $modname);
}
$PAGE->set_url($url);
$PAGE->set_title(get_string('pluginname', 'local_modalview'));
$baseurl = new moodle_url('/local/modalview/index.php', ['courseid' => $courseid]);
$sitebase = !$courseid && $modname === '';
$repository = new \local_modalview\local\repository();
$form = null;
$themespage = $tab === 'themes' ? new \local_modalview\output\themes_page($courseid) : null;
if ($tab === 'settings') {
    $form = new \local_modalview\form\rule($url, compact('courseid', 'modname', 'sitebase'));
    if ($form->is_cancelled()) {
        redirect($modname !== '' ? $baseurl : ($course ? new moodle_url('/course/view.php', ['id' => $courseid])
            : new moodle_url('/admin/search.php')));
    }
    if ($data = $form->get_data()) {
        require_sesskey();
        $options = \local_modalview\form\rule::values($data, 'mv_', $courseid);
        if ($sitebase) {
            set_config('enabled', empty($data->enabled) ? 0 : 1, 'local_modalview');
            set_config('defaultmode', $data->mv_mode, 'local_modalview');
            set_config('presentation', json_encode($options, JSON_THROW_ON_ERROR), 'local_modalview');
            foreach (\local_modalview\local\indicators::form_values($data, true) as $key => $value) {
                set_config($key . 'indicators', $value === 'show' ? 1 : 0, 'local_modalview');
            }
            $generic = array_values(array_intersect((array)($data->generictypes ?? []),
                array_keys(\core_component::get_plugin_list('mod'))));
            set_config('generictypes', implode(',', $generic), 'local_modalview');
        } else {
            $hints = $courseid && $modname === '' ? \local_modalview\local\indicators::form_values($data, false) : null;
            $repository->save($courseid, $modname, 0, $data->mv_mode, $options, $hints);
        }
        redirect($url, get_string('saved', 'local_modalview'), null, \core\output\notification::NOTIFY_SUCCESS);
    }
    $rule = $sitebase ? ['mode' => get_config('local_modalview', 'defaultmode') ?: 'page',
        'presentation' => json_decode(get_config('local_modalview', 'presentation') ?: '{}', true)]
        : $repository->get($courseid, $modname);
    $values = \local_modalview\form\rule::defaults($rule, 'mv_');
    if ($sitebase && $values['mv_profile'] === 'inherit') {
        $values['mv_profile'] = 'compact';
    }
    $values['enabled'] = (int)get_config('local_modalview', 'enabled');
    foreach (\local_modalview\local\indicators::KEYS as $key) {
        $values['indicator_' . $key] = $sitebase ? (int)\local_modalview\local\indicators::site()[$key]
            : ($rule['indicators'][$key] ?? 'inherit');
    }
    $values['generictypes'] = array_filter(explode(',', get_config('local_modalview', 'generictypes') ?: ''));
    $form->set_data($values);
}
\local_modalview\local\help::prepare();
$PAGE->requires->css(new moodle_url('/local/modalview/styles/modalview.css'));
if (in_array($tab, ['themes', 'settings'], true)) {
    $PAGE->requires->css(new moodle_url('/local/modalview/styles/theme_preview.css',
        ['rev'=>get_config('local_modalview', 'version')]));
    $PAGE->requires->js_call_amd('local_modalview/theme_preview', 'init');
}
if ($tab === 'themes') {
    foreach (['form_sketch', 'colour_picker'] as $asset) {
        $PAGE->requires->css(new moodle_url('/local/modalview/styles/' . $asset . '.css',
            ['rev' => get_config('local_modalview', 'version')]));
    }
}
if ($tab === 'activities') {
    $PAGE->requires->css(new moodle_url('/local/modalview/styles/search.css'));
    $PAGE->requires->js_call_amd('local_modalview/search_managers', 'init');
}
echo $OUTPUT->header();
if ($course) {
    echo html_writer::tag('h2', html_writer::empty_tag('img', [
        'src' => $OUTPUT->image_url('adminbrand', 'local_modalview'), 'alt' => '', 'aria-hidden' => 'true',
        'width' => 32, 'height' => 32, 'class' => 'local-modalview-brand'])
        . html_writer::span(get_string('pluginname', 'local_modalview')), ['class' => 'local-modalview-heading mb-3']);
}
$tabs = [new tabobject('settings', $baseurl, get_string('settings'), '', $modname !== '')];
if (!$course || has_capability('local/modalview:managethemes', $context)) {
    $tabs[] = new tabobject('themes', new moodle_url($baseurl, ['tab' => 'themes']),
        get_string('themes', 'local_modalview'), '', optional_param('action', '', PARAM_ALPHA) !== '');
}
if ($course) {
    $tabs[] = new tabobject('activities', new moodle_url($baseurl, ['tab' => 'activities']),
        get_string('activities'));
}
echo $OUTPUT->tabtree($tabs, $tab);
if ($modname !== '') {
    echo $OUTPUT->heading(get_string('pluginname', $modname), 3);
    echo $OUTPUT->action_icon($baseurl, new pix_icon('i/return', get_string('back')));
}
if ($themespage) {
    $themespage->render();
} else {
    echo html_writer::tag('p', get_string('cascade_desc', 'local_modalview') . ' '
        . \local_modalview\local\help::icon('inheritance'));
}
if ($form) {
    $form->display();
    echo \local_modalview\output\theme_preview::render('compact', false,
        \local_modalview\local\policy::inherited_presentation($courseid, $modname), $courseid);
}
if ($tab === 'activities' && $course) {
    $cms = array_filter(get_fast_modinfo($course)->get_cms(), static fn($cm) => $cm->uservisible
        && has_capability('moodle/course:manageactivities', $cm->context));
    $types = ['' => get_string('all')];
    foreach ($cms as $cm) {
        $types[$cm->modname] = get_string('pluginname', $cm->modname);
    }
    echo html_writer::start_div('', ['data-search-bar-scope' => 'modalview-activities']);
    echo \local_modalview\output\search_bar::controls(new moodle_url($baseurl, ['tab' => 'activities']), [
        'q' => ['label' => get_string('search'), 'placeholder' => get_string('searchactivities', 'local_modalview'),
            'value' => $query],
        'activitytype' => ['label' => get_string('activitytype', 'local_modalview'), 'value' => $filtertype,
            'options' => $types],
    ], 'modalview-activities');
    $table = new html_table();
    $table->head = [get_string('name'), get_string('activitytype', 'local_modalview'),
        get_string('opening', 'local_modalview'), get_string('effective', 'local_modalview'), get_string('edit')];
    $records = $repository->for_course($courseid);
    $individual = [];
    foreach ($records as $record) {
        if ($record->cmid) {
            $individual[$record->cmid] = $record->mode;
        }
    }
    foreach ($cms as $cm) {
        if (($filtertype && $cm->modname !== $filtertype)
                || ($query !== '' && !str_contains(core_text::strtolower(html_to_text($cm->name)), core_text::strtolower($query)))) {
            continue;
        }
        $decision = \local_modalview\local\policy::resolve($cm, $records);
        $effective = get_string('effectivevalue', 'local_modalview', (object)[
            'mode' => get_string('mode_' . $decision['mode'], 'local_modalview'),
            'source' => get_string('source_' . $decision['source'], 'local_modalview'),
        ]);
        if ($decision['reason']) {
            $effective .= html_writer::div(get_string('reason_' . $decision['reason'], 'local_modalview'), 'small text-muted');
        }
        $edit = new moodle_url('/course/modedit.php', ['update' => $cm->id]);
        $edit->set_anchor('id_local_modalview_header');
        $table->data[] = [format_string($cm->name, true, ['context' => $cm->context]), get_string('pluginname', $cm->modname),
            get_string('mode_' . ($individual[$cm->id] ?? 'inherit'), 'local_modalview'),
            $effective, $OUTPUT->action_icon($edit, new pix_icon('t/edit', get_string('edit') . ': ' . format_string($cm->name)))];
    }
    echo html_writer::div(html_writer::table($table), 'table-responsive', ['data-search-bar-results' => '1']);
    echo html_writer::end_div();
} else if ($modname === '' && !$themespage) {
    echo $OUTPUT->heading(get_string('types', 'local_modalview'), 3);
    echo html_writer::tag('p', get_string('types_desc', 'local_modalview') . ' '
        . \local_modalview\local\help::icon('compatibility'));
    $table = new html_table();
    $table->head = [get_string('activitytype', 'local_modalview'), get_string('opening', 'local_modalview'), get_string('profile', 'local_modalview'), get_string('edit')];
    foreach (\core_component::get_plugin_list('mod') as $type => $unused) {
        $rule = $repository->get($courseid, $type);
        $edit = new moodle_url($baseurl, ['modname' => $type]);
        $table->data[] = [get_string('pluginname', $type), get_string('mode_' . $rule['mode'], 'local_modalview'),
            s(\local_modalview\local\themes::name($rule['presentation']['profile'] ?? 'inherit', $courseid)),
            $OUTPUT->action_icon($edit, new pix_icon('t/edit', get_string('edit') . ': ' . get_string('pluginname', $type)))];
    }
    echo html_writer::div(html_writer::table($table), 'table-responsive');
}
echo $OUTPUT->footer();
