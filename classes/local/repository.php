<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Scoped preference storage.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

/** Store only explicit preferences, never user access or completion decisions. */
final class repository {
    public const TABLE = 'local_modalview_rules';

    public function get(int $courseid, string $modname = '', int $cmid = 0): array {
        global $DB;
        $record = $DB->get_record(self::TABLE, compact('courseid', 'modname', 'cmid'));
        return $record ? ['mode' => $record->mode,
            'presentation' => json_decode($record->presentation, true, 16, JSON_THROW_ON_ERROR),
            'indicators' => indicators::clean(json_decode($record->indicators ?: '{}', true, 8, JSON_THROW_ON_ERROR))]
            : ['mode' => 'inherit', 'presentation' => [], 'indicators' => []];
    }

    /** Get all applicable rows once for a course page, avoiding a query for every activity. */
    public function for_course(int $courseid): array {
        global $DB;
        return $DB->get_records_select(self::TABLE, 'courseid = 0 OR courseid = :courseid', ['courseid' => $courseid]);
    }

    /** The caller authorises the write. This boundary additionally validates actual scope identity. */
    public function save(int $courseid, string $modname, int $cmid, string $mode, array $options, ?array $hints = null): void {
        global $DB;
        if (!in_array($mode, ['inherit', 'page', 'modal'], true) || $courseid < 0 || $cmid < 0) {
            throw new \invalid_parameter_exception('Invalid Modalview scope');
        }
        if ($courseid) {
            $DB->get_record('course', ['id' => $courseid], 'id', MUST_EXIST);
        }
        if ($cmid) {
            if ($modname !== '' || !$courseid) {
                throw new \invalid_parameter_exception('A module rule requires its course');
            }
            $DB->get_record('course_modules', ['id' => $cmid, 'course' => $courseid], 'id', MUST_EXIST);
        } else if ($modname !== '' && !array_key_exists($modname, \core_component::get_plugin_list('mod'))) {
            throw new \invalid_parameter_exception('Unknown activity type');
        }
        $options = presentation::clean($options);
        if (!$cmid && isset($options['activity'])) {
            throw new \invalid_parameter_exception('Individual appearance requires an activity');
        }
        $profile = $options['profile'] ?? '';
        if (str_starts_with($profile, 'course_') && (!$courseid
                || !array_key_exists($profile, themes::catalog($courseid)))) {
            throw new \invalid_parameter_exception('A course theme must belong to the rule course');
        }
        $scope = compact('courseid', 'modname', 'cmid');
        if ($hints !== null && (!$courseid || $modname !== '' || $cmid)) {
            throw new \invalid_parameter_exception('Indicator overrides belong to a course default only');
        }
        $hints = indicators::clean($hints ?? $this->get($courseid, $modname, $cmid)['indicators']);
        if ($mode === 'inherit' && !$options && !$hints) {
            $DB->delete_records(self::TABLE, $scope);
            return;
        }
        $record = (object)($scope + ['mode' => $mode,
            'presentation' => json_encode($options, JSON_THROW_ON_ERROR),
            'indicators' => json_encode($hints, JSON_THROW_ON_ERROR)]);
        if ($id = $DB->get_field(self::TABLE, 'id', $scope)) {
            $record->id = $id;
            $DB->update_record(self::TABLE, $record);
        } else {
            $DB->insert_record(self::TABLE, $record);
        }
    }
}
