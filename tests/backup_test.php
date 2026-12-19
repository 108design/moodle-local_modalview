<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Actual backup/restore mapping.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\repository;
defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->dirroot . '/backup/tests/backup_restore_base_testcase.php');
final class backup_test extends \core_backup_backup_restore_base_testcase {
    public function test_course_backup_preserves_activity_appearance(): void {
        global $DB;
        $course = $this->getDataGenerator()->create_course();
        $destination = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $key = \local_modalview\local\themes::save('', 'Course media', ['initialstate' => 'normal'],
            \local_modalview\local\themes::revision($course->id), $course->id);
        $exception = ['mediafallback' => '21:9', 'initialstate' => 'maximised',
            'colours' => ['background' => '#202020', 'headerbackground' => '#ffffff']];
        (new repository())->save($course->id, '', $activity->cmid, 'modal',
            ['profile' => $key, 'activity' => $exception]);
        $this->perform_restore($this->perform_backup($course), $destination);
        $rows = $DB->get_records(repository::TABLE, ['courseid' => $destination->id]);
        $this->assertCount(1, $rows);
        $rule = reset($rows);
        $options = json_decode($rule->presentation, true);
        $this->assertNotSame($key, $options['profile']);
        $this->assertSame($exception, $options['activity']);
        $effective = \local_modalview\local\policy::resolve(get_fast_modinfo($destination)->get_cm($rule->cmid));
        $this->assertSame('maximised', $effective['presentation']['initialstate']);
        $this->assertSame('#202020', $effective['presentation']['background']);
        $this->assertSame('21:9', $effective['presentation']['mediafallback']);
    }

    public function test_course_theme_is_copied_and_activity_reference_is_remapped(): void {
        global $DB;
        $course = $this->getDataGenerator()->create_course();
        $destination = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $key = \local_modalview\local\themes::save('', 'Course outline', ['outline' => 'custom',
            'outlinewidth' => 7, 'outlinecolour' => '#ab1200'],
            \local_modalview\local\themes::revision($course->id), $course->id);
        (new repository())->save($course->id, '', $activity->cmid, 'modal', ['profile' => $key]);
        $this->perform_restore($this->perform_backup($course), $destination);
        $rules = $DB->get_records(repository::TABLE, ['courseid' => $destination->id]);
        $this->assertCount(1, $rules);
        $profile = json_decode(reset($rules)->presentation, true)['profile'];
        $this->assertNotSame($key, $profile);
        $this->assertArrayHasKey($profile, \local_modalview\local\themes::catalog($destination->id));
        $this->assertSame(7, \local_modalview\local\themes::options($profile, $destination->id)['outlinewidth']);
        $this->assertSame('#ab1200', \local_modalview\local\themes::options($profile, $destination->id)['outlinecolour']);
    }

    public function test_module_exception_is_remapped_and_existing_destination_policy_is_retained(): void {
        global $DB;
        $course = $this->getDataGenerator()->create_course();
        $destination = $this->getDataGenerator()->create_course();
        $activity = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $repo = new repository();
        $theme = \local_modalview\local\themes::save('', 'Backup theme',
            array_replace(\local_modalview\local\presentation::DEFAULTS, ['icon' => 'hide']),
            \local_modalview\local\themes::revision());
        $repo->save($course->id, '', 0, 'modal', ['profile' => 'compact']);
        $repo->save($course->id, 'page', 0, 'page', []);
        $repo->save($course->id, '', $activity->cmid, 'modal', ['profile' => $theme]);
        $repo->save($destination->id, '', 0, 'page', []);
        $this->perform_restore($this->perform_backup($course), $destination);
        $this->assertSame('page', $repo->get($destination->id)['mode']);
        // Native additive import leaves the existing course's configuration (including inherited type policy) intact.
        $this->assertSame('inherit', $repo->get($destination->id, 'page')['mode']);
        $rows = $DB->get_records_select(repository::TABLE, 'courseid = :courseid AND cmid > 0',
            ['courseid' => $destination->id]);
        $this->assertCount(1, $rows);
        $restored = reset($rows);
        $this->assertNotEquals($activity->cmid, $restored->cmid);
        $this->assertSame('modal', $restored->mode);
        $this->assertSame($theme, $repo->get($destination->id, '', $restored->cmid)['presentation']['profile']);
    }

    public function test_new_course_restore_preserves_course_and_type_preferences(): void {
        global $USER;
        $course = $this->getDataGenerator()->create_course();
        $destination = $this->getDataGenerator()->create_course();
        $repo = new repository();
        $repo->save($course->id, '', 0, 'modal', ['profile' => 'compact'], ['activity' => 'hide', 'links' => 'show']);
        $repo->save($course->id, 'page', 0, 'page', []);
        $controller = new \restore_controller($this->perform_backup($course), $destination->id,
            \backup::INTERACTIVE_NO, \backup::MODE_GENERAL, $USER->id, \backup::TARGET_NEW_COURSE);
        try {
            $controller->execute_precheck();
            $controller->execute_plan();
        } finally {
            $controller->destroy();
        }
        $this->assertSame('modal', $repo->get($destination->id)['mode']);
        $this->assertSame(['activity' => 'hide', 'links' => 'show'], $repo->get($destination->id)['indicators']);
        $this->assertSame('page', $repo->get($destination->id, 'page')['mode']);
    }
}
