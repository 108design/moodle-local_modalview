<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Course theme ownership and separately revocable authoring permission.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\themes;
use local_modalview\local\repository;
use local_modalview\local\policy;
defined('MOODLE_INTERNAL') || die();

final class course_themes_test extends \advanced_testcase {
    public function test_install_initialises_custom_role_course_theme_permission(): void {
        global $CFG;
        $this->resetAfterTest();
        require_once($CFG->dirroot . '/local/modalview/db/install.php');
        $role = create_role('Modalview author', 'modalviewauthor', '');
        assign_capability('local/modalview:manage', CAP_ALLOW, $role, \context_system::instance()->id);
        xmldb_local_modalview_install();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, $role);
        $this->setUser($user);
        $this->assertTrue(has_capability('local/modalview:managethemes', \context_course::instance($course->id)));
    }

    public function test_course_copy_is_independent_and_not_offered_elsewhere(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $other = $this->getDataGenerator()->create_course();
        $global = themes::save('', 'Global source', ['padding' => 28], themes::revision());
        $before = themes::catalog();
        $key = themes::save('', 'Course copy', themes::options($global), themes::revision($course->id), $course->id);
        themes::save($key, 'Course copy', ['padding' => 40, 'outline' => 'custom', 'outlinewidth' => 6],
            themes::revision($course->id), $course->id);
        $this->assertArrayHasKey($key, themes::choices(false, $course->id));
        $this->assertArrayNotHasKey($key, themes::choices(false, $other->id));
        $this->assertArrayNotHasKey($key, themes::choices(false));
        $this->assertSame($before, themes::catalog());
        $repo = new repository();
        $activity = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $repo->save($course->id, '', 0, 'modal', ['profile' => $key]);
        $this->assertSame(40, policy::resolve(get_fast_modinfo($course)->get_cm($activity->cmid))['presentation']['padding']);
        $this->expectException(\invalid_parameter_exception::class);
        $repo->save($other->id, '', 0, 'modal', ['profile' => $key]);
    }

    public function test_editor_permission_can_be_revoked_without_removing_selection(): void {
        global $DB;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $teacher = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);
        $context = \context_course::instance($course->id);
        $this->assertTrue(has_capability('local/modalview:manage', $context));
        $this->assertTrue(has_capability('local/modalview:managethemes', $context));
        $key = themes::save('', 'Teacher theme', [], themes::revision($course->id), $course->id);
        $role = $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
        assign_capability('local/modalview:managethemes', CAP_PROHIBIT, $role, $context->id);
        $this->setUser($teacher);
        $this->assertTrue(has_capability('local/modalview:manage', $context));
        $this->assertFalse(has_capability('local/modalview:managethemes', $context));
        $this->assertArrayHasKey($key, themes::choices(false, $course->id));
        (new repository())->save($course->id, '', 0, 'modal', ['profile' => $key]);
        $this->expectException(\required_capability_exception::class);
        themes::save($key, 'Blocked edit', [], themes::revision($course->id), $course->id);
    }

    public function test_course_writer_cannot_change_site_themes(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $teacher = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($teacher->id, $course->id, 'editingteacher');
        $this->setUser($teacher);
        $this->expectException(\required_capability_exception::class);
        themes::save('', 'Forbidden site theme', [], themes::revision());
    }

    public function test_foreign_edit_and_used_delete_are_rejected(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $other = $this->getDataGenerator()->create_course();
        $key = themes::save('', 'Owned', [], themes::revision($course->id), $course->id);
        try {
            themes::save($key, 'Wrong course', [], themes::revision($other->id), $other->id);
            $this->fail('A foreign theme must not be changed');
        } catch (\invalid_parameter_exception $exception) {
            $this->assertSame('Owned', themes::name($key, $course->id));
        }
        (new repository())->save($course->id, '', 0, 'modal', ['profile' => $key]);
        $this->expectException(\moodle_exception::class);
        themes::delete($key, themes::revision($course->id), $course->id);
    }
}
