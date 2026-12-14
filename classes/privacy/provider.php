<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Privacy declaration for configuration only.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\privacy;
defined('MOODLE_INTERNAL') || die();
/** No per-person persistent plugin data: Moodle owns sessions, completion and event records. */
final class provider implements \core_privacy\local\metadata\null_provider {
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
