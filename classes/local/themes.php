<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Administrator-owned modal themes. Rules store a theme reference only.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

final class themes {
    public const TABLE = 'local_modalview_themes';
    public const BUILTINS = ['compact', 'ultracompact', 'information', 'reading', 'site', 'media', 'scorm'];

    public static function catalog(int $courseid = 0): array {
        global $DB;
        if ($courseid) {
            $cache = \cache::make_from_params(\cache_store::MODE_REQUEST, 'local_modalview', 'course_themes');
            if (($cached = $cache->get($courseid)) !== false) {
                return $cached;
            }
            $result = [];
            foreach ($DB->get_records(self::TABLE, ['courseid' => $courseid], 'id') as $row) {
                $result['course_' . $row->id] = ['name' => $row->name,
                    'options' => json_decode($row->options, true, 32, JSON_THROW_ON_ERROR)];
            }
            $cache->set($courseid, $result);
            return $result;
        }
        return json_decode(get_config('local_modalview', 'themes') ?: '{}', true, 32, JSON_THROW_ON_ERROR);
    }

    public static function invalidate_course(int $courseid): void {
        \cache::make_from_params(\cache_store::MODE_REQUEST, 'local_modalview', 'course_themes')->delete($courseid);
    }

    public static function revision(int $courseid = 0): string {
        return hash('sha256', $courseid ? json_encode(self::catalog($courseid), JSON_THROW_ON_ERROR)
            : (get_config('local_modalview', 'themes') ?: '{}'));
    }

    public static function choices(bool $inherit = true, int $courseid = 0): array {
        $choices = $inherit ? ['inherit' => get_string('profile_inherit', 'local_modalview')] : [];
        foreach (self::BUILTINS as $key) {
            $choices[$key] = get_string('profile_' . $key, 'local_modalview');
        }
        foreach (self::catalog() as $key => $theme) {
            $choices[$key] = $theme['name'];
        }
        if ($courseid) {
            foreach (self::catalog($courseid) as $key => $theme) {
                $choices[$key] = get_string('coursethemechoice', 'local_modalview', $theme['name']);
            }
        }
        return $choices;
    }

    public static function name(string $key, int $courseid = 0): string {
        return self::catalog($courseid)[$key]['name'] ?? self::choices(true, $courseid)[$key]
            ?? get_string('thememissing', 'local_modalview');
    }

    /** A missing cross-site reference falls back to the supplied compact theme. */
    public static function options(string $key, int $courseid = 0): array {
        $options = presentation::DEFAULTS;
        if ($key === 'compact') {
            $options['size'] = 'standard';
            $options['height'] = 'content';
        } else if ($key === 'ultracompact') {
            $options['size'] = 'standard';
            $options['title'] = 'hide';
            $options['icon'] = 'hide';
            $options['padding'] = 8;
            $options['chrome'] = 'overlay';
            $options['height'] = 'content';
        } else if ($key === 'media') {
            $options = array_replace($options, ['sizing' => 'media', 'chrome' => 'overlay',
                'title' => 'hide', 'icon' => 'hide', 'completion' => 'hide', 'padding' => 0, 'position' => 'centre']);
        } else if ($key === 'scorm') {
            $options = array_replace($options, ['chrome' => 'overlay', 'height' => 'content', 'sizing' => 'media',
                'title' => 'hide', 'icon' => 'hide', 'completion' => 'hide', 'padding' => 0,
                'position' => 'centre', 'scormtoc' => 'hide', 'scormnavigation' => 'hide', 'scormheader' => 'hide',
                'scormentry' => 'direct']);
        } else if ($key === 'information') {
            $options['description'] = 'show';
            $options['spacing'] = 'comfortable';
            $options['padding'] = 24;
            $options['height'] = 'content';
        } else if ($key === 'reading') {
            $options['spacing'] = 'comfortable';
            $options['navigation'] = 'show';
            $options['padding'] = 32;
        } else if ($key === 'site') {
            $options['surface'] = 'site';
        } else if (str_starts_with($key, 'theme_') || str_starts_with($key, 'course_')) {
            $catalog = self::catalog(str_starts_with($key, 'course_') ? $courseid : 0);
            $options = isset($catalog[$key]) ? self::validate($catalog[$key]['options']) : self::options('compact');
        }
        return $options;
    }

    /** Only finite options and opaque RGB colours are accepted; no CSS or markup is stored. */
    public static function validate(array $input): array {
        if (array_diff(array_keys($input), array_keys(presentation::DEFAULTS))) {
            throw new \invalid_parameter_exception('Unknown Modalview theme option');
        }
        $result = array_replace(presentation::DEFAULTS, $input);
        // Preserve the former full-window width choice as an explicit initial state.
        if ($result['size'] === 'maximised') {
            $result['initialstate'] = $input['initialstate'] ?? 'maximised';
            $result['size'] = 'wide';
        }
        foreach (presentation::VALUES + ['surface' => ['white', 'site', 'colour'],
                'chrome' => ['header', 'overlay', 'toolbar'], 'heightunit' => ['px', '%', 'vh'],
                'widthunit' => ['px', '%', 'vw'], 'mediawidthunit' => ['px', '%', 'vw'],
                'mediaheightunit' => ['px', '%', 'vh']] as $key => $values) {
            if (!is_string($result[$key]) || !in_array($result[$key], $values, true)) {
                throw new \invalid_parameter_exception('Invalid Modalview theme option');
            }
        }
        if (!is_int($result['padding']) || $result['padding'] < 0 || $result['padding'] > 64) {
            throw new \invalid_parameter_exception('Invalid Modalview content padding');
        }
        if (!is_int($result['borderwidth']) || $result['borderwidth'] < 0 || $result['borderwidth'] > 12
                || !is_int($result['outlinewidth']) || $result['outlinewidth'] < 1 || $result['outlinewidth'] > 12
                || !is_int($result['titlefontsize']) || ($result['titlefontsize'] !== 0
                    && ($result['titlefontsize'] < 10 || $result['titlefontsize'] > 48))) {
            throw new \invalid_parameter_exception('Invalid Modalview border or title dimension');
        }
        foreach (['height'=>2000, 'width'=>3840] as $axis => $maximum) {
            $pixels = $result[$axis . 'unit'] === 'px';
            $value = $result['custom' . $axis];
            if (!is_int($value) || $value < ($pixels ? 200 : 10) || $value > ($pixels ? $maximum : 100)) {
                throw new \invalid_parameter_exception('Invalid Modalview custom dimension');
            }
        }
        foreach (['width' => 3840, 'height' => 2000] as $axis => $maximum) {
            $pixels = $result['media' . $axis . 'unit'] === 'px';
            $value = $result['media' . $axis];
            if (!is_int($value) || $value < ($pixels ? 100 : 10) || $value > ($pixels ? $maximum : 100)) {
                throw new \invalid_parameter_exception('Invalid Modalview media limit');
            }
        }
        foreach (['background', 'headerbackground', 'bordercolour', 'outlinecolour'] as $key) {
            if (!is_string($result[$key])) {
                throw new \invalid_parameter_exception('Invalid Modalview theme colour');
            }
            $result[$key] = colour::normalise($result[$key]);
        }
        $result['foreground'] = self::contrast($result['background']);
        $result['headerforeground'] = self::contrast($result['headerbackground']);
        return $result;
    }

    /** Choose the higher contrast of black and white, including the native close icon. */
    public static function contrast(string $colour): string {
        $channels = array_map(static function(string $hex): float {
            $v = hexdec($hex) / 255;
            return $v <= 0.04045 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
        }, str_split(substr($colour, 1), 2));
        $luminance = $channels[0] * 0.2126 + $channels[1] * 0.7152 + $channels[2] * 0.0722;
        return ($luminance + 0.05) / 0.05 >= 1.05 / ($luminance + 0.05) ? '#000000' : '#ffffff';
    }

    /** Authorise at the storage boundary too, including calls outside the form. */
    public static function require_manage(int $courseid): void {
        if ($courseid) {
            require_capability('local/modalview:manage', \context_course::instance($courseid));
            require_capability('local/modalview:managethemes', \context_course::instance($courseid));
        } else {
            require_capability('moodle/site:config', \context_system::instance());
        }
    }

    public static function save(string $key, string $name, array $options, string $revision, int $courseid = 0): string {
        global $DB;
        self::require_manage($courseid);
        $lock = \core\lock\lock_config::get_lock_factory('local_modalview')->get_lock('themes-' . $courseid, 5);
        if (!$lock) {
            throw new \moodle_exception('themeconflict', 'local_modalview');
        }
        try {
            $catalog = self::catalog($courseid);
            if (!hash_equals(self::revision($courseid), $revision)) {
                throw new \moodle_exception('themeconflict', 'local_modalview');
            }
            $name = trim($name);
            if ($name === '' || \core_text::strlen($name) > 100) {
                throw new \invalid_parameter_exception('Invalid Modalview theme name');
            }
            if ($key !== '' && !isset($catalog[$key])) {
                throw new \invalid_parameter_exception('Unknown editable Modalview theme');
            }
            foreach (self::choices(false, $courseid) as $existingkey => $unused) {
                $existingname = self::name($existingkey, $courseid);
                if ($existingkey !== $key && \core_text::strtolower($existingname) === \core_text::strtolower($name)) {
                    throw new \moodle_exception('themenameused', 'local_modalview');
                }
            }
            if ($courseid) {
                $record = (object)['courseid' => $courseid, 'name' => $name,
                    'options' => json_encode(self::validate($options), JSON_THROW_ON_ERROR)];
                if ($key !== '') {
                    $record->id = (int)substr($key, 7);
                    $DB->update_record(self::TABLE, $record);
                } else {
                    $key = 'course_' . $DB->insert_record(self::TABLE, $record);
                }
                self::invalidate_course($courseid);
                return $key;
            }
            $key = $key ?: 'theme_' . bin2hex(random_bytes(12));
            $catalog[$key] = ['name' => $name, 'options' => self::validate($options)];
            set_config('themes', json_encode($catalog, JSON_THROW_ON_ERROR), 'local_modalview');
            return $key;
        } finally {
            $lock->release();
        }
    }

    public static function usage(string $key, int $courseid = 0): int {
        global $DB;
        $base = json_decode(get_config('local_modalview', 'presentation') ?: '{}', true);
        $count = !$courseid && ($base['profile'] ?? '') === $key ? 1 : 0;
        $rows = $DB->get_recordset(repository::TABLE, $courseid ? ['courseid' => $courseid] : null, '', 'id,presentation');
        foreach ($rows as $row) {
            $options = json_decode($row->presentation, true);
            $count += ($options['profile'] ?? '') === $key ? 1 : 0;
        }
        $rows->close();
        return $count;
    }

    public static function delete(string $key, string $revision, int $courseid = 0): void {
        global $DB;
        self::require_manage($courseid);
        $lock = \core\lock\lock_config::get_lock_factory('local_modalview')->get_lock('themes-' . $courseid, 5);
        if (!$lock) {
            throw new \moodle_exception('themeconflict', 'local_modalview');
        }
        try {
            if (!hash_equals(self::revision($courseid), $revision)) {
                throw new \moodle_exception('themeconflict', 'local_modalview');
            }
            $catalog = self::catalog($courseid);
            if (!isset($catalog[$key]) || self::usage($key, $courseid)) {
                throw new \moodle_exception('themeinuse', 'local_modalview');
            }
            if ($courseid) {
                $DB->delete_records(self::TABLE, ['id' => (int)substr($key, 7), 'courseid' => $courseid]);
                self::invalidate_course($courseid);
                return;
            }
            unset($catalog[$key]);
            set_config('themes', json_encode($catalog, JSON_THROW_ON_ERROR), 'local_modalview');
        } finally {
            $lock->release();
        }
    }

    /** Promote legacy inline overrides to shared themes, retaining their effective appearance. */
    public static function migrate(): void {
        global $DB;
        $base = json_decode(get_config('local_modalview', 'presentation') ?: '{}', true);
        $records = $DB->get_records(repository::TABLE);
        $rules = [];
        foreach ($records as $row) {
            $rules[$row->courseid . ':' . $row->modname . ':' . $row->cmid] =
                json_decode($row->presentation, true, 16, JSON_THROW_ON_ERROR);
        }
        $catalog = self::catalog();
        $legacy = static function(array $layers): array {
            $effective = presentation::DEFAULTS;
            foreach ($layers as $layer) {
                $input = presentation::clean($layer['presentation'] ?? []);
                $profile = $input['profile'] ?? 'inherit';
                if (in_array($profile, ['compact', 'information'], true)) {
                    $effective = presentation::DEFAULTS;
                    if ($profile === 'information') {
                        $effective['description'] = 'show';
                        $effective['spacing'] = 'comfortable';
                    }
                } else if ($profile === 'site' || str_starts_with($profile, 'theme_')) {
                    $effective = self::options($profile);
                }
                if (($input['size'] ?? '') === 'maximised' && !isset($input['initialstate'])) {
                    $input['initialstate'] = 'maximised';
                }
                unset($input['profile']);
                $effective = array_replace($effective, $input);
                $effective['padding'] = $effective['spacing'] === 'compact' ? 12 : 24;
            }
            return $effective;
        };
        $promote = static function(array $input, array $effective) use (&$catalog): array {
            if (($input['profile'] ?? '') !== 'custom' && !array_diff(array_keys($input), ['profile'])) {
                return $input;
            }
            $effective = self::validate($effective);
            foreach ($catalog as $key => $theme) {
                if ($theme['options'] === $effective) {
                    return ['profile' => $key];
                }
            }
            $key = 'theme_' . substr(hash('sha256', json_encode($effective)), 0, 24);
            $catalog[$key] = ['name' => get_string('themeimported', 'local_modalview', count($catalog) + 1),
                'options' => $effective];
            return ['profile' => $key];
        };
        $transaction = $DB->start_delegated_transaction();
        foreach ($records as $row) {
            $type = $row->modname;
            if ($row->cmid) {
                $cm = get_coursemodule_from_id(null, $row->cmid, $row->courseid);
                $type = $cm ? $cm->modname : '';
            }
            $layers = ['website' => ['presentation' => $base]];
            if ($row->courseid) {
                $layers['websitetype'] = ['presentation' => $rules['0:' . $type . ':0'] ?? []];
                if ($row->modname !== '' || $row->cmid) {
                    $layers['course'] = ['presentation' => $rules[$row->courseid . '::0'] ?? []];
                }
                if ($row->cmid) {
                    $layers['coursetype'] = ['presentation' => $rules[$row->courseid . ':' . $type . ':0'] ?? []];
                }
            }
            $input = json_decode($row->presentation, true, 16, JSON_THROW_ON_ERROR);
            $layers['activity'] = ['presentation' => $input];
            $options = $promote($input, $legacy($layers));
            if ($options !== $input) {
                $DB->set_field(repository::TABLE, 'presentation', json_encode($options, JSON_THROW_ON_ERROR), ['id' => $row->id]);
            }
        }
        $newbase = $promote($base, $legacy([['presentation' => $base]]));
        set_config('themes', json_encode($catalog, JSON_THROW_ON_ERROR), 'local_modalview');
        if ($newbase !== $base) {
            set_config('presentation', json_encode($newbase, JSON_THROW_ON_ERROR), 'local_modalview');
        }
        $transaction->allow_commit();
    }
}
