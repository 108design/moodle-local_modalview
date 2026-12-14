<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Preserve existing display choices when introducing central modal themes.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();

function xmldb_local_modalview_upgrade(int $oldversion): bool {
    global $DB, $CFG;
    if ($oldversion < 2026120801) {
        \local_modalview\local\themes::migrate();
        upgrade_plugin_savepoint(true, 2026120801, 'local', 'modalview');
    }
    if ($oldversion < 2026120901) {
        $schema = new xmldb_file($CFG->dirroot . '/local/modalview/db/install.xml');
        $schema->loadXMLStructure();
        $table = $schema->getStructure()->getTable('local_modalview_themes');
        if (!$DB->get_manager()->table_exists($table)) {
            $DB->get_manager()->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026120901, 'local', 'modalview');
    }
    if ($oldversion < 2026120903) {
        $table = new xmldb_table('local_modalview_rules');
        $field = new xmldb_field('indicators', XMLDB_TYPE_TEXT, null, null, null, null, null, 'presentation');
        if (!$DB->get_manager()->field_exists($table, $field)) {
            $DB->get_manager()->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026120903, 'local', 'modalview');
    }
    return true;
}
