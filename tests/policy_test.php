<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Focused policy regressions.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\policy;
use local_modalview\local\presentation;
use local_modalview\local\repository;
defined('MOODLE_INTERNAL') || die();
final class policy_test extends \advanced_testcase {
    public function test_inherited_opening_identifies_the_parent_and_ignores_the_current_rule(): void {
        $this->resetAfterTest();
        set_config('defaultmode', 'page', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $repo = new repository();
        $repo->save(0, 'page', 0, 'modal', ['profile' => 'information']);
        $repo->save($course->id, '', 0, 'page', ['profile' => 'compact']);
        $repo->save($course->id, 'page', 0, 'modal', []);
        // A course default and a website type both inherit directly from the website.
        foreach ([[$course->id, ''], [0, 'page']] as [$courseid, $type]) {
            $parent = policy::inherited_rule($courseid, $type);
            $this->assertSame('page', $parent['mode']);
            $this->assertSame('website', $parent['source']);
        }
        $parent = policy::inherited_rule($course->id, 'page');
        $this->assertSame('page', $parent['mode']);
        $this->assertSame('course', $parent['source']);
        $this->assertSame(policy::inherited_presentation($course->id, 'page'), $parent['presentation']);
        $parent = policy::inherited_rule($course->id, 'page', true);
        $this->assertSame('modal', $parent['mode']);
        $this->assertSame('coursetype', $parent['source']);
        $repo->save($course->id, 'page', 0, 'inherit', []);
        $repo->save($course->id, '', 0, 'inherit', []);
        $parent = policy::inherited_rule($course->id, 'page', true);
        $this->assertSame('modal', $parent['mode']);
        $this->assertSame('websitetype', $parent['source']);
        $this->assertSame('show', $parent['presentation']['description']);
        $repo->save(0, 'page', 0, 'inherit', []);
        $parent = policy::inherited_rule($course->id, 'page', true);
        $this->assertSame('page', $parent['mode']);
        $this->assertSame('website', $parent['source']);
    }

    public function test_scorm_uses_native_profile_but_respects_popup_setting(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enabled', 1, 'local_modalview');
        set_config('defaultmode', 'modal', 'local_modalview');
        set_config('generictypes', '', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $scorm = $this->getDataGenerator()->create_module('scorm', ['course' => $course->id, 'popup' => 0]);
        $popup = $this->getDataGenerator()->create_module('scorm', ['course' => $course->id, 'popup' => 1]);
        $cm = get_fast_modinfo($course)->get_cm($scorm->cmid);
        $this->assertSame('modal', policy::resolve($cm)['mode']);
        $launch = \local_modalview\local\launch::create($cm, 0, str_repeat('a', 24));
        $params = (new \moodle_url($launch['url']))->params();
        $this->assertEquals(1, $params['preventskip']);
        $this->assertEquals(1, $params['modalviewstart']);
        $decision = policy::resolve(get_fast_modinfo($course)->get_cm($popup->cmid));
        $this->assertSame('modal', $decision['requested']);
        $this->assertSame('page', $decision['mode']);
        $this->assertSame('scormpopup', $decision['reason']);
        $this->assertTrue(\local_modalview\local\launch::allows_path($cm,
            (new \moodle_url('/mod/scorm/player.php'))->get_path(), ['scoid' => 1]));
    }
    public function test_explicit_course_default_overrides_website_type_and_inheritance_retains_origin(): void {
        $result = policy::cascade([
            'website' => ['mode' => 'page'], 'websitetype' => ['mode' => 'modal'],
            'course' => ['mode' => 'page'], 'coursetype' => ['mode' => 'inherit'], 'activity' => ['mode' => 'inherit'],
        ]);
        $this->assertSame('page', $result['mode']);
        $this->assertSame('course', $result['source']);
    }
    public function test_each_explicit_layer_takes_precedence(): void {
        $layers = [];
        foreach (['website', 'websitetype', 'course', 'coursetype', 'activity'] as $index => $key) {
            $mode = $index % 2 ? 'modal' : 'page';
            $layers[$key] = ['mode' => $mode];
            $result = policy::cascade($layers);
            $this->assertSame($mode, $result['mode']);
            $this->assertSame($key, $result['source']);
        }
    }
    public function test_display_profile_and_specific_overrides_are_independent_from_opening(): void {
        $result = policy::cascade([
            'website' => ['mode' => 'modal', 'presentation' => ['profile' => 'information']],
            'activity' => ['mode' => 'inherit', 'presentation' => ['profile' => 'custom', 'icon' => 'hide']],
        ]);
        $this->assertSame('modal', $result['mode']);
        $this->assertSame('show', $result['presentation']['description']);
        $this->assertSame('comfortable', $result['presentation']['spacing']);
        $this->assertSame('hide', $result['presentation']['icon']);
    }
    public function test_profile_reset_does_not_retain_broader_custom_overrides(): void {
        $result = presentation::apply(array_replace(presentation::DEFAULTS, ['icon' => 'hide']), ['profile' => 'compact']);
        $this->assertSame(\local_modalview\local\themes::options('compact'), $result);
    }
    public function test_unsupported_display_keys_are_rejected(): void {
        $this->expectException(\invalid_parameter_exception::class);
        presentation::clean(['script' => 'anything']);
    }
    public function test_module_rule_storage_and_reverting_to_inherit(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $repo = new repository();
        $repo->save((int)$course->id, '', (int)$module->cmid, 'modal', ['profile' => 'compact']);
        $this->assertSame('modal', $repo->get($course->id, '', $module->cmid)['mode']);
        $repo->save($course->id, '', $module->cmid, 'inherit', []);
        $this->assertSame(['mode' => 'inherit', 'presentation' => [], 'indicators' => []], $repo->get($course->id, '', $module->cmid));
    }
    public function test_rule_cannot_bind_a_module_from_another_course(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $other = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('page', ['course' => $other->id]);
        $this->expectException(\dml_missing_record_exception::class);
        (new repository())->save($course->id, '', $module->cmid, 'modal', []);
    }
    public function test_unknown_profile_preserves_stored_preference_but_uses_page(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enabled', 1, 'local_modalview');
        set_config('defaultmode', 'modal', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('choice', ['course' => $course->id]);
        $decision = policy::resolve(get_fast_modinfo($course)->get_cm($module->cmid));
        $this->assertSame('modal', $decision['requested']);
        $this->assertSame('page', $decision['mode']);
        $this->assertSame('unsupported', $decision['reason']);
    }
}
