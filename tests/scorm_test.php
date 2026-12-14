<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native SCORM modal entry preferences.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview;
defined('MOODLE_INTERNAL') || die();

final class scorm_test extends \advanced_testcase {
    public function test_direct_entry_keeps_the_native_preview_for_reporters(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('scorm', ['course' => $course->id,
            'skipview' => 0, 'hidebrowse' => 0]);
        $cm = get_fast_modinfo($course)->get_cm($activity->cmid);
        $this->assertSame('', local\scorm::entry_mode($cm, local\themes::options('compact')));
        $this->assertSame('browse', local\scorm::entry_mode($cm, local\themes::options('scorm')));
        global $DB;
        $DB->set_field('scorm', 'hidebrowse', 1, ['id' => $activity->id]);
        $this->assertSame('normal', local\scorm::entry_mode($cm, local\themes::options('scorm')));
    }

    public function test_native_entry_follows_activity_even_with_another_player_enabled(): void {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/scorm/locallib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('scorm', [
            'course' => $course->id,
            'skipview' => SCORM_SKIPVIEW_NEVER,
        ]);
        $user = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->setUser($user);
        $cm = get_fast_modinfo($course)->get_cm($activity->cmid);
        $native = local\themes::options('compact');
        set_config('enabled', 1, 'local_efscorm');
        set_config('directentry', 1, 'local_efscorm');

        $this->assertSame('', local\scorm::entry_mode($cm, $native));
        $this->assertSame('normal', local\scorm::entry_mode($cm, local\themes::options('scorm')));

        $DB->set_field('scorm', 'skipview', SCORM_SKIPVIEW_FIRST, ['id' => $activity->id]);
        $this->assertSame('normal', local\scorm::entry_mode($cm, $native));
        scorm_get_attempt($user->id, $activity->id, 1);
        $this->assertSame('', local\scorm::entry_mode($cm, $native));

        $DB->set_field('scorm', 'skipview', SCORM_SKIPVIEW_ALWAYS, ['id' => $activity->id]);
        $this->assertSame('normal', local\scorm::entry_mode($cm, $native));
    }
}
