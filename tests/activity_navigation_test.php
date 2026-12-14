<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Embedded native navigation respects the participant's visible course sequence.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\activity_navigation;

defined('MOODLE_INTERNAL') || die();

final class activity_navigation_test extends \advanced_testcase {
    public function test_embedded_navigation_only_includes_accessible_neighbours(): void {
        global $PAGE;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $before = $generator->create_module('page', ['course' => $course->id, 'name' => 'Before activity']);
        $generator->create_module('page', ['course' => $course->id, 'visible' => 0, 'name' => 'Hidden activity']);
        $current = $generator->create_module('page', ['course' => $course->id]);
        $after = $generator->create_module('page', ['course' => $course->id, 'name' => 'After activity']);
        $student = $generator->create_user();
        $generator->enrol_user($student->id, $course->id);
        $this->setUser($student);
        $cm = get_fast_modinfo($course)->get_cm($current->cmid);
        $PAGE->set_cm($cm);
        $PAGE->set_pagelayout('embedded');
        $html = activity_navigation::render($cm);
        $this->assertStringContainsString('id=' . $before->cmid, $html);
        $this->assertStringContainsString('id=' . $after->cmid, $html);
        $this->assertStringNotContainsString('Hidden activity', $html);
        $this->assertSame('embedded', $PAGE->pagelayout);
    }

    public function test_a_single_visible_activity_has_no_navigation(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $current = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $this->assertSame('', activity_navigation::render(get_fast_modinfo($course)->get_cm($current->cmid)));
    }
}
