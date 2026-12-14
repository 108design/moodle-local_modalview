<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Session-bound native AJAX endpoints.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();
$functions = [
    'local_modalview_start' => ['classname' => \local_modalview\external\start::class,
        'description' => 'Open an authorised activity in a display-only modal context', 'type' => 'write', 'ajax' => true],
    'local_modalview_finish' => ['classname' => \local_modalview\external\finish::class,
        'description' => 'Revoke the display context and obtain the current viewer completion state',
        'type' => 'write', 'ajax' => true],
];
