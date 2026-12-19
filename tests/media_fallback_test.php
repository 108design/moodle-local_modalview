<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Per-activity fallback ratios leave shared themes and native metadata independent.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview;
defined('MOODLE_INTERNAL') || die();
final class media_fallback_test extends \advanced_testcase {
    public function test_runtime_fallback_keeps_the_native_frame_head_renderable(): void {
        $this->resetAfterTest();
        global $PAGE;
        $PAGE->set_url('/mod/page/view.php');
        $frame = new \ReflectionProperty(\local_modalview\local\output::class, 'frame');
        $before = $frame->getValue();
        $options = \local_modalview\local\presentation::apply(\local_modalview\local\themes::options('media'),
            ['activity' => ['mediafallback' => '21:9',
                'colours' => ['background' => '#000000', 'headerbackground' => '#000000']]]);
        try {
            $frame->setValue(null, $options);
            $hook = new \core\hook\output\before_standard_head_html_generation($PAGE->get_renderer('core'));
            \local_modalview\local\output::head($hook);
            $this->assertStringContainsString('--local-modalview-background:#000000;', $hook->get_output());
        } finally {
            $frame->setValue(null, $before);
        }
    }
    public function test_fallback_is_an_activity_exception_not_a_fixed_theme_ratio(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $repo = new \local_modalview\local\repository();
        $options = ['profile' => 'media', 'activity' => ['mediafallback' => '21:9']];
        $repo->save($course->id, '', $page->cmid, 'modal', $options);
        $this->assertSame($options, $repo->get($course->id, '', $page->cmid)['presentation']);
        $result = \local_modalview\local\policy::resolve(get_fast_modinfo($course)->get_cm($page->cmid));
        $this->assertSame('21:9', $result['presentation']['mediafallback']);
        $this->assertSame('auto', $result['presentation']['mediaratio']);
        $this->assertArrayNotHasKey('mediafallback', \local_modalview\local\themes::options('media'));
    }
    public function test_invalid_and_empty_fallback_values_are_rejected_at_the_custom_field(): void {
        foreach (['', '0:9', '16:0', 'NaN', '16:9x', '10000:1', '9999:1', '1:9999'] as $ratio) {
            $errors = \local_modalview\form\rule::activity_errors((object)[
                'local_modalview_mediafallback' => 'custom', 'local_modalview_mediafallbackcustom' => $ratio,
            ], 'local_modalview_');
            $this->assertArrayHasKey('local_modalview_mediafallbackcustom', $errors, $ratio);
        }
    }
    public function test_custom_and_inherited_values_round_trip_without_arbitrary_theme_options(): void {
        $options = \local_modalview\form\rule::values((object)['local_modalview_profile' => 'inherit',
            'local_modalview_mediafallback' => 'custom', 'local_modalview_mediafallbackcustom' => '21:9'], 'local_modalview_');
        $defaults = \local_modalview\form\rule::defaults(['mode' => 'modal', 'presentation' => $options], 'local_modalview_');
        $this->assertSame('custom', $defaults['local_modalview_mediafallback']);
        $this->assertSame('21:9', $defaults['local_modalview_mediafallbackcustom']);
        $this->assertSame([], \local_modalview\local\presentation::activity(['mediafallback' => 'inherit']));
    }
}
