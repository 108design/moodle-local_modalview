<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native course/module backup.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();
class backup_local_modalview_plugin extends backup_local_plugin {
    protected function define_module_plugin_structure(): backup_nested_element {
        return $this->structure(['cmid' => backup::VAR_MODID]);
    }
    protected function define_course_plugin_structure(): backup_nested_element {
        // CM rules belong to the module backup, so activity duplication and selective import work too.
        return $this->structure(['courseid' => backup::VAR_COURSEID, 'cmid' => 0]);
    }
    private function structure(array $conditions): backup_nested_element {
        $plugin = $this->get_plugin_element(null);
        $wrapper = new backup_nested_element($this->get_recommended_name());
        $plugin->add_child($wrapper);
        $themes = new backup_nested_element('modalview_theme_definitions');
        $wrapper->add_child($themes);
        $theme = new backup_nested_element('modalview_theme_definition', ['id'], ['courseid', 'name', 'options']);
        $themes->add_child($theme);
        $themeconditions = ['courseid' => backup::VAR_COURSEID];
        if (!array_key_exists('courseid', $conditions)) {
            global $DB;
            $row = $DB->get_record(\local_modalview\local\repository::TABLE, ['cmid' => $this->task->get_moduleid()]);
            $profile = $row ? (json_decode($row->presentation, true)['profile'] ?? '') : '';
            $themeconditions['id'] = ['sqlparam' => str_starts_with($profile, 'course_') ? (int)substr($profile, 7) : 0];
        }
        $theme->set_source_table(\local_modalview\local\themes::TABLE, $themeconditions);
        $rules = new backup_nested_element('rules');
        $wrapper->add_child($rules);
        $rule = new backup_nested_element('rule', ['id'], ['courseid', 'modname', 'cmid', 'mode', 'presentation', 'indicators']);
        $rules->add_child($rule);
        if (array_key_exists('courseid', $conditions)) {
            $rule->set_source_sql('SELECT * FROM {local_modalview_rules} WHERE courseid = :courseid AND cmid = 0',
                ['courseid' => backup::VAR_COURSEID]);
        } else {
            $rule->set_source_table(\local_modalview\local\repository::TABLE, $conditions);
        }
        return $plugin;
    }
}
