<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Modal launcher.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\external;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_modalview\local\launch;
defined('MOODLE_INTERNAL') || die();
final class start extends external_api {
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Native course-module ID'),
            'originid' => new external_value(PARAM_INT, 'Optional Frontpage source CM', VALUE_DEFAULT, 0),
            'host' => new external_value(PARAM_ALPHANUM, 'Per-dialog instance identifier'),
        ]);
    }
    public static function execute(int $cmid, int $originid, string $host): array {
        global $USER, $CFG;
        $params = self::validate_parameters(self::execute_parameters(), compact('cmid', 'originid', 'host'));
        if (strlen($params['host']) < 12 || strlen($params['host']) > 64) {
            throw new \invalid_parameter_exception('Invalid dialog instance');
        }
        $cm = launch::target($params['cmid'], $params['originid']);
        self::validate_context($cm->context);
        $result = launch::create($cm, $params['originid'], $params['host']);
        require_once($CFG->libdir . '/completionlib.php');
        $details = \core_completion\cm_completion_details::get_instance($cm, (int)$USER->id);
        return ['token' => $result['token'], 'url' => $result['url'],
            'guardclose' => $cm->modname === 'scorm',
            'name' => html_to_text(format_string($cm->name, true, ['context' => $cm->context])),
            'icon' => $cm->get_icon_url()->out(false),
            'state' => $cm->completion ? $details->get_overall_completion() : -1,
            'presentation' => json_encode($result['decision']['presentation'], JSON_THROW_ON_ERROR)];
    }
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'token' => new external_value(PARAM_ALPHANUM, 'Display context'),
            'url' => new external_value(PARAM_URL, 'Native activity URL'),
            'guardclose' => new external_value(PARAM_BOOL, 'Native player requires an acknowledged close'),
            'name' => new external_value(PARAM_TEXT, 'Activity title'),
            'icon' => new external_value(PARAM_URL, 'Native activity icon'),
            'state' => new external_value(PARAM_INT, 'Unmodified own initial completion state'),
            'presentation' => new external_value(PARAM_RAW, 'Validated display options'),
        ]);
    }
}
