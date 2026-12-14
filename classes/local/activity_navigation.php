<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Native previous/next controls for the embedded activity layout.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\local;

defined('MOODLE_INTERNAL') || die();

final class activity_navigation {
    public static function render(\cm_info $current): string {
        global $PAGE;
        if (!$current->uservisible || $current->is_stealth()) {
            return '';
        }
        $visible = array_values(array_filter(get_fast_modinfo($current->course)->get_cms(),
            static fn($cm) => $cm->uservisible && !$cm->is_stealth() && !$cm->deletioninprogress && $cm->url
                && (!method_exists($cm, 'is_of_type_that_can_display') || $cm->is_of_type_that_can_display())));
        $position = array_search((int)$current->id, array_map(static fn($cm) => (int)$cm->id, $visible), true);
        if ($position === false || count($visible) < 2) {
            return '';
        }
        // The native renderer's entry point suppresses embedded layouts. Render its public controls directly.
        $navigation = new \core_course\output\activity_navigation($visible[$position - 1] ?? null,
            $visible[$position + 1] ?? null);
        return $PAGE->get_renderer('core', 'course')->render($navigation);
    }
}
