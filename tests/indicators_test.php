<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Independent visible hints with backwards-compatible site defaults and course scope.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\indicators;
use local_modalview\local\repository;
defined('MOODLE_INTERNAL') || die();

final class indicators_test extends \advanced_testcase {
    public function test_legacy_site_switch_is_preserved_and_new_values_are_independent(): void {
        $this->resetAfterTest();
        $this->assertSame(['activity' => true, 'links' => true], indicators::site());
        set_config('showindicators', 0, 'local_modalview');
        $this->assertSame(['activity' => false, 'links' => false], indicators::site());
        set_config('activityindicators', 1, 'local_modalview');
        $this->assertSame(['activity' => true, 'links' => false], indicators::site());
    }

    public function test_course_overrides_are_independent_and_survive_other_rule_edits(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $other = $this->getDataGenerator()->create_course();
        $repo = new repository();
        $repo->save($course->id, '', 0, 'inherit', [], ['activity' => 'hide', 'links' => 'inherit']);
        $this->assertSame(['activity' => false, 'links' => true], indicators::effective($course->id));
        $this->assertSame(['activity' => true, 'links' => true], indicators::effective($other->id));
        $repo->save($course->id, '', 0, 'modal', ['profile' => 'reading']);
        $this->assertSame(['activity' => 'hide'], $repo->get($course->id)['indicators']);
        $repo->save($course->id, '', 0, 'inherit', [], ['activity' => 'inherit', 'links' => 'inherit']);
        $this->assertSame(['mode' => 'inherit', 'presentation' => [], 'indicators' => []], $repo->get($course->id));
    }

    public function test_overrides_cannot_be_stored_at_an_activity_type_or_site_scope(): void {
        $this->resetAfterTest();
        $this->expectException(\invalid_parameter_exception::class);
        (new repository())->save(0, 'page', 0, 'modal', [], ['activity' => 'hide']);
    }

    public function test_invalid_marker_values_are_rejected(): void {
        $this->expectException(\invalid_parameter_exception::class);
        indicators::clean(['links' => 'javascript:example']);
    }
}
