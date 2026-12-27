<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native shared module-form integration.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview;

defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/local/modalview/lib.php');

final class form_test extends \advanced_testcase {
    public function test_native_new_and_edit_forms_describe_inherit_independently_of_saved_activity(): void {
        global $CFG, $PAGE, $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        require_once($CFG->dirroot . '/course/modlib.php');
        require_once($CFG->dirroot . '/mod/page/mod_form.php');
        set_config('enabled', 1, 'local_modalview');
        set_config('defaultmode', 'page', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $PAGE->set_course($course);
        $repo = new \local_modalview\local\repository();
        $repo->save($course->id, '', 0, 'modal', []);
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id]);
        $repo->save($course->id, '', $page->cmid, 'page', ['profile' => 'compact']);
        $before = $DB->get_records('local_modalview_rules');
        foreach ([false, true] as $existing) {
            if ($existing) {
                $record = get_coursemodule_from_id('page', $page->cmid);
                [$cm, , , $data, $section] = get_moduleinfo_data($record, $course);
                $sectionnum = $section->section;
            } else {
                [, , , , $data] = prepare_new_moduleinfo_data($course, 'page', 0);
                $cm = null;
                $sectionnum = 0;
            }
            $form = new \mod_page_mod_form($data, $sectionnum, $cm, $course);
            $native = (fn() => $this->_form)->call($form);
            $hint = $native->getElement('local_modalview_inheritedmode')->toHtml();
            $this->assertStringContainsString('In a modal', $hint);
            $this->assertStringContainsString('course default', $hint);
            $this->assertSame('local_modalview_inheritedmode_hint',
                $native->getElement('local_modalview_mode')->getAttribute('aria-describedby'));
            if ($existing) {
                $this->assertStringContainsString('As a page', $native->getElement('local_modalview_effective')->toHtml());
                $this->assertStringContainsString('this activity', $native->getElement('local_modalview_effective')->toHtml());
            }
        }
        $this->assertEquals($before, $DB->get_records('local_modalview_rules'));
        $form = new \local_modalview\form\rule(null,
            ['courseid' => $course->id, 'modname' => '', 'sitebase' => false]);
        $html = $form->render();
        $this->assertStringContainsString('Inherited opening preference: As a page. Source: website default.', $html);
        $this->assertLessThan(strpos($html, 'id="id_mv_profile"'), strpos($html, 'id="mv_inheritedmode_hint"'));
    }

    public function test_slim_action_bar_saves_as_a_theme_without_requiring_title_size(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $data = array_replace(\local_modalview\local\presentation::DEFAULTS,
            ['name' => 'Unobstructed controls', 'chrome' => 'toolbar', 'titlefontsize' => '',
                'revision' => \local_modalview\local\themes::revision()]);
        $form = new \local_modalview\form\theme(null, ['editing' => '']);
        $this->assertSame([], $form->validation($data, []));
        $options = \local_modalview\form\theme::options((object)$data);
        $key = \local_modalview\local\themes::save('', $data['name'], $options, $data['revision']);
        $this->assertSame('toolbar', \local_modalview\local\themes::options($key)['chrome']);
        $this->assertSame('toolbar', \local_modalview\local\presentation::apply(
            \local_modalview\local\presentation::DEFAULTS, ['profile' => $key])['chrome']);
        $this->assertStringContainsString('Slim action bar', $form->render());
    }

    protected function setUp(): void {
        parent::setUp();
        global $PAGE;
        // The editor's contextual help links to its actual page topic.
        $PAGE->set_url('/local/modalview/index.php', ['tab' => 'themes']);
    }

    public function test_media_limits_have_defaults_and_inactive_dimensions_do_not_block_save(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $data = \local_modalview\local\presentation::DEFAULTS + ['name' => 'Video fit'];
        $data['sizing'] = 'media';
        $data['size'] = $data['height'] = 'custom';
        $data['customwidth'] = $data['customheight'] = '';
        $options = \local_modalview\form\theme::options((object)$data);
        $this->assertSame(80, $options['mediawidth']);
        $this->assertSame(60, $options['mediaheight']);
        $this->assertSame('vh', $options['mediaheightunit']);
        $form = new \local_modalview\form\theme(null, ['editing' => '']);
        $this->assertSame([], $form->validation($data, []));
        $data['mediaheight'] = '';
        $this->assertArrayHasKey('mediaheightvalue', $form->validation($data, []));
    }

    public function test_invalid_grouped_dimensions_render_visible_errors_on_the_native_form(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        foreach (['mediawidth' => 'mediawidthvalue', 'mediaheight' => 'mediaheightvalue',
                'customwidth' => 'widthvalue', 'customheight' => 'heightvalue'] as $field => $group) {
            $data = array_replace(\local_modalview\local\presentation::DEFAULTS,
                ['name' => 'Invalid dimension', 'revision' => \local_modalview\local\themes::revision(),
                    'sizing' => str_starts_with($field, 'media') ? 'media' : 'standard',
                    'size' => 'custom', 'height' => 'custom', $field => '']);
            \local_modalview\form\theme::mock_submit($data);
            $form = new \local_modalview\form\theme(null, ['editing' => '']);
            $this->assertNull($form->get_data());
            $document = new \DOMDocument();
            @$document->loadHTML($form->render());
            $xpath = new \DOMXPath($document);
            $input = $xpath->query('//input[@name="' . $field . '"]')->item(0);
            $this->assertSame('true', $input->getAttribute('aria-invalid'));
            $this->assertSame('fgroup_id_error_' . $group, $input->getAttribute('aria-describedby'));
            $this->assertNotSame('', trim($xpath->query('//*[@id="' . $input->getAttribute('aria-describedby') . '"]')->item(0)->textContent));
            $_POST = [];
        }
    }

    public function test_custom_fields_have_initial_values_without_page_set_data(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $form = new \local_modalview\form\theme(null, ['editing' => '']);
        $html = $form->render();
        $document = new \DOMDocument();
        @$document->loadHTML($html);
        $xpath = new \DOMXPath($document);
        foreach (['borderwidth' => '1', 'outlinewidth' => '4', 'customwidth' => '960', 'customheight' => '480'] as $name => $value) {
            $this->assertSame($value, $xpath->query('//input[@name="' . $name . '"]')->item(0)->getAttribute('value'));
        }
    }

    public function test_empty_inactive_custom_fields_do_not_prevent_saving(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $data = \local_modalview\local\presentation::DEFAULTS + ['name' => 'Inactive fields',
            'revision' => \local_modalview\local\themes::revision()];
        foreach (['borderwidth', 'bordercolour', 'outlinewidth', 'outlinecolour', 'customwidth', 'customheight',
                'background', 'headerbackground', 'titlefontsize'] as $field) {
            $data[$field] = '';
        }
        \local_modalview\form\theme::mock_submit($data);
        $form = new \local_modalview\form\theme(null, ['editing' => '']);
        $submitted = $form->get_data();
        $this->assertNotFalse($submitted);
        $options = \local_modalview\form\theme::options($submitted);
        $this->assertSame(4, $options['outlinewidth']);
        $this->assertSame(1, $options['borderwidth']);
        $_POST = [];
    }

    public function test_blank_active_outline_reports_its_field_and_expands_region(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $data = array_replace(\local_modalview\local\presentation::DEFAULTS, ['name' => 'Invalid outline',
            'revision' => \local_modalview\local\themes::revision(), 'outline' => 'custom', 'outlinewidth' => '',
            'mform_isexpanded_id_frame' => 0]);
        \local_modalview\form\theme::mock_submit($data);
        $form = new \local_modalview\form\theme(null, ['editing' => '']);
        $this->assertNull($form->get_data());
        $html = $form->render();
        $document = new \DOMDocument();
        @$document->loadHTML($html);
        $xpath = new \DOMXPath($document);
        $this->assertStringContainsString('show', $xpath->query('//*[@id="id_framecontainer"]')->item(0)->getAttribute('class'));
        $this->assertStringContainsString('is-invalid', $xpath->query('//input[@name="outlinewidth"]')->item(0)->getAttribute('class'));
        $this->assertSame('', trim($xpath->query('//*[@id="id_error_surface"]')->item(0)->textContent));
        $_POST = [];
    }

    public function test_course_default_labels_and_adjacent_custom_fields(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $form = new \MoodleQuickForm('modalview_course_test', 'post', '');
        \local_modalview\form\rule::add_fields($form, 'mv_', true);
        $this->assertSame(get_string('defaultbehaviour', 'local_modalview'), trim($form->getElement('mv_header')->toHtml()));
        $this->assertTrue($form->elementExists('mv_appearanceheader'));
        $theme = new \local_modalview\form\theme(null, ['editing' => '']);
        $html = $theme->render();
        $this->assertLessThan(strpos($html, 'id="id_height"'), strpos($html, 'id="id_customwidth"'));
        $this->assertLessThan(strpos($html, 'id="id_position"'), strpos($html, 'id="id_customheight"'));
        $this->assertStringContainsString('data-colour-preferred-format="oklch"', $html);
    }

    public function test_region_reordering_retains_distinct_native_elements(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('generictypes', 'choice', 'local_modalview');
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('choice', ['course' => $course->id]);
        $record = get_coursemodule_from_id('choice', $module->cmid);
        $wrapper = new class($record) {
            public function __construct(private \stdClass $cm) {
            }
            public function get_context(): \context {
                return \context_module::instance($this->cm->id);
            }
            public function get_coursemodule(): \stdClass {
                return $this->cm;
            }
            public function get_current(): \stdClass {
                return (object)['modulename' => 'choice'];
            }
        };
        $form = new \MoodleQuickForm('modalview_test', 'post', '');
        $form->addElement('header', 'general', 'General');
        $form->addElement('header', 'modstandardelshdr', 'Common module settings');
        local_modalview_coursemodule_standard_elements($wrapper, $form);
        $form->addElement('text', 'otherplugin', 'Another plugin');
        $this->assertSame('header', $form->getElement('local_modalview_header')->getType());
        $this->assertSame('select', $form->getElement('local_modalview_mode')->getType());
        $this->assertFalse($form->elementExists('local_modalview_size'));
        $this->assertFalse($form->elementExists('local_modalview_padding'));
        $this->assertSame(get_string('activityopeningregion', 'local_modalview'),
            trim($form->getElement('local_modalview_header')->toHtml()));
        $this->assertSame('static', $form->getElement('local_modalview_effective')->getType());
        $this->assertNotSame($form->getElement('local_modalview_mode'), $form->getElement('local_modalview_profile'));
        $this->assertSame('text', $form->getElement('otherplugin')->getType());
    }

    public function test_activity_region_follows_type_availability_in_native_new_and_edit_forms(): void {
        global $CFG, $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        require_once($CFG->dirroot . '/course/modlib.php');
        $course = $this->getDataGenerator()->create_course();
        $PAGE->set_course($course);
        // Page is an overridable preference; even the main switch must not hide an enabled type's form.
        set_config('enabled', 0, 'local_modalview');
        set_config('defaultmode', 'page', 'local_modalview');
        foreach (['page', 'choice'] as $type) {
            require_once($CFG->dirroot . '/mod/' . $type . '/mod_form.php');
            $module = $this->getDataGenerator()->create_module($type, ['course' => $course->id]);
            $record = get_coursemodule_from_id($type, $module->cmid);
            $classname = 'mod_' . $type . '_mod_form';
            foreach ([false, true] as $enabled) {
                set_config('blockedtypes', $type === 'page' && !$enabled ? 'page' : '', 'local_modalview');
                set_config('generictypes', $type === 'choice' && $enabled ? 'choice' : '', 'local_modalview');
                foreach ([false, true] as $existing) {
                    if ($existing) {
                        [$cm, , , $data, $section] = get_moduleinfo_data($record, $course);
                        $sectionnum = $section->section;
                    } else {
                        [, , , $cm, $data] = prepare_new_moduleinfo_data($course, $type, 0);
                        $cm = null;
                        $sectionnum = 0;
                    }
                    $form = new $classname($data, $sectionnum, $cm, $course);
                    // Inspect the native definition; real browser cases cover rendering and submission.
                    $quickform = (fn() => $this->_form)->call($form);
                    foreach (['local_modalview_header', 'local_modalview_present',
                            'local_modalview_mode', 'local_modalview_profile'] as $name) {
                        $this->assertSame($enabled, $quickform->elementExists($name),
                            $type . ' enabled=' . (int)$enabled . ' existing=' . (int)$existing . ': ' . $name);
                    }
                }
            }
        }
    }

    public function test_absent_activity_region_marker_preserves_saved_preferences(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $module = $this->getDataGenerator()->create_module('choice', ['course' => $course->id]);
        $repository = new \local_modalview\local\repository();
        $repository->save($course->id, '', $module->cmid, 'modal', [
            'profile' => 'compact', 'activity' => ['initialstate' => 'maximised',
                'colours' => ['background' => '#123456', 'headerbackground' => '#abcdef']],
        ]);
        $before = $repository->get($course->id, '', $module->cmid);
        set_config('generictypes', '', 'local_modalview');
        $data = (object)['coursemodule' => $module->cmid, 'local_modalview_mode' => 'inherit'];
        $this->assertSame([], local_modalview_coursemodule_validation(null, $data));
        $this->assertSame($data, local_modalview_coursemodule_edit_post_actions($data, $course));
        $this->assertSame($before, $repository->get($course->id, '', $module->cmid));
    }
}
