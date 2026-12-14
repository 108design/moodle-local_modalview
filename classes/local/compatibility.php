<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native UI module selection across supported Moodle branches.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

final class compatibility {
    public static function bootstrap_module(): string {
        global $CFG;
        return (int)$CFG->branch >= 503 ? 'bootstrap' : 'theme_boost/index';
    }
}
