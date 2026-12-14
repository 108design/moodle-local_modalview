<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Optional FP reader integration.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\frontpage_bridge;
use local_modalview\local\launch;
use local_modalview\local\policy;
defined('MOODLE_INTERNAL') || die();
final class frontpage_test extends \advanced_testcase {
    public function test_standalone_frontpage_target_and_published_origin_membership(): void {
        global $USER;
        if (!class_exists('\\local_frontpage\\local\\activity_navigation')) {
            $this->markTestSkipped('This optional integration requires Frontpage with its native activity navigation API.');
        }
        $this->resetAfterTest();
        $this->setAdminUser();
        \local_frontpage\local\licensing\gate::allow_for_test(
            \local_frontpage\local\licensing\gate::COURSE_ACTIVITY);
        set_config('enabled', 1, 'local_modalview');
        set_config('defaultmode', 'modal', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $fp = $this->getDataGenerator()->create_module('frontpage', ['course' => $course->id]);
        $target = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $other = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $cm = get_fast_modinfo($course)->get_cm($fp->cmid);
        $this->assertSame('modal', policy::resolve($cm)['mode']);
        $ticket = launch::create(launch::target($cm->id), 0, 'frontpagefixture123');
        $this->assertStringContainsString('/mod/frontpage/view.php', $ticket['url']);
        launch::revoke($ticket['token']);
        $repo = \local_frontpage\local\service\factory::page_repository();
        $page = $repo->get_page((int)$fp->pageid);
        $revision = $repo->get_revision((int)$page->id, (int)$page->draftrevisionid);
        $document = json_decode($revision->documentjson, true);
        $document['segments'] = [['id' => 'modal-target', 'type' => 'course_module',
            'props' => ['cmid' => (int)$target->cmid]]];
        \local_frontpage\local\service\factory::page_service()->save_draft((int)$page->id, json_encode($document), '',
            (int)$USER->id, (int)$revision->id, (int)$revision->draftversion);
        \local_frontpage\local\service\factory::page_service()->publish((int)$page->id, (int)$USER->id);
        $this->assertTrue(frontpage_bridge::validate_origin((int)$fp->cmid,
            get_fast_modinfo($course)->get_cm($target->cmid)));
        $this->assertFalse(frontpage_bridge::validate_origin((int)$fp->cmid,
            get_fast_modinfo($course)->get_cm($other->cmid)));
    }
}
