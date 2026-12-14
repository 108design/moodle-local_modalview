<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Central administrator-owned modal theme editor.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\form;
defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once($CFG->libdir . '/formslib.php');

final class theme extends \moodleform {
    protected function definition(): void {
        $mform = $this->_form;
        $c = 'local_modalview';
        $mform->addElement('hidden', 'revision', \local_modalview\local\themes::revision((int)($this->_customdata['courseid'] ?? 0)));
        $mform->setType('revision', PARAM_ALPHANUM);
        $mform->addElement('header', 'identity', get_string('themeidentity', $c));
        $mform->addElement('text', 'name', get_string('name'), ['maxlength' => 100, 'size' => 40]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', get_string('required'), 'required');
        $mform->addElement('header', 'appearance', get_string('help_appearance', $c));
        $mform->addElement('select', 'chrome', get_string('themechrome', $c), [
            'header' => get_string('chrome_header', $c), 'overlay' => get_string('chrome_overlay', $c),
            'toolbar' => get_string('chrome_toolbar', $c),
        ]);
        $mform->addHelpButton('chrome', 'themechrome', $c);
        $mform->addElement('select', 'initialstate', get_string('display_initialstate', $c), [
            'normal' => get_string('initialstate_normal', $c),
            'maximised' => get_string('initialstate_maximised', $c),
        ]);
        $mform->addHelpButton('initialstate', 'display_initialstate', $c);
        foreach (\local_modalview\local\presentation::VALUES as $key => $values) {
            if (in_array($key, ['spacing', 'border', 'outline', 'sizing', 'mediaratio', 'initialstate',
                    'scormtoc', 'scormnavigation', 'scormheader', 'scormentry'], true)) {
                continue;
            }
            $options = [];
            foreach ($values as $value) {
                if ($key === 'size' && $value === 'maximised') { continue; }
                $prefix = in_array($key, ['height', 'position', 'titleweight'], true) ? $key . '_' : 'option_';
                $options[$value] = get_string($prefix . $value, $c);
            }
            $mform->addElement('select', $key, get_string('display_' . $key, $c), $options);
            $mform->addHelpButton($key, 'display_' . $key, $c);
            if ($key === 'title') {
                $mform->addElement('text', 'titlefontsize', get_string('titlefontsize', $c),
                    ['size' => 6, 'inputmode' => 'numeric', 'placeholder' => get_string('titleweight_site', $c)]);
                $mform->setType('titlefontsize', PARAM_RAW_TRIMMED);
                $mform->addHelpButton('titlefontsize', 'titlefontsize', $c);
            }
            if (in_array($key, ['size', 'height'], true)) {
                $this->dimension($mform, $key === 'size' ? 'width' : 'height');
            }
            if (in_array($key, ['title', 'icon'], true)) {
                $mform->hideIf($key, 'chrome', 'neq', 'header');
            }
        }
        $mform->addElement('select', 'sizing', get_string('display_sizing', $c), [
            'standard' => get_string('sizing_standard', $c), 'media' => get_string('sizing_media', $c),
        ]);
        $mform->addHelpButton('sizing', 'display_sizing', $c);
        $ratios = [];
        foreach (\local_modalview\local\presentation::VALUES['mediaratio'] as $ratio) {
            $ratios[$ratio] = $ratio === 'auto' ? get_string('mediaratio_auto', $c) : $ratio;
        }
        $mform->addElement('select', 'mediaratio', get_string('display_mediaratio', $c), $ratios);
        $mform->addHelpButton('mediaratio', 'display_mediaratio', $c);
        $mform->hideIf('mediaratio', 'sizing', 'neq', 'media');
        foreach (['width' => ['px', '%', 'vw'], 'height' => ['px', '%', 'vh']] as $axis => $units) {
            $number = $mform->createElement('text', 'media' . $axis, '', ['size' => 6, 'inputmode' => 'numeric',
                'aria-label' => get_string('media' . $axis, $c)]);
            $unit = $mform->createElement('select', 'media' . $axis . 'unit', '', array_combine($units, $units),
                ['aria-label' => get_string('theme' . $axis . 'unit', $c)]);
            $mform->addGroup([$number, $unit], 'media' . $axis . 'value', get_string('media' . $axis, $c), ' ', false);
            $mform->setType('media' . $axis, PARAM_RAW_TRIMMED);
            $mform->addHelpButton('media' . $axis . 'value', 'media' . $axis, $c);
            $mform->hideIf('media' . $axis . 'value', 'sizing', 'neq', 'media');
        }
        foreach (['size', 'height', 'widthvalue', 'heightvalue'] as $field) {
            $mform->hideIf($field, 'sizing', 'eq', 'media');
        }
        $mform->addElement('text', 'padding', get_string('themepadding', $c), ['size' => 6, 'inputmode' => 'numeric']);
        $mform->setType('padding', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('padding', 'themepadding', $c);
        foreach (['titlefontsize', 'titleweight'] as $field) {
            $mform->hideIf($field, 'title', 'eq', 'hide');
            $mform->hideIf($field, 'chrome', 'neq', 'header');
        }
        $mform->addElement('header', 'scorm', get_string('help_scorm', $c));
        $mform->addElement('static', 'scormhelp', '', \local_modalview\local\help::icon('scorm'));
        $mform->addElement('select', 'scormentry', get_string('display_scormentry', $c), [
            'native' => get_string('scorm_native', $c), 'direct' => get_string('scorm_direct', $c),
        ]);
        $mform->addHelpButton('scormentry', 'display_scormentry', $c);
        foreach (['scormheader', 'scormtoc', 'scormnavigation'] as $key) {
            $mform->addElement('select', $key, get_string('display_' . $key, $c), [
                'native' => get_string('scorm_native', $c), 'hide' => get_string('option_hide', $c),
            ]);
            $mform->addHelpButton($key, 'display_' . $key, $c);
        }
        $mform->addElement('header', 'frame', get_string('themeframe', $c));
        $mform->addElement('select', 'outline', get_string('display_outline', $c), [
            'site' => get_string('border_site', $c), 'custom' => get_string('outline_custom', $c),
        ]);
        $mform->addHelpButton('outline', 'display_outline', $c);
        $mform->addElement('text', 'outlinewidth', get_string('outlinewidth', $c), ['size' => 6, 'inputmode' => 'numeric']);
        $mform->setType('outlinewidth', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('outlinewidth', 'outlinewidth', $c);
        $mform->addElement('text', 'outlinecolour', get_string('outlinecolour', $c), ['size' => 28, 'maxlength' => 120,
            'data-colour-input' => '1', 'data-colour-preferred-format' => 'oklch']);
        $mform->setType('outlinecolour', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('outlinecolour', 'outlinecolour', $c);
        foreach (['outlinewidth', 'outlinecolour'] as $field) {
            $mform->hideIf($field, 'outline', 'neq', 'custom');
        }
        $mform->addElement('select', 'border', get_string('display_border', $c), [
            'site' => get_string('border_site', $c), 'none' => get_string('border_none', $c),
            'custom' => get_string('border_custom', $c),
        ]);
        $mform->addHelpButton('border', 'display_border', $c);
        $mform->addElement('text', 'borderwidth', get_string('borderwidth', $c), ['size' => 6, 'inputmode' => 'numeric']);
        $mform->setType('borderwidth', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('borderwidth', 'borderwidth', $c);
        $mform->addElement('text', 'bordercolour', get_string('bordercolour', $c), ['size' => 28, 'maxlength' => 120,
            'data-colour-input' => '1', 'data-colour-preferred-format' => 'oklch']);
        $mform->setType('bordercolour', PARAM_RAW_TRIMMED);
        $mform->addHelpButton('bordercolour', 'bordercolour', $c);
        foreach (['borderwidth', 'bordercolour'] as $field) {
            $mform->hideIf($field, 'border', 'neq', 'custom');
        }
        $mform->addElement('header', 'colours', get_string('themecolours', $c));
        $mform->addElement('select', 'surface', get_string('themesurface', $c), [
            'white' => get_string('surface_white', $c), 'site' => get_string('surface_site', $c),
            'colour' => get_string('surface_colour', $c),
        ]);
        $mform->addHelpButton('surface', 'themesurface', $c);
        foreach (['background', 'headerbackground'] as $key) {
            $mform->addElement('text', $key, get_string('theme' . $key, $c), ['size' => 28, 'maxlength' => 120,
                'data-colour-input' => '1', 'data-colour-preferred-format' => 'oklch']);
            $mform->setType($key, PARAM_RAW_TRIMMED);
            $mform->hideIf($key, 'surface', 'neq', 'colour');
            $mform->addHelpButton($key, 'theme' . $key, $c);
        }
        $mform->setDefaults(\local_modalview\local\presentation::DEFAULTS);
        $this->add_action_buttons(true, get_string('savechanges'));
    }

    private function dimension(\MoodleQuickForm $mform, string $axis): void {
        $c = 'local_modalview';
        $units = $axis === 'height' ? ['px', '%', 'vh'] : ['px', '%', 'vw'];
        $number = $mform->createElement('text', 'custom' . $axis, '', ['size'=>6, 'inputmode'=>'numeric',
            'aria-label'=>get_string('themecustom' . $axis, $c)]);
        $unit = $mform->createElement('select', $axis . 'unit', '', array_combine($units, $units),
            ['aria-label'=>get_string('theme' . $axis . 'unit', $c)]);
        $mform->addGroup([$number, $unit], $axis . 'value', get_string('themecustom' . $axis, $c), ' ', false);
        $mform->setType('custom' . $axis, PARAM_RAW_TRIMMED);
        $mform->addHelpButton($axis . 'value', 'themecustom' . $axis, $c);
        $mform->hideIf($axis . 'value', $axis === 'height' ? 'height' : 'size', 'neq', 'custom');
    }

    public static function options(\stdClass $data): array {
        $padding = (string)($data->padding ?? '');
        if (!preg_match('/^\d{1,2}$/D', $padding) || (int)$padding > 64) {
            throw new \invalid_parameter_exception('Invalid Modalview content padding');
        }
        $options = array_intersect_key((array)$data, \local_modalview\local\presentation::DEFAULTS);
        unset($options['foreground'], $options['headerforeground'], $options['spacing']);
        $options['padding'] = (int)$padding;
        foreach (['borderwidth' => 1, 'outlinewidth' => 4, 'titlefontsize' => 0] as $key => $default) {
            $value = (string)($data->{$key} ?? $default);
            $active = $key === 'titlefontsize' ? (($data->title ?? 'show') === 'show'
                && ($data->chrome ?? 'header') === 'header')
                : ($data->{$key === 'borderwidth' ? 'border' : 'outline'} ?? 'site') === 'custom';
            if (!$active) {
                $options[$key] = $default;
                continue;
            }
            if ($key === 'titlefontsize' && $value === '') {
                $value = '0';
            }
            if (!preg_match('/^\d{1,2}$/D', $value)) {
                throw new \invalid_parameter_exception('Invalid Modalview border or title dimension');
            }
            $options[$key] = (int)$value;
        }
        foreach (['height'=>480, 'width'=>960] as $axis => $default) {
            $value = (string)($data->{'custom' . $axis} ?? $default);
            $active = ($data->{$axis === 'height' ? 'height' : 'size'} ?? '') === 'custom'
                && ($data->sizing ?? 'standard') !== 'media';
            if (!$active) {
                $options['custom' . $axis] = $default;
                $options[$axis . 'unit'] = 'px';
                continue;
            }
            if (!preg_match('/^\d{1,4}$/D', $value)) {
                throw new \invalid_parameter_exception('Invalid Modalview custom dimension');
            }
            $options['custom' . $axis] = (int)$value;
        }
        foreach (['width' => 80, 'height' => 60] as $axis => $default) {
            $key = 'media' . $axis;
            $active = ($data->sizing ?? 'standard') === 'media';
            $value = (string)($data->{$key} ?? $default);
            if (!$active) {
                $options[$key] = $default;
                $options[$key . 'unit'] = $axis === 'width' ? 'vw' : 'vh';
            } else {
                if (!preg_match('/^\d{1,4}$/D', $value)) {
                    throw new \invalid_parameter_exception('Invalid Modalview media limit');
                }
                $options[$key] = (int)$value;
            }
        }
        if (($options['surface'] ?? '') !== 'colour') {
            foreach (['background', 'headerbackground'] as $key) {
                $options[$key] = \local_modalview\local\presentation::DEFAULTS[$key];
            }
        }
        foreach (['border', 'outline'] as $kind) {
            if (($options[$kind] ?? 'site') !== 'custom') {
                $options[$kind . 'colour'] = \local_modalview\local\presentation::DEFAULTS[$kind . 'colour'];
            }
        }
        $options['spacing'] = $options['padding'] <= 12 ? 'compact' : 'comfortable';
        return \local_modalview\local\themes::validate($options);
    }

    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        $numbers = ['padding' => [0, 64, true, 'themepadding_help'],
            'borderwidth' => [0, 12, ($data['border'] ?? 'site') === 'custom', 'borderwidth_help'],
            'outlinewidth' => [1, 12, ($data['outline'] ?? 'site') === 'custom', 'outlinewidth_help'],
            'titlefontsize' => [10, 48, ($data['title'] ?? 'show') === 'show'
                && ($data['chrome'] ?? 'header') === 'header', 'titlefontsize_help']];
        foreach (['width' => 3840, 'height' => 2000] as $axis => $max) {
            $pixels = ($data[$axis . 'unit'] ?? 'px') === 'px';
            $numbers['custom' . $axis] = [$pixels ? 200 : 10, $pixels ? $max : 100,
                ($data[$axis === 'width' ? 'size' : 'height'] ?? '') === 'custom'
                    && ($data['sizing'] ?? 'standard') !== 'media', 'themecustom' . $axis . '_help'];
            $pixels = ($data['media' . $axis . 'unit'] ?? ($axis === 'width' ? 'vw' : 'vh')) === 'px';
            $numbers['media' . $axis] = [$pixels ? 100 : 10, $pixels ? $max : 100,
                ($data['sizing'] ?? 'standard') === 'media', 'media' . $axis . '_help'];
        }
        foreach ($numbers as $key => [$min, $max, $active, $help]) {
            if (!$active) {
                continue;
            }
            $raw = (string)($data[$key] ?? '');
            $emptytitle = $key === 'titlefontsize' && in_array($raw, ['', '0'], true);
            $valid = $emptytitle || (preg_match('/^\d{1,4}$/D', $raw) && (int)$raw <= $max && (int)$raw >= $min);
            if (!$valid) {
                $group = ['customwidth' => 'widthvalue', 'customheight' => 'heightvalue',
                    'mediawidth' => 'mediawidthvalue', 'mediaheight' => 'mediaheightvalue'][$key] ?? null;
                $errors[$group ?? $key] = get_string($help, 'local_modalview');
                if ($group) {
                    // QuickForm renders group errors at the group, not at a nested input's name.
                    foreach ($this->_form->getElement($group)->getElements() as $element) {
                        if ($element->getName() === $key) {
                            $element->updateAttributes(['aria-invalid' => 'true', 'aria-describedby' => 'fgroup_id_error_' . $group]);
                        }
                    }
                }
            }
        }
        foreach (['background', 'headerbackground', 'bordercolour', 'outlinecolour'] as $key) {
            $active = str_ends_with($key, 'colour') ? ($data[str_replace('colour', '', $key)] ?? 'site') === 'custom'
                : ($data['surface'] ?? 'white') === 'colour';
            if ($active) {
                try {
                    \local_modalview\local\colour::normalise((string)($data[$key] ?? ''));
                } catch (\invalid_parameter_exception $exception) {
                    $errors[$key] = get_string('themeinvalid', 'local_modalview');
                }
            }
        }
        try {
            self::options((object)$data);
        } catch (\invalid_parameter_exception $exception) {
            if (!$errors) {
                $errors['name'] = get_string('themeinvalid', 'local_modalview');
            }
        }
        $editing = $this->_customdata['editing'];
        foreach (\local_modalview\local\themes::choices(false, (int)($this->_customdata['courseid'] ?? 0)) as $key => $name) {
            $name = \local_modalview\local\themes::name($key, (int)($this->_customdata['courseid'] ?? 0));
            if ($key !== $editing && \core_text::strtolower(trim($data['name'])) === \core_text::strtolower($name)) {
                $errors['name'] = get_string('themenameused', 'local_modalview');
            }
        }
        foreach (['identity' => ['name'], 'appearance' => ['chrome', 'initialstate', 'title', 'titlefontsize', 'titleweight', 'padding',
                'customwidth', 'customheight', 'widthvalue', 'heightvalue', 'sizing', 'mediaratio',
                'mediawidth', 'mediaheight', 'mediawidthvalue', 'mediaheightvalue'],
                'frame' => ['border', 'borderwidth', 'bordercolour', 'outline', 'outlinewidth', 'outlinecolour'],
                'colours' => ['surface', 'background', 'headerbackground']] as $region => $fields) {
            if (array_intersect($fields, array_keys($errors))) {
                $this->_form->setExpanded($region, true, true);
            }
        }
        return $errors;
    }
}
