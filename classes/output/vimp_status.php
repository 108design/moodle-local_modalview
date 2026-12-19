<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Optional ViMP support status shared by site and course settings.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\output;
defined('MOODLE_INTERNAL') || die();

final class vimp_status {
    public static function render(): string {
        $items = [];
        $missing = false;
        foreach (['mod_vimp' => 'vimp_activity', 'tiny_vimp' => 'vimp_embeds'] as $component => $label) {
            $status = \local_modalview\local\vimp_compatibility::probe($component);
            if (!$status['installed']) {
                continue;
            }
            $missing = $missing || !$status['adapted'];
            $items[] = \html_writer::tag('li', s(get_string($label, 'local_modalview') . ': '
                . get_string($status['adapted'] ? 'vimp_adapted' : 'vimp_general', 'local_modalview')));
        }
        if (!$items) {
            return '';
        }
        $content = \html_writer::tag('ul', implode('', $items), ['class' => 'mb-0']);
        if ($missing) {
            $content .= \html_writer::tag('p', s(get_string('vimp_missing', 'local_modalview')) . ' '
                . \local_modalview\local\help::icon('compatibility'), ['class' => 'mt-2 mb-0']);
        }
        // Core notification sanitisation strips the help button. All text here is escaped;
        // keep the plugin-owned control in Moodle's native, persistent alert presentation.
        return \html_writer::div($content, 'alert ' . ($missing ? 'alert-warning' : 'alert-info'), ['role' => 'status']);
    }
}
