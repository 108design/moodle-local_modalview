<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Remove orphaned display rules.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();
$observers = [
    ['eventname' => '\\core\\event\\course_module_deleted',
        'callback' => '\\local_modalview\\local\\observer::module_deleted'],
    ['eventname' => '\\core\\event\\course_deleted',
        'callback' => '\\local_modalview\\local\\observer::course_deleted'],
];
