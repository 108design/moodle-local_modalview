<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native administration entry.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();
if ($hassiteconfig) {
    $ADMIN->add('localplugins', new admin_externalpage('local_modalview', get_string('pluginname', 'local_modalview'),
        new moodle_url('/local/modalview/index.php')));
}
