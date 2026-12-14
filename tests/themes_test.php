<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Central ownership, inheritance and legacy migration regressions.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\themes;
use local_modalview\local\presentation;
use local_modalview\local\policy;
use local_modalview\local\repository;
defined('MOODLE_INTERNAL') || die();

final class themes_test extends \advanced_testcase {
    public function test_scorm_chrome_defaults_preserve_saved_themes_and_pure_templates_are_copyable(): void {
        $this->resetAfterTest();
        $legacy = themes::validate(['padding' => 12]);
        foreach (['scormtoc', 'scormnavigation', 'scormheader'] as $key) {
            $this->assertSame('native', $legacy[$key]);
            $this->assertSame('native', themes::options('ultracompact')[$key]);
            $this->assertSame('native', themes::options('media')[$key]);
            $this->assertSame('hide', themes::options('scorm')[$key]);
        }
        $options = themes::options('scorm');
        $options['scormtoc'] = 'native';
        $this->setAdminUser();
        $key = themes::save('', 'SCORM with contents', $options, themes::revision());
        $this->assertSame('native', themes::options($key)['scormtoc']);
        $this->assertSame('hide', themes::options($key)['scormheader']);
    }

    public function test_media_template_preserves_old_defaults_and_has_bounded_ratio_options(): void {
        $this->assertSame('standard', \local_modalview\local\themes::options('compact')['sizing']);
        $video = \local_modalview\local\themes::options('media');
        $this->assertSame(['media', 80, 'vw', 60, 'vh', 'auto', 'overlay', 0], array_map(
            static fn($key) => $video[$key], ['sizing', 'mediawidth', 'mediawidthunit', 'mediaheight',
                'mediaheightunit', 'mediaratio', 'chrome', 'padding']));
        $this->assertSame('4:3', \local_modalview\local\themes::validate(['sizing' => 'media', 'mediaratio' => '4:3'])['mediaratio']);
        $this->expectException(\invalid_parameter_exception::class);
        \local_modalview\local\themes::validate(['sizing' => 'media', 'mediawidthunit' => 'calc(100vw)']);
    }

    public function test_inherited_rule_preview_stops_before_current_rule(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $repo = new repository();
        set_config('presentation', json_encode(['profile' => 'reading']), 'local_modalview');
        $repo->save(0, 'page', 0, 'inherit', ['profile' => 'information']);
        $repo->save($course->id, '', 0, 'inherit', ['profile' => 'ultracompact']);
        $repo->save($course->id, 'page', 0, 'inherit', ['profile' => 'compact']);
        $this->assertSame(32, policy::inherited_presentation($course->id, '')['padding']);
        $this->assertSame(32, policy::inherited_presentation(0, 'page')['padding']);
        $this->assertSame(8, policy::inherited_presentation($course->id, 'page')['padding']);
        $options = themes::validate(['outline' => 'custom', 'outlinewidth' => 6, 'outlinecolour' => '#ab1200']);
        $this->assertSame('#ab1200', $options['outlinecolour']);
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['outlinewidth' => 0]);
    }

    public function test_frame_and_title_are_part_of_the_central_theme(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $key = themes::save('', 'Frame and title', ['border' => 'custom', 'borderwidth' => 5,
            'bordercolour' => 'oklch(29.944% 0.07773 294.90)', 'titlefontsize' => 24, 'titleweight' => 'bold'],
            themes::revision());
        $resolved = policy::cascade(['website' => ['presentation' => ['profile' => $key]],
            'activity' => ['presentation' => ['profile' => 'inherit']]])['presentation'];
        $this->assertSame('#312450', $resolved['bordercolour']);
        $this->assertSame(5, $resolved['borderwidth']);
        $this->assertSame(24, $resolved['titlefontsize']);
        $this->assertSame('bold', $resolved['titleweight']);
        $this->assertSame('site', themes::validate(['padding' => 12])['border']);
        $this->assertSame(0, themes::validate(['padding' => 12])['titlefontsize']);
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['borderwidth' => 13]);
    }

    public function test_title_dimensions_reject_css_strings(): void {
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['titlefontsize' => '24px; color:red']);
    }

    public function test_oklch_picker_normalises_to_existing_opaque_storage(): void {
        $options = themes::validate(['surface' => 'colour', 'background' => 'oklch(100% 0 0)',
            'headerbackground' => 'oklch(29.944% 0.07773 294.90)']);
        $this->assertSame('#ffffff', $options['background']);
        $this->assertSame('#312450', $options['headerbackground']);
        $this->assertSame('#ffffff', $options['headerforeground']);
        $this->assertSame('#aabbcc', \local_modalview\local\colour::normalise('#abc'));
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['background' => 'oklch(80% 0.1 120 / 50%)']);
    }

    public function test_position_is_central_and_existing_themes_keep_top(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $key = themes::save('', 'Centred', ['position' => 'centre'], themes::revision());
        $result = policy::cascade(['website' => ['presentation' => ['profile' => $key]],
            'activity' => ['presentation' => ['profile' => 'inherit']]]);
        $this->assertSame('centre', $result['presentation']['position']);
        $this->assertSame('top', themes::validate(['padding' => 12])['position']);
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['position' => 'fixed;top:0']);
    }

    public function test_custom_dimensions_accept_supported_units_and_keep_legacy_defaults(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        foreach (['px'=>480, '%'=>70, 'vh'=>65] as $unit => $height) {
            $options = themes::validate(['height'=>'custom', 'customheight'=>$height, 'heightunit'=>$unit,
                'size'=>'custom', 'customwidth'=>80, 'widthunit'=>'vw']);
            $this->assertSame($unit, $options['heightunit']);
            $this->assertSame($height, $options['customheight']);
        }
        set_config('themes', json_encode(['theme_123456789012345678901234'=>[
            'name'=>'Existing theme', 'options'=>['padding'=>12]]]), 'local_modalview');
        $this->assertSame('viewport', themes::options('theme_123456789012345678901234')['height']);
        $this->assertSame('content', themes::options('ultracompact')['height']);
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['height'=>'custom', 'heightunit'=>'vh', 'customheight'=>101]);
    }

    public function test_custom_units_cannot_contain_css(): void {
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['heightunit'=>'px; background:url(https://example.invalid)']);
    }

    public function test_named_theme_inherits_as_a_whole_and_central_edit_reaches_existing_rules(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $key = themes::save('', 'Reading theme', ['padding' => 28], themes::revision());
        $layers = ['website' => ['mode' => 'page', 'presentation' => ['profile' => $key]],
            'course' => ['mode' => 'modal'], 'activity' => ['presentation' => ['profile' => 'inherit']]];
        $before = policy::cascade($layers);
        $this->assertSame('modal', $before['mode']);
        $this->assertSame(28, $before['presentation']['padding']);
        themes::save($key, 'Reading theme', ['padding' => 40], themes::revision());
        $this->assertSame(40, policy::cascade($layers)['presentation']['padding']);
        $layers['activity']['presentation'] = ['profile' => 'ultracompact'];
        $this->assertSame('overlay', policy::cascade($layers)['presentation']['chrome']);
        $this->assertSame(8, policy::cascade($layers)['presentation']['padding']);
    }

    public function test_lower_level_values_cannot_override_a_selected_theme(): void {
        $this->resetAfterTest();
        $data = (object)['mv_profile' => 'compact', 'mv_padding' => 64, 'mv_icon' => 'hide'];
        $this->assertSame(['profile' => 'compact'], \local_modalview\form\rule::values($data, 'mv_'));
        $data->mv_profile = 'custom';
        $this->expectException(\invalid_parameter_exception::class);
        \local_modalview\form\rule::values($data, 'mv_');
    }

    public function test_non_admin_cannot_create_a_site_theme(): void {
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());
        $this->expectException(\required_capability_exception::class);
        themes::save('', 'Unauthorised', [], themes::revision());
    }

    public function test_colours_choose_contrast_automatically_and_reject_css(): void {
        $this->assertSame('#ffffff', themes::contrast('#30234f'));
        $this->assertSame('#000000', themes::contrast('#ffffff'));
        $options = themes::validate(['surface' => 'colour', 'headerbackground' => '#30234f']);
        $this->assertSame('#ffffff', $options['headerforeground']);
        $this->expectException(\invalid_parameter_exception::class);
        themes::validate(['background' => 'url(https://example.invalid)']);
    }

    public function test_in_use_theme_cannot_be_deleted_and_stale_changes_are_rejected(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $revision = themes::revision();
        $key = themes::save('', 'Selected', [], $revision);
        set_config('presentation', json_encode(['profile' => $key]), 'local_modalview');
        try {
            themes::save($key, 'Stale', [], $revision);
            $this->fail('A stale theme edit must fail');
        } catch (\moodle_exception $exception) {
            $this->assertSame('themeconflict', $exception->errorcode);
        }
        $this->expectException(\moodle_exception::class);
        themes::delete($key, themes::revision());
    }

    public function test_migration_retains_effective_custom_values_and_opening_rules(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $repo = new repository();
        set_config('enabled', 1, 'local_modalview');
        set_config('defaultmode', 'page', 'local_modalview');
        set_config('presentation', json_encode(['profile' => 'information']), 'local_modalview');
        $repo->save($course->id, '', 0, 'modal', ['profile' => 'custom', 'icon' => 'hide']);
        $repo->save($course->id, '', $module->cmid, 'inherit', ['profile' => 'custom', 'size' => 'standard']);
        themes::migrate();
        $rule = $repo->get($course->id, '', $module->cmid);
        $this->assertSame(['profile'], array_keys($rule['presentation']));
        $result = policy::resolve(get_fast_modinfo($course)->get_cm($module->cmid));
        $this->assertSame('modal', $result['mode']);
        $this->assertSame('show', $result['presentation']['description']);
        $this->assertSame('hide', $result['presentation']['icon']);
        $this->assertSame('standard', $result['presentation']['size']);
        $this->assertSame(24, $result['presentation']['padding']);
        $this->assertSame('1', get_config('local_modalview', 'enabled'));
    }
}
