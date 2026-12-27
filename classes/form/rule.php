<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Shared native preference region.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\form;
defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->libdir . '/formslib.php');

/** Used by site/course rules and, through add_fields, by every native activity form. */
final class rule extends \moodleform {
    public static function modes(bool $inherit = true): array {
        $options = [];
        foreach (array_merge($inherit ? ['inherit'] : [], ['page', 'modal']) as $value) {
            $options[$value] = get_string('mode_' . $value, 'local_modalview');
        }
        return $options;
    }

    public static function add_fields(\MoodleQuickForm $mform, string $prefix, bool $inherit = true, int $courseid = 0,
            ?array $inherited = null): void {
        $c = 'local_modalview';
        $defaultscope = $prefix === 'mv_';
        $opening = $inherit ? ($defaultscope ? 'scopedefaultopening' : 'opening') : 'defaultopening';
        $region = $prefix === 'local_modalview_' ? 'activityopeningregion' : 'openingregion';
        $mform->addElement('header', $prefix . 'header', get_string($defaultscope ? 'defaultbehaviour' : $region, $c));
        $mform->addElement('select', $prefix . 'mode', get_string($opening, $c), self::modes($inherit));
        $mform->addHelpButton($prefix . 'mode', $opening, $c);
        $mform->setDefault($prefix . 'mode', $inherit ? 'inherit' : 'page');
        if ($inherit && $inherited !== null) {
            $hintid = $prefix . 'inheritedmode_hint';
            $hint = get_string('inheritedopening', $c, (object)[
                'mode' => get_string('mode_' . $inherited['mode'], $c),
                'source' => get_string('source_' . $inherited['source'], $c),
            ]);
            $mform->addElement('static', $prefix . 'inheritedmode', '',
                \html_writer::span($hint, 'small', ['id' => $hintid]));
            $mform->getElement($prefix . 'mode')->updateAttributes(['aria-describedby' => $hintid]);
        }
        if ($defaultscope) {
            $mform->addElement('header', $prefix . 'appearanceheader', get_string('help_appearance', $c));
        }
        $profiles = \local_modalview\local\themes::choices($inherit, $courseid);
        $mform->addElement('select', $prefix . 'profile', get_string('profile', $c), $profiles);
        $mform->addHelpButton($prefix . 'profile', 'profile', $c);
        $mform->setDefault($prefix . 'profile', $inherit ? 'inherit' : 'compact');
        if ($prefix === 'local_modalview_') {
            $mform->addElement('select', $prefix . 'mediafallback', get_string('mediafallback', $c), [
                'inherit' => get_string('mediafallback_embed', $c), '16:9' => '16:9', '4:3' => '4:3',
                '1:1' => '1:1', '9:16' => '9:16', 'custom' => get_string('activitycustomcolours', $c),
            ]);
            $mform->setDefault($prefix . 'mediafallback', 'inherit');
            $mform->addHelpButton($prefix . 'mediafallback', 'mediafallback', $c);
            $mform->addElement('text', $prefix . 'mediafallbackcustom', get_string('mediafallbackcustom', $c),
                ['size' => 12, 'maxlength' => 9, 'placeholder' => '16:9']);
            $mform->setType($prefix . 'mediafallbackcustom', PARAM_RAW_TRIMMED);
            $mform->setDefault($prefix . 'mediafallbackcustom', '16:9');
            $mform->hideIf($prefix . 'mediafallbackcustom', $prefix . 'mediafallback', 'neq', 'custom');
            $mform->addHelpButton($prefix . 'mediafallbackcustom', 'mediafallbackcustom', $c);
            $mform->addElement('select', $prefix . 'initialstate', get_string('display_initialstate', $c), [
                'inherit' => get_string('activityusetheme', $c),
                'normal' => get_string('initialstate_normal', $c),
                'maximised' => get_string('initialstate_maximised', $c),
            ]);
            $mform->setDefault($prefix . 'initialstate', 'inherit');
            $mform->addHelpButton($prefix . 'initialstate', 'activityinitialstate', $c);
            $mform->addElement('select', $prefix . 'colours', get_string('activitycolours', $c), [
                'inherit' => get_string('activityusetheme', $c), 'custom' => get_string('activitycustomcolours', $c),
            ]);
            $mform->setDefault($prefix . 'colours', 'inherit');
            $mform->addHelpButton($prefix . 'colours', 'activitycolours', $c);
            foreach (['background', 'headerbackground'] as $key) {
                $mform->addElement('text', $prefix . $key, get_string('theme' . $key, $c),
                    ['size' => 28, 'maxlength' => 120, 'data-colour-input' => '1',
                        'data-colour-preferred-format' => 'oklch', 'data-colour-fallback' => '#ffffff']);
                $mform->setType($prefix . $key, PARAM_RAW_TRIMMED);
                $mform->setDefault($prefix . $key, '#ffffff');
                $mform->hideIf($prefix . $key, $prefix . 'colours', 'neq', 'custom');
                $mform->addHelpButton($prefix . $key, 'theme' . $key, $c);
            }
        }
    }

    public static function values(\stdClass $data, string $prefix, int $courseid = 0): array {
        $options = ['profile' => (string)($data->{$prefix . 'profile'} ?? 'inherit')];
        if (!array_key_exists($options['profile'], \local_modalview\local\themes::choices(true, $courseid))) {
            throw new \invalid_parameter_exception('Unknown Modalview theme');
        }
        if ($prefix === 'local_modalview_') {
            $options['activity'] = ['initialstate' => (string)($data->{$prefix . 'initialstate'} ?? 'inherit')];
            $fallback = (string)($data->{$prefix . 'mediafallback'} ?? 'inherit');
            $options['activity']['mediafallback'] = $fallback === 'custom'
                ? (string)($data->{$prefix . 'mediafallbackcustom'} ?? '') : $fallback;
            $colours = $data->{$prefix . 'colours'} ?? 'inherit';
            if (!in_array($colours, ['inherit', 'custom'], true)) {
                throw new \invalid_parameter_exception('Invalid Modalview activity colour mode');
            }
            if ($colours === 'custom') {
                foreach (['background', 'headerbackground'] as $key) {
                    $options['activity']['colours'][$key] = (string)($data->{$prefix . $key} ?? '');
                }
            }
        }
        return \local_modalview\local\presentation::clean($options);
    }

    public static function defaults(array $rule, string $prefix): array {
        $data = [$prefix . 'mode' => $rule['mode']];
        foreach (['profile'] as $key) {
            $data[$prefix . $key] = $rule['presentation'][$key] ?? 'inherit';
        }
        if ($prefix === 'local_modalview_') {
            $activity = $rule['presentation']['activity'] ?? [];
            $ratio = $activity['mediafallback'] ?? 'inherit';
            $data[$prefix . 'mediafallback'] = in_array($ratio, ['inherit', '16:9', '4:3', '1:1', '9:16'], true)
                ? $ratio : 'custom';
            $data[$prefix . 'mediafallbackcustom'] = $ratio === 'inherit' ? '16:9' : $ratio;
            $data[$prefix . 'initialstate'] = $activity['initialstate'] ?? 'inherit';
            $data[$prefix . 'colours'] = isset($activity['colours']) ? 'custom' : 'inherit';
            foreach (['background', 'headerbackground'] as $key) {
                $data[$prefix . $key] = $activity['colours'][$key] ?? '#ffffff';
            }
        }
        return $data;
    }

    /** Report active custom errors at their actual native fields before the activity is persisted. */
    public static function activity_errors(\stdClass $data, string $prefix): array {
        $errors = [];
        $fallback = $data->{$prefix . 'mediafallback'} ?? 'inherit';
        if (!in_array($fallback, ['inherit', '16:9', '4:3', '1:1', '9:16', 'custom'], true)) {
            $errors[$prefix . 'mediafallback'] = get_string('mediafallbackinvalid', 'local_modalview');
        } else {
            try {
                \local_modalview\local\presentation::activity(['mediafallback' => $fallback === 'custom'
                    ? (string)($data->{$prefix . 'mediafallbackcustom'} ?? '') : $fallback]);
            } catch (\invalid_parameter_exception $exception) {
                $errors[$prefix . 'mediafallbackcustom'] = get_string('mediafallbackinvalid', 'local_modalview');
            }
        }
        if (!in_array($data->{$prefix . 'initialstate'} ?? 'inherit', ['inherit', 'normal', 'maximised'], true)) {
            $errors[$prefix . 'initialstate'] = get_string('invaliddata', 'error');
        }
        $mode = $data->{$prefix . 'colours'} ?? 'inherit';
        if (!in_array($mode, ['inherit', 'custom'], true)) {
            $errors[$prefix . 'colours'] = get_string('invaliddata', 'error');
        } else if ($mode === 'custom') {
            foreach (['background', 'headerbackground'] as $key) {
                try {
                    \local_modalview\local\colour::normalise((string)($data->{$prefix . $key} ?? ''));
                } catch (\invalid_parameter_exception $exception) {
                    $errors[$prefix . $key] = get_string('themeinvalid', 'local_modalview');
                }
            }
        }
        return $errors;
    }

    protected function definition(): void {
        $mform = $this->_form;
        foreach (['courseid', 'modname'] as $key) {
            $mform->addElement('hidden', $key, $this->_customdata[$key]);
            $mform->setType($key, $key === 'courseid' ? PARAM_INT : PARAM_PLUGIN);
        }
        if ($this->_customdata['sitebase']) {
            $mform->addElement('header', 'operation', get_string('operation', 'local_modalview'));
            $mform->addElement('advcheckbox', 'enabled', get_string('enabled', 'local_modalview'));
            $mform->addHelpButton('enabled', 'enabled', 'local_modalview');
        }
        $courseid = (int)$this->_customdata['courseid'];
        $inherited = $this->_customdata['sitebase'] ? null
            : \local_modalview\local\policy::inherited_rule($courseid, $this->_customdata['modname']);
        self::add_fields($mform, 'mv_', !$this->_customdata['sitebase'], $courseid, $inherited);
        if ($this->_customdata['sitebase'] || ($this->_customdata['courseid'] && $this->_customdata['modname'] === '')) {
            $mform->addElement('header', 'indicatorheader', get_string('indicatorregion', 'local_modalview'));
            foreach (\local_modalview\local\indicators::KEYS as $key) {
                $name = 'indicator_' . $key;
                $label = get_string($key . 'indicators', 'local_modalview');
                if ($this->_customdata['sitebase']) {
                    $mform->addElement('advcheckbox', $name, $label);
                } else {
                    $mform->addElement('select', $name, $label, [
                        'inherit' => get_string('profile_inherit', 'local_modalview'),
                        'show' => get_string('option_show', 'local_modalview'),
                        'hide' => get_string('option_hide', 'local_modalview'),
                    ]);
                    $mform->setDefault($name, 'inherit');
                }
                $mform->addHelpButton($name, $key . 'indicators', 'local_modalview');
            }
        }
        $this->add_action_buttons(true, get_string('savechanges'));
    }

    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        if ($this->_customdata['courseid'] && $this->_customdata['modname'] === '') {
            foreach (\local_modalview\local\indicators::KEYS as $key) {
                if (!in_array($data['indicator_' . $key] ?? 'inherit', ['inherit', 'show', 'hide'], true)) {
                    $errors['indicator_' . $key] = get_string('invaliddata', 'error');
                }
            }
        }
        if (!in_array($data['mv_mode'], array_keys(self::modes(!$this->_customdata['sitebase'])), true)) {
            $errors['mv_mode'] = get_string('invaliddata', 'error');
        }
        try {
            self::values((object)$data, 'mv_', (int)$this->_customdata['courseid']);
        } catch (\invalid_parameter_exception $exception) {
            $errors['mv_profile'] = get_string('invaliddata', 'error');
        }
        return $errors;
    }
}
