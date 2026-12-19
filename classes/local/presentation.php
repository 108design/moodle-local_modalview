<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Validated display profiles.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

/** An explicit theme replaces the presentation; bounded activity exceptions apply afterwards. */
final class presentation {
    public const DEFAULTS = ['title' => 'show', 'icon' => 'show', 'description' => 'hide',
        'completion' => 'show', 'navigation' => 'hide', 'spacing' => 'compact', 'size' => 'wide',
        'surface' => 'white', 'background' => '#ffffff', 'foreground' => '#212529',
        'headerbackground' => '#ffffff', 'headerforeground' => '#212529', 'padding' => 12, 'chrome' => 'header',
        'height' => 'viewport', 'customheight' => 480, 'heightunit' => 'px', 'customwidth' => 960, 'widthunit' => 'px',
        'initialstate' => 'normal', 'position' => 'top', 'border' => 'site', 'borderwidth' => 1, 'bordercolour' => '#dee2e6',
        'titlefontsize' => 0, 'titleweight' => 'site',
        'outline' => 'site', 'outlinewidth' => 4, 'outlinecolour' => '#312450',
        'sizing' => 'standard', 'mediaratio' => 'auto', 'mediawidth' => 80, 'mediawidthunit' => 'vw',
        'mediaheight' => 60, 'mediaheightunit' => 'vh',
        'scormtoc' => 'native', 'scormnavigation' => 'native', 'scormheader' => 'native', 'scormentry' => 'native'];
    public const VALUES = [
        'title' => ['show', 'hide'], 'titleweight' => ['site', 'normal', 'bold'],
        'icon' => ['show', 'hide'], 'description' => ['show', 'hide'],
        'completion' => ['show', 'hide'], 'navigation' => ['show', 'hide'],
        'spacing' => ['compact', 'comfortable'], 'size' => ['standard', 'wide', 'custom', 'maximised'],
        'height' => ['content', 'viewport', 'custom'],
        'initialstate' => ['normal', 'maximised'],
        'position' => ['top', 'centre', 'bottom'],
        'border' => ['site', 'none', 'custom'],
        'outline' => ['site', 'custom'],
        'sizing' => ['standard', 'media'], 'mediaratio' => ['auto', '16:9', '4:3', '1:1', '9:16'],
        'scormtoc' => ['native', 'hide'], 'scormnavigation' => ['native', 'hide'],
        'scormheader' => ['native', 'hide'],
        'scormentry' => ['native', 'direct'],
    ];

    /** Reject unknown fields and invalid values, including values supplied during restore. */
    public static function clean(array $input): array {
        $allowed = ['profile' => ['inherit', ...themes::BUILTINS, 'custom'], ...self::VALUES];
        $result = [];
        foreach ($input as $key => $value) {
            if ($key === 'activity') {
                if (!is_array($value)) {
                    throw new \invalid_parameter_exception('Invalid Modalview activity appearance');
                }
                $activity = self::activity($value);
                if ($activity) { $result[$key] = $activity; }
                continue;
            }
            $named = $key === 'profile' && is_string($value)
                && preg_match('/^(?:theme_[a-f0-9]{24}|course_[1-9][0-9]*)$/D', $value);
            if (!is_string($value) || (!$named && (!isset($allowed[$key])
                    || !in_array($value, [...$allowed[$key], 'inherit'], true)))) {
                throw new \invalid_parameter_exception('Invalid Modalview display preference');
            }
            if ($value !== 'inherit') {
                $result[$key] = $value;
            }
        }
        return $result;
    }

    /** Only the explicitly supported activity exceptions; never accept arbitrary CSS/theme options. */
    public static function activity(array $input): array {
        if (array_diff(array_keys($input), ['initialstate', 'colours', 'mediafallback'])) {
            throw new \invalid_parameter_exception('Unknown Modalview activity appearance');
        }
        $result = [];
        if (array_key_exists('mediafallback', $input) && $input['mediafallback'] !== 'inherit') {
            $ratio = $input['mediafallback'];
            if (!is_string($ratio) || !preg_match('/^[1-9][0-9]{0,3}:[1-9][0-9]{0,3}$/D', $ratio)) {
                throw new \invalid_parameter_exception('Invalid media fallback ratio');
            }
            [$width, $height] = array_map('intval', explode(':', $ratio));
            if ($width / $height < .05 || $width / $height > 20) {
                throw new \invalid_parameter_exception('Invalid media fallback ratio');
            }
            $result['mediafallback'] = $ratio;
        }
        if (array_key_exists('initialstate', $input) && $input['initialstate'] !== 'inherit') {
            if (!in_array($input['initialstate'], self::VALUES['initialstate'], true)) {
                throw new \invalid_parameter_exception('Invalid Modalview initial state');
            }
            $result['initialstate'] = $input['initialstate'];
        }
        if (array_key_exists('colours', $input)) {
            if (!is_array($input['colours']) || count($input['colours']) !== 2
                    || array_diff(array_keys($input['colours']), ['background', 'headerbackground'])) {
                throw new \invalid_parameter_exception('Invalid Modalview activity colours');
            }
            foreach (['background', 'headerbackground'] as $key) {
                if (!is_string($input['colours'][$key] ?? null)) {
                    throw new \invalid_parameter_exception('Invalid Modalview activity colour');
                }
                $result['colours'][$key] = colour::normalise($input['colours'][$key]);
            }
        }
        return $result;
    }

    /** Merge a validated layer without copying inherited values into storage. */
    public static function apply(array $current, array $layer, int $courseid = 0): array {
        $layer = self::clean($layer);
        $profile = $layer['profile'] ?? 'inherit';
        $activity = $layer['activity'] ?? [];
        unset($layer['activity']);
        if (in_array($profile, themes::BUILTINS, true) || str_starts_with($profile, 'theme_') || str_starts_with($profile, 'course_')) {
            $current = themes::options($profile, $courseid);
            $layer = [];
        }
        unset($layer['profile']);
        $current = array_replace($current, $layer);
        if (isset($activity['initialstate'])) {
            $current['initialstate'] = $activity['initialstate'];
        }
        if (isset($activity['mediafallback'])) {
            $current['mediafallback'] = $activity['mediafallback'];
        }
        if (isset($activity['colours'])) {
            $current = array_replace($current, $activity['colours'], ['surface' => 'colour']);
            $current['foreground'] = themes::contrast($current['background']);
            $current['headerforeground'] = themes::contrast($current['headerbackground']);
        }
        return $current;
    }
}
