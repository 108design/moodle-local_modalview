<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Theme defaults and bounded activity exceptions.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen
 * @license See LICENSE.md
 */
namespace local_modalview;
defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/local/modalview/lib.php');

final class activity_appearance_test extends \advanced_testcase {
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setAdminUser();
        global $PAGE;
        $PAGE->set_url('/course/modedit.php');
    }

    public function test_defaults_and_legacy_maximum_keep_normal_dimensions(): void {
        foreach (\local_modalview\local\themes::BUILTINS as $key) {
            $this->assertSame('normal', \local_modalview\local\themes::options($key)['initialstate']);
        }
        $legacy = \local_modalview\local\themes::validate(['size' => 'maximised']);
        $this->assertSame('maximised', $legacy['initialstate']);
        $this->assertSame('wide', $legacy['size']);
        $form = new \local_modalview\form\theme(null, ['editing' => '']);
        $this->assertStringContainsString('name="initialstate"', $form->render());
    }

    public function test_activity_exception_overrides_selected_theme_without_changing_it(): void {
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $key = \local_modalview\local\themes::save('', 'Maximised media', ['initialstate' => 'maximised',
            'sizing' => 'media', 'mediawidth' => 80], \local_modalview\local\themes::revision());
        $data = (object)['local_modalview_profile' => $key, 'local_modalview_initialstate' => 'normal',
            'local_modalview_colours' => 'custom', 'local_modalview_background' => 'oklch(0% 0 0)',
            'local_modalview_headerbackground' => '#ffffff'];
        $options = \local_modalview\form\rule::values($data, 'local_modalview_', $course->id);
        $repo = new \local_modalview\local\repository();
        $repo->save($course->id, '', $module->cmid, 'modal', $options);
        $result = \local_modalview\local\policy::resolve(get_fast_modinfo($course)->get_cm($module->cmid));
        $this->assertSame('normal', $result['presentation']['initialstate']);
        $this->assertSame('#000000', $result['presentation']['background']);
        $this->assertSame('#ffffff', $result['presentation']['foreground']);
        $this->assertSame('#000000', $result['presentation']['headerforeground']);
        $this->assertSame('colour', $result['presentation']['surface']);
        $this->assertSame(80, $result['presentation']['mediawidth']);
        $this->assertSame('maximised', \local_modalview\local\themes::options($key)['initialstate']);
        $this->assertSame('#ffffff', \local_modalview\local\themes::options($key)['background']);
        $data->local_modalview_initialstate = 'inherit';
        $data->local_modalview_colours = 'inherit';
        $data->local_modalview_background = '';
        $repo->save($course->id, '', $module->cmid, 'modal',
            \local_modalview\form\rule::values($data, 'local_modalview_', $course->id));
        $this->assertSame(['profile' => $key], $repo->get($course->id, '', $module->cmid)['presentation']);
        $this->assertSame('maximised', \local_modalview\local\policy::resolve(
            get_fast_modinfo($course)->get_cm($module->cmid))['presentation']['initialstate']);
    }

    public function test_activity_exceptions_cannot_be_saved_as_course_defaults(): void {
        $course = $this->getDataGenerator()->create_course();
        $this->expectException(\invalid_parameter_exception::class);
        (new \local_modalview\local\repository())->save($course->id, '', 0, 'modal',
            ['activity' => ['initialstate' => 'maximised']]);
    }

    public function test_only_supported_activity_fields_and_opaque_colours_are_accepted(): void {
        foreach ([['padding' => 0], ['initialstate' => 'fullscreen'],
                ['colours' => ['background' => '#ffffff']],
                ['colours' => ['background' => 'rgba(0,0,0,.2)', 'headerbackground' => '#ffffff']]] as $input) {
            try {
                \local_modalview\local\presentation::clean(['activity' => $input]);
                $this->fail('Invalid activity exception was accepted');
            } catch (\invalid_parameter_exception $exception) {
                $this->assertNotSame('', $exception->getMessage());
            }
        }
    }

    public function test_invalid_colour_is_reported_in_the_open_native_region(): void {
        appearance_test_form::mock_submit(['local_modalview_mode' => 'inherit', 'local_modalview_profile' => 'inherit',
            'local_modalview_initialstate' => 'inherit', 'local_modalview_colours' => 'custom',
            'local_modalview_background' => '', 'local_modalview_headerbackground' => '#202020',
            'mform_isexpanded_id_local_modalview_header' => 0]);
        $form = new appearance_test_form();
        $this->assertNull($form->get_data());
        $doc = new \DOMDocument();
        @$doc->loadHTML($form->render());
        $xpath = new \DOMXPath($doc);
        $this->assertStringContainsString('is-invalid', $xpath->query(
            '//input[@name="local_modalview_background"]')->item(0)->getAttribute('class'));
        $this->assertStringContainsString('show', $xpath->query(
            '//*[@id="id_local_modalview_headercontainer"]')->item(0)->getAttribute('class'));
        $_POST = [];
    }
}

/** A native form using the same shared region and pre-save colour validation as module forms. */
final class appearance_test_form extends \moodleform {
    protected function definition(): void {
        \local_modalview\form\rule::add_fields($this->_form, 'local_modalview_');
        $this->add_action_buttons();
    }
    public function validation($data, $files): array {
        return \local_modalview\form\rule::activity_errors((object)$data, 'local_modalview_');
    }
}
