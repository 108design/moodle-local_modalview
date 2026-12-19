<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Site-wide suitability of activity types, separate from opening preferences.
 *
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

final class activity_types {
    /** Display support is independent of the administrator's availability choice. */
    public static function support(string $type): string {
        if ($type === 'vimp') {
            return vimp_compatibility::probe('mod_vimp')['adapted'] ? 'tailored' : 'generic';
        }
        return in_array($type, policy::NATIVE_TYPES, true) ? 'tailored' : 'generic';
    }

    public static function status(string $type): string {
        if (in_array($type, policy::NATIVE_TYPES, true)) {
            return in_array($type, explode(',', get_config('local_modalview', 'blockedtypes') ?: ''), true)
                ? 'disabled' : 'enabled';
        }
        return in_array($type, explode(',', get_config('local_modalview', 'generictypes') ?: ''), true)
            ? 'enabled' : 'disabled';
    }

    public static function validate_type(string $type): void {
        if (!array_key_exists($type, \core_component::get_plugin_list('mod'))) {
            throw new \invalid_parameter_exception('Not an installed activity type');
        }
    }

    /** Change one site's type flag without touching its rules or other type flags. */
    public static function set_enabled(string $type, bool $enabled): void {
        require_capability('moodle/site:config', \context_system::instance());
        self::validate_type($type);
        $lock = \core\lock\lock_config::get_lock_factory('local_modalview')->get_lock('activity_types', 10);
        if (!$lock) {
            throw new \moodle_exception('locktimeout', 'error');
        }
        try {
            // Preserve the original defaults independently of display support, including ViMP's opt-in.
            $defaultenabled = in_array($type, policy::NATIVE_TYPES, true);
            $key = $defaultenabled ? 'blockedtypes' : 'generictypes';
            $types = array_filter(explode(',', get_config('local_modalview', $key) ?: ''));
            $types = array_values(array_diff($types, [$type]));
            if ($defaultenabled ? !$enabled : $enabled) {
                $types[] = $type;
            }
            if ($defaultenabled && !$types) {
                unset_config($key, 'local_modalview');
            } else {
                set_config($key, implode(',', $types), 'local_modalview');
            }
        } finally {
            $lock->release();
        }
    }
}
