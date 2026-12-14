<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Rule lifecycle.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();
final class observer {
    public static function module_deleted(\core\event\course_module_deleted $event): void {
        global $DB;
        $DB->delete_records(repository::TABLE, ['cmid' => $event->objectid]);
    }
    public static function course_deleted(\core\event\course_deleted $event): void {
        global $DB;
        $DB->delete_records(repository::TABLE, ['courseid' => $event->objectid]);
        $DB->delete_records(themes::TABLE, ['courseid' => $event->objectid]);
        themes::invalidate_course((int)$event->objectid);
    }
}
