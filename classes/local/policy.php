<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Five-layer display policy.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

/** Pure cascade plus current module suitability; preferences never grant access. */
final class policy {
    public const NATIVE_TYPES = ['page', 'book', 'folder', 'frontpage', 'h5pactivity', 'scorm'];
    /** Appearance immediately above a site/type/course rule, for a read-only inherited preview. */
    public static function inherited_presentation(int $courseid, string $modname): array {
        $repo = new repository();
        $layers = ['website' => ['presentation' => json_decode(get_config('local_modalview', 'presentation') ?: '{}', true)]];
        if ($courseid && $modname !== '') {
            $layers['websitetype'] = $repo->get(0, $modname);
            $layers['course'] = $repo->get($courseid, '');
        }
        return self::cascade($layers, $courseid)['presentation'];
    }

    public static function cascade(array $layers, int $courseid = 0): array {
        $result = ['mode' => 'page', 'source' => 'website', 'presentation' => themes::options('compact')];
        foreach ($layers as $source => $layer) {
            if (($layer['mode'] ?? 'inherit') !== 'inherit') {
                if (!in_array($layer['mode'], ['page', 'modal'], true)) {
                    throw new \invalid_parameter_exception('Invalid opening preference');
                }
                $result['mode'] = $layer['mode'];
                $result['source'] = $source;
            }
            $result['presentation'] = presentation::apply($result['presentation'], $layer['presentation'] ?? [], $courseid);
        }
        return $result;
    }

    public static function resolve(\cm_info $cm, ?array $records = null): array {
        $repo = new repository();
        $records ??= $repo->for_course((int)$cm->course);
        $rules = [];
        foreach ($records as $row) {
            $rules[$row->courseid . ':' . $row->modname . ':' . $row->cmid] = [
                'mode' => $row->mode,
                'presentation' => json_decode($row->presentation, true, 16, JSON_THROW_ON_ERROR),
            ];
        }
        $baseoptions = json_decode(get_config('local_modalview', 'presentation') ?: '{}', true);
        $layers = [
            'website' => ['mode' => get_config('local_modalview', 'defaultmode') ?: 'page',
                'presentation' => is_array($baseoptions) ? $baseoptions : []],
            'websitetype' => $rules['0:' . $cm->modname . ':0'] ?? [],
            'course' => $rules[$cm->course . '::0'] ?? [],
            'coursetype' => $rules[$cm->course . ':' . $cm->modname . ':0'] ?? [],
            'activity' => $rules[$cm->course . '::' . $cm->id] ?? [],
        ];
        $result = self::cascade($layers, (int)$cm->course);
        $result['requested'] = $result['mode'];
        $result['reason'] = self::exclusion($cm);
        if ($result['reason'] !== '') {
            $result['mode'] = 'page';
        }
        return $result;
    }

    /** Unknown types are configurable; generic embedding is explicitly enabled separately by an administrator. */
    public static function supported(\cm_info $cm): bool {
        $additional = array_filter(explode(',', get_config('local_modalview', 'generictypes') ?: ''));
        return in_array($cm->modname, [...self::NATIVE_TYPES, ...$additional], true) && $cm->url !== null;
    }

    public static function exclusion(\cm_info $cm): string {
        if (!$cm->uservisible || !$cm->url || $cm->deletioninprogress) {
            return 'unavailable';
        }
        $fp = frontpage_bridge::exclusion($cm);
        if ($fp !== '') {
            return $fp;
        }
        if (!get_config('local_modalview', 'enabled')) {
            return 'disabled';
        }
        if ($cm->modname === 'scorm') {
            global $DB;
            // Respect the activity's native window choice; an extra browser window is not a modal player.
            // Resolve all SCORM instances once per course/request rather than querying once per course link.
            $cache = \cache::make_from_params(\cache_store::MODE_REQUEST, 'local_modalview', 'scorm_windows');
            $windows = $cache->get((int)$cm->course);
            if ($windows === false) {
                $windows = $DB->get_records_menu('scorm', ['course' => $cm->course], '', 'id,popup');
                $cache->set((int)$cm->course, $windows);
            }
            if (!empty($windows[$cm->instance])) {
                return 'scormpopup';
            }
        }
        return self::supported($cm) ? '' : 'unsupported';
    }
}
