<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Detect the optional ViMP layout contract without executing provider code.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

final class vimp_compatibility {
    /** The activity and the editor wrapper are independent optional integrations. */
    public static function probe(string $component): array {
        $files = self::files($component);
        [$type, $name] = explode('_', $component, 2);
        $directory = \core_component::get_plugin_directory($type, $name);
        $installed = $directory && get_config($component, 'version');
        $sources = [];
        if ($installed) {
            foreach ($files as $file) {
                $path = $directory . '/' . $file;
                // Only fixed paths inside the installed plugin; no request input or provider requests.
                if (!is_readable($path) || !is_file($path) || filesize($path) > 524288) {
                    return ['installed' => true, 'adapted' => false];
                }
                $source = @file_get_contents($path, false, null, 0, 524289);
                if ($source === false || strlen($source) > 524288) {
                    return ['installed' => true, 'adapted' => false];
                }
                $sources[$file] = $source;
            }
        }
        return ['installed' => (bool)$installed, 'adapted' => $installed && self::has_contract($component, $sources)];
    }

    private static function files(string $component): array {
        return match ($component) {
            'mod_vimp' => ['view.php'],
            'tiny_vimp' => ['embedcode.php', 'classes/util/modal_media.php'],
            default => throw new \invalid_parameter_exception('Not a ViMP integration'),
        };
    }

    /**
     * Recognise the existing wrapper contract, including forks without a new version declaration.
     * Comments are ignored. Runtime player checks remain necessary for each rendered medium.
     */
    public static function has_contract(string $component, array $sources): bool {
        $tokens = [];
        foreach (self::files($component) as $file) {
            if (!isset($sources[$file]) || !function_exists('token_get_all')) {
                return false;
            }
            try {
                $parsed = token_get_all($sources[$file], TOKEN_PARSE);
            } catch (\ParseError $exception) {
                return false;
            }
            $tokens[$file] = array_values(array_filter($parsed, static fn($token) =>
                !is_array($token) || !in_array($token[0], [T_COMMENT, T_DOC_COMMENT, T_WHITESPACE], true)));
        }
        $wrapper = $tokens[$component === 'mod_vimp' ? 'view.php' : 'classes/util/modal_media.php'];
        $literals = array_map(static fn($token) => substr($token[1], 1, -1), array_filter($wrapper,
            static fn($token) => is_array($token) && $token[0] === T_CONSTANT_ENCAPSED_STRING));
        foreach (['data-vimp-player', 'data-vimp-native-ratio', 'data-vimp-fallback-ratio'] as $attribute) {
            if (!in_array($attribute, $literals, true)) {
                return false;
            }
        }
        if ($component === 'mod_vimp') {
            return in_array('data-vimp-heading', $literals, true);
        }
        foreach (['decorate', 'fallback'] as $method) {
            $called = false;
            foreach ($tokens['embedcode.php'] as $index => $token) {
                if (is_array($token) && $token[0] === T_NAME_FULLY_QUALIFIED
                        && $token[1] === '\\tiny_vimp\\util\\modal_media'
                        && ($tokens['embedcode.php'][$index + 1][0] ?? null) === T_DOUBLE_COLON
                        && ($tokens['embedcode.php'][$index + 2][1] ?? null) === $method
                        && ($tokens['embedcode.php'][$index + 3] ?? null) === '(') {
                    $called = true;
                }
            }
            $declared = false;
            foreach ($wrapper as $index => $token) {
                if (is_array($token) && $token[0] === T_FUNCTION && ($wrapper[$index + 1][1] ?? null) === $method) {
                    $declared = true;
                }
            }
            if (!$called || !$declared) {
                return false;
            }
        }
        return true;
    }
}
