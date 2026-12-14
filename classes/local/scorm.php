<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native SCORM entry selection within an already authorised activity frame.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

final class scorm {
    /** Use the native form, including its availability, attempt and mode fields. */
    public static function entry_mode(\cm_info $cm, array $options): string {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/mod/scorm/locallib.php');
        $record = $DB->get_record('scorm', ['id' => $cm->instance], 'id,skipview,hidebrowse', MUST_EXIST);
        $reporter = has_capability('mod/scorm:viewreport', $cm->context);
        if ($options['scormentry'] === 'direct') {
            // Teachers can inspect a package without entering a tracked normal attempt when preview is available.
            return $reporter && !$record->hidebrowse ? 'browse' : 'normal';
        }
        if ($reporter || !has_capability('mod/scorm:skipview', $cm->context)) {
            return '';
        }
        $efdirect = \core_component::get_component_directory('local_efscorm')
            && get_config('local_efscorm', 'enabled') && get_config('local_efscorm', 'directentry');
        return $efdirect || (int)$record->skipview === (int)SCORM_SKIPVIEW_ALWAYS
            || ((int)$record->skipview === (int)SCORM_SKIPVIEW_FIRST && !scorm_has_tracks($record->id, $USER->id))
            ? 'normal' : '';
    }
}
