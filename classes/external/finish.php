<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Revoke and refresh for the current person only.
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
final class finish extends external_api {
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters(['token' => new external_value(PARAM_ALPHANUM, 'Display context')]);
    }
    public static function execute(string $token): array {
        global $USER, $CFG;
        $params = self::validate_parameters(self::execute_parameters(), compact('token'));
        $ticket = launch::get($params['token']);
        launch::revoke($params['token']);
        if (!$ticket) {
            return ['state' => -1];
        }
        $cm = launch::target((int)$ticket['cmid'], (int)$ticket['originid']);
        self::validate_context($cm->context);
        require_once($CFG->libdir . '/completionlib.php');
        $details = \core_completion\cm_completion_details::get_instance($cm, (int)$USER->id);
        return ['state' => $cm->completion ? $details->get_overall_completion() : -1];
    }
    public static function execute_returns(): external_single_structure {
        return new external_single_structure(['state' => new external_value(PARAM_INT, 'Unmodified own completion state')]);
    }
}
