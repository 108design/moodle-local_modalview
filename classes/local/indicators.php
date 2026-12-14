<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Site and course preferences for visible modal hints, independent of opening rules.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

final class indicators {
    public const KEYS = ['activity', 'links'];

    public static function clean(array $input): array {
        $result = [];
        foreach ($input as $key => $value) {
            if (!in_array($key, self::KEYS, true) || !in_array($value, ['inherit', 'show', 'hide'], true)) {
                throw new \invalid_parameter_exception('Invalid Modalview indicator preference');
            }
            if ($value !== 'inherit') {
                $result[$key] = $value;
            }
        }
        return $result;
    }

    /** A missing new site value follows the existing switch, preserving its actual owner setting. */
    public static function site(): array {
        $legacy = get_config('local_modalview', 'showindicators') !== '0';
        $result = [];
        foreach (self::KEYS as $key) {
            $value = get_config('local_modalview', $key . 'indicators');
            $result[$key] = $value === false ? $legacy : $value !== '0';
        }
        return $result;
    }

    public static function effective(int $courseid, ?array $records = null): array {
        $result = self::site();
        $records ??= (new repository())->for_course($courseid);
        foreach ($records as $row) {
            if ((int)$row->courseid === $courseid && $row->modname === '' && !(int)$row->cmid) {
                foreach (self::clean(json_decode(($row->indicators ?? '') ?: '{}', true, 8, JSON_THROW_ON_ERROR)) as $key => $value) {
                    $result[$key] = $value === 'show';
                }
                break;
            }
        }
        return $result;
    }

    public static function form_values(\stdClass $data, bool $site): array {
        $result = [];
        foreach (self::KEYS as $key) {
            $value = $data->{'indicator_' . $key} ?? ($site ? 0 : 'inherit');
            $result[$key] = $site ? (empty($value) ? 'hide' : 'show') : (string)$value;
        }
        return self::clean($result);
    }
}
