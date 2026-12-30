<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Reader-only native output adaptation.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

final class output {
    private static ?array $frame = null;

    /** Run after the activity established its real module context and before its native header. */
    public static function prepare(\core\hook\output\before_http_headers $hook): void {
        global $PAGE, $CFG, $DB, $USER;
        if (CLI_SCRIPT || !get_config('local_modalview', 'enabled') || during_initial_install()) {
            return;
        }
        $token = optional_param('modalview', '', PARAM_ALPHANUM);
        if (!$token && $PAGE->cm) {
            // A native POST/redirect may preserve only its same-module Referer. It still needs a valid session ticket.
            $referer = $_SERVER['HTTP_REFERER'] ?? '';
            $origin = parse_url($CFG->wwwroot);
            $previous = parse_url($referer);
            if (is_array($previous) && ($previous['scheme'] ?? '') === ($origin['scheme'] ?? '')
                    && ($previous['host'] ?? '') === ($origin['host'] ?? '')
                    && ($previous['port'] ?? null) === ($origin['port'] ?? null)) {
                parse_str($previous['query'] ?? '', $params);
                if (launch::allows_path($PAGE->cm, $previous['path'] ?? '', $params)
                        && is_string($params['modalview'] ?? null)) {
                    $token = clean_param($params['modalview'], PARAM_ALPHANUM);
                }
            }
        }
        $ticket = $token ? launch::get($token) : null;
        // Check the route before require_login() can reset a nested native player's embedded layout.
        if ($ticket && $PAGE->cm && (int)$PAGE->cm->id === (int)$ticket['cmid']
                && launch::allows_path($PAGE->cm, $PAGE->url->get_path(), $_REQUEST)) {
            $cm = launch::target((int)$ticket['cmid'], (int)$ticket['originid']);
            $decision = policy::resolve($cm);
            if ($decision['mode'] === 'modal' && launch::allows_path($cm, $PAGE->url->get_path(), $_REQUEST)) {
                self::require_styles();
                self::$frame = $decision['presentation'];
                $PAGE->set_pagelayout('embedded');
                if (method_exists($PAGE, 'set_show_navigation_footer')) {
                    $PAGE->set_show_navigation_footer(false);
                }
                $PAGE->add_body_class('local-modalview-frame');
                if ($cm->modname === 'scorm') {
                    $PAGE->add_body_class('local-modalview-scorm-activity');
                }
                $scormplayer = $cm->modname === 'scorm'
                    && $PAGE->url->get_path() === (new \moodle_url('/mod/scorm/player.php'))->get_path();
                if ($scormplayer) {
                    $PAGE->add_body_class('local-modalview-scorm-frame');
                    foreach (['scormtoc', 'scormnavigation', 'scormheader'] as $key) {
                        if (self::$frame[$key] === 'hide') {
                            $PAGE->add_body_class('local-modalview-' . $key . '-hide');
                        }
                    }
                    if (self::$frame['chrome'] === 'overlay') {
                        $PAGE->add_body_class('local-modalview-scorm-overlay');
                    }
                }
                $scormlaunch = '';
                if ($cm->modname === 'scorm' && optional_param('modalviewstart', 0, PARAM_BOOL)
                        && $PAGE->url->get_path() === (new \moodle_url('/mod/scorm/view.php'))->get_path()) {
                    $scormlaunch = scorm::entry_mode($cm, self::$frame);
                }
                $PAGE->add_body_class('local-modalview-spacing-' . self::$frame['spacing']);
                $PAGE->add_body_class('local-modalview-surface-' . self::$frame['surface']);
                $PAGE->add_body_class('local-modalview-height-' . self::$frame['height']);
                if (self::$frame['sizing'] === 'media') {
                    $PAGE->add_body_class('local-modalview-media-frame');
                }
                $PAGE->activityheader->set_hidecompletion(true);
                $PAGE->activityheader->set_title('');
                if (self::$frame['description'] === 'hide') {
                    $PAGE->activityheader->set_description('');
                }
                $PAGE->requires->js_call_amd('local_modalview/frame', 'init', [[
                    'token' => $token, 'host' => $ticket['host'], 'cmid' => $ticket['cmid'],
                    'navigation' => launch::navigation($cm),
                    'url' => $PAGE->url->out(false),
                    'height' => self::$frame['height'],
                    'scorm' => $scormplayer,
                    'scormactivity' => $cm->modname === 'scorm',
                    'scormlaunch' => $scormlaunch,
                    'media' => self::$frame['sizing'] === 'media' ? self::$frame['mediaratio'] : '',
                    'mediafallback' => self::$frame['mediafallback'] ?? '',
                ]]);
                return;
            }
        }
        // Native activity subpages can launch the same-course targets too, including a return from a native tab.
        $coursepath = (new \moodle_url('/course/view.php'))->get_path();
        $sectionpath = (new \moodle_url('/course/section.php'))->get_path();
        $fppath = (new \moodle_url('/mod/frontpage/view.php'))->get_path();
        $activityhost = $PAGE->cm && launch::allows_path($PAGE->cm, $PAGE->url->get_path(), $_REQUEST);
        if ($PAGE->course->id <= SITEID
                || (!$activityhost && !in_array($PAGE->url->get_path(), [$coursepath, $sectionpath, $fppath], true))
                || $PAGE->user_is_editing() || optional_param('edit', 0, PARAM_BOOL)
                || optional_param('frontpageedit', 0, PARAM_BOOL) || optional_param('revisionid', 0, PARAM_INT)
                || optional_param('frontpagerevisionid', 0, PARAM_INT)) {
            return;
        }
        $records = (new repository())->for_course((int)$PAGE->course->id);
        $descriptors = [];
        foreach (get_fast_modinfo($PAGE->course)->get_cms() as $cm) {
            if (!$cm->uservisible || !$cm->url) {
                continue;
            }
            $decision = policy::resolve($cm, $records);
            if ($decision['mode'] === 'modal') {
                $descriptors[] = ['id' => (int)$cm->id, 'url' => $cm->url->out(false)];
            }
        }
        if ($descriptors) {
            self::require_styles();
            $PAGE->requires->js_call_amd('local_modalview/host', 'init', [[
                'targets' => $descriptors, 'originid' => frontpage_bridge::host_origin($PAGE),
                'bootstrapmodule' => compatibility::bootstrap_module(),
                'indicators' => indicators::effective((int)$PAGE->course->id, $records),
            ]]);
        }
    }

    /** Keep a verified SCORM frame embedded after optional standalone-player hooks have run. */
    public static function finalise_scorm_layout(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;
        if (self::$frame && $PAGE->cm?->modname === 'scorm') {
            $PAGE->set_pagelayout('embedded');
        }
    }

    private static function require_styles(): void {
        global $PAGE;
        $PAGE->requires->css(new \moodle_url('/local/modalview/styles/modalview.css',
            ['rev' => get_config('local_modalview', 'version')]));
    }

    /** Native completion controls remain available even though embedded layouts omit the course sticky footer. */
    public static function frame_controls(): string {
        global $PAGE, $CFG, $USER;
        if (!self::$frame) {
            return '';
        }
        $html = '';
        if (self::$frame['completion'] === 'show') {
            require_once($CFG->libdir . '/completionlib.php');
            if ((int)$CFG->branch < 503) {
                // Older course-format completion objects expose an editor menu, not an activity-page template.
                $renderer = $PAGE->get_renderer('core', 'course');
                $details = \core_completion\cm_completion_details::get_instance($PAGE->cm, (int)$USER->id);
                $completion = new \core_course\output\activity_completion($PAGE->cm, $details);
                $completionhtml = $renderer->render_from_template('core_course/activity_info',
                    $completion->export_for_template($renderer));
            } else {
                $format = course_get_format($PAGE->course);
                $renderer = $format->get_renderer($PAGE);
                $class = $format->get_output_classname('content\\cm\\completion');
                $completion = new $class($format, $PAGE->cm->get_section_info(), $PAGE->cm);
                $completionhtml = $renderer->render($completion);
            }
            $html .= \html_writer::div($completionhtml, 'local-modalview-completion');
        }
        if (self::$frame['navigation'] === 'show') {
            $html .= \html_writer::div(activity_navigation::render($PAGE->cm), 'local-modalview-navigation');
        }
        return $html;
    }

    /** Set the document floor before paint; custom values have no CSS syntax beyond opaque RGB. */
    public static function head(\core\hook\output\before_standard_head_html_generation $hook): void {
        if (!self::$frame) {
            return;
        }
        $themeoptions = self::$frame;
        // The per-activity media fallback is runtime metadata, not an authorable theme option.
        unset($themeoptions['mediafallback']);
        $options = themes::validate($themeoptions);
        $css = 'body.local-modalview-frame {--local-modalview-padding:' . $options['padding'] . 'px;';
        if ($options['surface'] === 'colour') {
            $css .= '--local-modalview-background:' . $options['background'] . ';'
                . '--local-modalview-foreground:' . $options['foreground'] . ';';
        }
        $hook->add_html(\html_writer::tag('style', $css . '}'));
    }
}
