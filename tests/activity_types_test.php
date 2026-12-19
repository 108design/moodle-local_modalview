<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Activity type availability and its site-wide authority.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\activity_types;
defined('MOODLE_INTERNAL') || die();

final class activity_types_test extends \advanced_testcase {
    public function test_vimp_display_support_does_not_change_its_opt_in(): void {
        $this->resetAfterTest();
        $support = \local_modalview\local\vimp_compatibility::probe('mod_vimp')['adapted'] ? 'tailored' : 'generic';
        $this->assertSame($support, activity_types::support('vimp'));
        $this->assertSame('generic', activity_types::support('pdfworkspace'));
        $this->assertSame('disabled', activity_types::status('vimp'));
        set_config('generictypes', 'vimp,assign', 'local_modalview');
        $this->assertSame('enabled', activity_types::status('vimp'));
        set_config('blockedtypes', 'page', 'local_modalview');
        $this->assertSame('enabled', activity_types::status('vimp'));
        set_config('generictypes', 'assign', 'local_modalview');
        $this->assertSame('disabled', activity_types::status('vimp'));
        $this->assertSame($support, activity_types::support('vimp'));
    }

    public function test_changes_preserve_other_types_and_saved_rules(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('generictypes', 'assign', 'local_modalview');
        $repo = new \local_modalview\local\repository();
        $repo->save(0, 'choice', 0, 'modal', ['profile' => 'media']);
        $before = $repo->get(0, 'choice');
        $this->assertSame('enabled', activity_types::status('page'));
        $this->assertSame('tailored', activity_types::support('page'));
        $this->assertSame('generic', activity_types::support('choice'));
        $this->assertSame('disabled', activity_types::status('choice'));
        activity_types::set_enabled('choice', true);
        $this->assertSame('enabled', activity_types::status('choice'));
        $this->assertSame('enabled', activity_types::status('assign'));
        activity_types::set_enabled('choice', false);
        $this->assertSame('disabled', activity_types::status('choice'));
        $this->assertSame('enabled', activity_types::status('assign'));
        $this->assertSame($before, $repo->get(0, 'choice'));
    }

    public function test_course_manager_cannot_change_site_availability(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'editingteacher');
        $this->setUser($user);
        $this->expectException(\required_capability_exception::class);
        activity_types::set_enabled('choice', true);
    }

    public function test_native_types_can_be_blocked_without_changing_support_or_preferences(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('generictypes', 'assign', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        set_config('enabled', 1, 'local_modalview');
        $repo = new \local_modalview\local\repository();
        $repo->save($course->id, '', 0, 'modal', ['profile' => 'media']);
        $repo->save($course->id, '', $page->cmid, 'modal', ['profile' => 'compact']);
        $saved = $repo->get($course->id, '', $page->cmid);
        $cm = get_fast_modinfo($course)->get_cm($page->cmid);
        $this->assertSame('modal', \local_modalview\local\policy::resolve($cm)['mode']);
        activity_types::set_enabled('page', false);
        activity_types::set_enabled('scorm', false);
        $this->assertSame('tailored', activity_types::support('page'));
        $this->assertSame('disabled', activity_types::status('page'));
        $blocked = \local_modalview\local\policy::resolve($cm);
        $this->assertSame('page', $blocked['mode']);
        $this->assertSame('modal', $blocked['requested']);
        $this->assertSame('unsupported', $blocked['reason']);
        $this->assertSame('assign', get_config('local_modalview', 'generictypes'));
        activity_types::set_enabled('page', true);
        $this->assertSame('disabled', activity_types::status('scorm'));
        $this->assertSame('modal', \local_modalview\local\policy::resolve($cm)['mode']);
        activity_types::set_enabled('scorm', true);
        $this->assertFalse(get_config('local_modalview', 'blockedtypes'));
        $this->assertSame($saved, $repo->get($course->id, '', $page->cmid));
    }

    public function test_course_manager_cannot_block_a_native_type(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id, 'editingteacher');
        $this->setUser($user);
        $this->expectException(\required_capability_exception::class);
        activity_types::set_enabled('page', false);
    }

    public function test_uninstalled_types_cannot_be_enabled(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->expectException(\invalid_parameter_exception::class);
        activity_types::set_enabled('notinstalled', true);
    }
}
