<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native access/session boundary regressions.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\launch;
use local_modalview\local\policy;
defined('MOODLE_INTERNAL') || die();
final class launch_test extends \advanced_testcase {
    private function setup_activity(): array {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enabled', 1, 'local_modalview');
        set_config('defaultmode', 'modal', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $user = $this->getDataGenerator()->create_user();
        $this->getDataGenerator()->enrol_user($user->id, $course->id);
        $this->setUser($user);
        return [$course, $module, $user];
    }
    public function test_display_ticket_is_revocable_and_bound_to_person(): void {
        [$course, $module] = $this->setup_activity();
        $cm = launch::target($module->cmid);
        $ticket = launch::create($cm, 0, 'syntheticdialog1234');
        $this->assertSame((int)$cm->id, launch::get($ticket['token'])['cmid']);
        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertNull(launch::get($ticket['token']));
        launch::revoke($ticket['token']);
        $this->assertNull(launch::get($ticket['token']));
    }
    public function test_native_context_is_validated_by_start_endpoint(): void {
        [$course, $module] = $this->setup_activity();
        $result = \local_modalview\external\start::execute($module->cmid, 0, 'syntheticdialog1234');
        $this->assertStringContainsString('modalview=', $result['url']);
        $this->assertArrayNotHasKey('userid', \local_modalview\external\finish::execute_parameters()->keys);
        $finished = \local_modalview\external\finish::execute($result['token']);
        $this->assertSame(-1, $finished['state']);
        $this->assertNull(launch::get($result['token']));
    }
    public function test_hidden_module_metadata_is_not_exposed(): void {
        global $DB;
        [$course, $module] = $this->setup_activity();
        $DB->set_field('course_modules', 'visible', 0, ['id' => $module->cmid]);
        rebuild_course_cache($course->id, true);
        $this->expectException(\moodle_exception::class);
        launch::target($module->cmid);
    }
    public function test_editor_and_revision_urls_cannot_use_reader_profile(): void {
        [$course, $module] = $this->setup_activity();
        $cm = launch::target($module->cmid);
        $path = (new \moodle_url('/mod/page/view.php'))->get_path();
        $this->assertTrue(launch::allows_path($cm, $path));
        $this->assertFalse(launch::allows_path($cm, $path, ['edit' => 1]));
        $this->assertFalse(launch::allows_path($cm, $path, ['revisionid' => 12]));
        $this->assertFalse(launch::allows_path($cm, (new \moodle_url('/course/view.php'))->get_path()));
    }
    public function test_disabled_feature_does_not_start_a_context(): void {
        [$course, $module] = $this->setup_activity();
        set_config('enabled', 0, 'local_modalview');
        $cm = launch::target($module->cmid);
        $this->assertSame('page', policy::resolve($cm)['mode']);
        $this->expectException(\moodle_exception::class);
        launch::create($cm, 0, 'syntheticdialog1234');
    }

    public function test_blocked_native_type_cannot_start_through_the_endpoint(): void {
        [$course, $module, $user] = $this->setup_activity();
        $this->setAdminUser();
        \local_modalview\local\activity_types::set_enabled('page', false);
        $this->setUser($user);
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('notmodal', 'local_modalview'));
        \local_modalview\external\start::execute($module->cmid, 0, 'syntheticdialog1234');
    }

    public function test_module_subpages_have_a_general_bounded_route_scope(): void {
        [$course, $module] = $this->setup_activity();
        $cm = launch::target($module->cmid);
        $base = launch::navigation($cm)['modulepath'];
        $this->assertTrue(launch::allows_path($cm, $base . 'submissions.php', ['sort' => 'time']));
        $this->assertTrue(launch::allows_path($cm, $base . 'another_native_tab.php'));
        $this->assertFalse(launch::allows_path($cm, $base . '../upload/view.php'));
        $this->assertFalse(launch::allows_path($cm, $base . 'nested/view.php'));
        $this->assertFalse(launch::allows_path($cm, $base . 'view.php/extra'));
        $this->assertFalse(launch::allows_path($cm, $base . 'submissions.php', ['action' => 'edit']));
        $this->assertFalse(launch::allows_path($cm, $base . 'submissions.php', ['frontpagerevisionid' => 7]));
        // A URL scope is only a candidate: the session ticket remains bound to its original real CM.
        $ticket = launch::create($cm, 0, 'syntheticdialog1234');
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $this->assertNotEquals($other->cmid, launch::get($ticket['token'])['cmid']);
    }
}
