<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native output hooks.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();
$callbacks = [
    ['hook' => \core\hook\output\before_standard_head_html_generation::class,
        'callback' => [\local_modalview\local\output::class, 'head']],
    ['hook' => \core\hook\output\before_standard_head_html_generation::class,
        'callback' => [\local_modalview\local\admin_branding::class, 'head']],
    ['hook' => \core\hook\output\before_http_headers::class,
        'callback' => [\local_modalview\local\output::class, 'prepare'], 'priority' => 1000],
    ['hook' => \core\hook\output\before_http_headers::class,
        'callback' => [\local_modalview\local\output::class, 'finalise_scorm_layout'], 'priority' => -1000],
    ['hook' => \core\hook\output\before_footer_html_generation::class,
        'callback' => [\local_modalview\local\help::class, 'footer']],
];
