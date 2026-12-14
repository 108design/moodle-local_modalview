<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Opaque sRGB storage adapter for the shared OKLCH-first picker.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();
final class colour {
    public static function normalise(string $value): string {
        $value = color_value::normalise_picker_value($value);
        if (str_starts_with($value, '#')) {
            return $value;
        }
        $n = '([+-]?(?:\d+(?:\.\d+)?|\.\d+))';
        if (!preg_match('/^oklch\(\s*' . $n . '(%)?\s+' . $n . '\s+' . $n
                . '(deg|grad|rad|turn)?(?:\s*\/\s*' . $n . '(%)?)?\s*\)$/D', $value, $m)) {
            throw new \invalid_parameter_exception('Invalid Modalview colour');
        }
        $light = (float)$m[1] / (!empty($m[2]) ? 100 : 1);
        $chroma = (float)$m[3];
        $hue = (float)$m[4] * match ($m[5] ?? '') {
            'grad' => .9, 'rad' => 180 / M_PI, 'turn' => 360, default => 1,
        };
        $alpha = isset($m[6]) && $m[6] !== '' ? (float)$m[6] / (!empty($m[7]) ? 100 : 1) : 1.0;
        if (!is_finite($light) || !is_finite($chroma) || !is_finite($hue)
                || $chroma < 0 || $chroma > 1 || $alpha !== 1.0) {
            throw new \invalid_parameter_exception('Modalview colours must be finite and opaque');
        }
        $light = max(0, min(1, $light));
        $a = $chroma * cos(deg2rad(fmod($hue, 360)));
        $b = $chroma * sin(deg2rad(fmod($hue, 360)));
        $l = ($light + .3963377774 * $a + .2158037573 * $b) ** 3;
        $m = ($light - .1055613458 * $a - .0638541728 * $b) ** 3;
        $s = ($light - .0894841775 * $a - 1.2914855480 * $b) ** 3;
        $rgb = [4.0767416621 * $l - 3.3077115913 * $m + .2309699292 * $s,
            -1.2684380046 * $l + 2.6097574011 * $m - .3413193965 * $s,
            -.0041960863 * $l - .7034186147 * $m + 1.7076147010 * $s];
        $hex = array_map(static function(float $v): string {
            $v = max(0, min(1, $v));
            $v = $v <= .0031308 ? 12.92 * $v : 1.055 * ($v ** (1 / 2.4)) - .055;
            return str_pad(dechex((int)round($v * 255)), 2, '0', STR_PAD_LEFT);
        }, $rgb);
        return '#' . implode('', $hex);
    }
}
