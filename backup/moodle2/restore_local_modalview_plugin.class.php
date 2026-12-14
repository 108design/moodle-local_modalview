<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Restore current course/module identity.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();
class restore_local_modalview_plugin extends restore_local_plugin {
    /** @var stdClass[] */
    private array $rules = [];
    private array $themes = [];
    protected function define_module_plugin_structure(): array {
        return $this->define_course_plugin_structure();
    }
    protected function define_course_plugin_structure(): array {
        return [new restore_path_element('local_modalview_theme', $this->get_pathfor('/modalview_theme_definitions/modalview_theme_definition')),
            new restore_path_element('local_modalview_rule', $this->get_pathfor('/rules/rule'))];
    }
    public function process_local_modalview_theme($data): void {
        $this->themes[] = (object)$data;
    }
    public function process_local_modalview_rule($data): void {
        $this->rules[] = (object)$data;
    }
    public function after_restore_module(): void {
        $this->after_restore_course();
    }
    public function after_restore_course(): void {
        global $DB;
        $repo = new \local_modalview\local\repository();
        $courseid = (int)$this->task->get_courseid();
        $context = context_course::instance($courseid);
        foreach ($this->themes as $source) {
            if ($this->get_mappingid('local_modalview_theme', (int)$source->id)) {
                continue;
            }
            if ($this->task->is_samesite() && (int)$source->courseid === $courseid
                    && $DB->record_exists(\local_modalview\local\themes::TABLE,
                    ['id' => (int)$source->id, 'courseid' => $courseid])) {
                $this->set_mapping('local_modalview_theme', (int)$source->id, (int)$source->id);
                continue;
            }
            if (!has_capability('local/modalview:manage', $context)
                    || !has_capability('local/modalview:managethemes', $context)) {
                $this->task->log('A course Modalview theme was omitted because course theme management is not allowed.', backup::LOG_WARNING);
                continue;
            }
            try {
                $options = json_decode($source->options, true, 32, JSON_THROW_ON_ERROR);
                if (!is_array($options)) {
                    throw new invalid_parameter_exception('Invalid course theme options');
                }
                $options = \local_modalview\local\themes::validate($options);
                $names = [];
                foreach (\local_modalview\local\themes::choices(false, $courseid) as $key => $unused) {
                    $names[] = core_text::strtolower(\local_modalview\local\themes::name($key, $courseid));
                }
                $name = core_text::substr(trim($source->name), 0, 100);
                $suffix = 1;
                $candidate = $name;
                while (in_array(core_text::strtolower($candidate), $names, true)) {
                    $candidate = core_text::substr($name, 0, 88) . ' (' . ++$suffix . ')';
                }
                $key = \local_modalview\local\themes::save('', $candidate, $options,
                    \local_modalview\local\themes::revision($courseid), $courseid);
                $this->set_mapping('local_modalview_theme', (int)$source->id, (int)substr($key, 7));
            } catch (invalid_parameter_exception | JsonException $exception) {
                $this->task->log('Skipped an invalid course Modalview theme.', backup::LOG_WARNING);
            }
        }
        foreach ($this->rules as $source) {
            $cmid = $source->cmid ? (int)$this->get_mappingid('course_module', (int)$source->cmid) : 0;
            if ($source->cmid && !$cmid) {
                continue;
            }
            // Merging a course retains its explicit destination policy. New module identities receive their own rule.
            $scope = ['courseid' => $courseid, 'modname' => (string)$source->modname, 'cmid' => $cmid];
            if ($DB->record_exists(\local_modalview\local\repository::TABLE, $scope)) {
                continue;
            }
            try {
                $options = json_decode($source->presentation, true, 16, JSON_THROW_ON_ERROR);
                if (!is_array($options)) {
                    throw new invalid_parameter_exception('Invalid display options');
                }
                $profile = $options['profile'] ?? 'inherit';
                if (!is_string($profile)) {
                    throw new invalid_parameter_exception('Invalid Modalview theme reference');
                }
                if (str_starts_with($profile, 'course_')) {
                    $id = $this->get_mappingid('local_modalview_theme', (int)substr($profile, 7));
                    $options['profile'] = $id ? 'course_' . $id : 'compact';
                    $profile = $options['profile'];
                }
                if ($profile === 'custom' || array_diff(array_keys($options), ['profile', 'activity'])
                        || !array_key_exists($profile, \local_modalview\local\themes::choices(true, $courseid))) {
                    // A course restore cannot create or modify administrator-owned site themes.
                    $options = array_intersect_key($options, ['activity' => true]);
                    $options['profile'] = 'compact';
                    $this->task->log('An unavailable Modalview theme was replaced by Compact.', backup::LOG_WARNING);
                }
                $hints = !$cmid && $source->modname === ''
                    ? json_decode(($source->indicators ?? '') ?: '{}', true, 8, JSON_THROW_ON_ERROR) : null;
                if ($hints !== null && !is_array($hints)) {
                    throw new invalid_parameter_exception('Invalid Modalview indicator preferences');
                }
                $repo->save($courseid, (string)$source->modname, $cmid, (string)$source->mode, $options, $hints);
            } catch (invalid_parameter_exception | JsonException | dml_missing_record_exception $exception) {
                $this->task->log('Skipped an invalid or unavailable Modalview preference.', backup::LOG_WARNING);
            }
        }
        $this->rules = [];
        $this->themes = [];
    }
}
