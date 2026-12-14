<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Match course-theme defaults to Modalview permissions on a fresh installation too.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();

function xmldb_local_modalview_install(): void {
    global $DB;
    // Both capabilities are new on first install, so Core cannot yet clone from the sibling capability.
    update_capabilities('local_modalview');
    foreach ($DB->get_records('role_capabilities', ['capability' => 'local/modalview:manage']) as $row) {
        assign_capability('local/modalview:managethemes', (int)$row->permission, (int)$row->roleid, (int)$row->contextid, true);
    }
}
