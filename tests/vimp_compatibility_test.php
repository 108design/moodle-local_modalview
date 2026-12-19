<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Optional ViMP contract detection, independent of provider access and plugin version labels.
 * @package local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license See LICENSE.md
 */
namespace local_modalview;
use local_modalview\local\vimp_compatibility;
defined('MOODLE_INTERNAL') || die();

final class vimp_compatibility_test extends \basic_testcase {
    private function wrapper(): string {
        return "<?php ['data-vimp-player', 'data-vimp-native-ratio', 'data-vimp-fallback-ratio', 'data-vimp-heading'];"
            . 'function decorate() {} function fallback() {}';
    }

    private function endpoint(): string {
        return '<?php \\tiny_vimp\\util\\modal_media::decorate(); \\tiny_vimp\\util\\modal_media::fallback();';
    }

    public function test_activity_contract_requires_all_layout_hints(): void {
        $this->assertTrue(vimp_compatibility::has_contract('mod_vimp', ['view.php' => $this->wrapper()]));
        foreach (['data-vimp-player', 'data-vimp-native-ratio', 'data-vimp-fallback-ratio', 'data-vimp-heading'] as $hint) {
            $this->assertFalse(vimp_compatibility::has_contract('mod_vimp',
                ['view.php' => str_replace($hint, 'other', $this->wrapper())]));
        }
    }

    public function test_tiny_requires_both_the_wrapper_and_the_rendering_calls(): void {
        $sources = ['embedcode.php' => $this->endpoint(), 'classes/util/modal_media.php' => $this->wrapper()];
        $this->assertTrue(vimp_compatibility::has_contract('tiny_vimp', $sources));
        $sources['embedcode.php'] = '<?php echo "ordinary embed";';
        $this->assertFalse(vimp_compatibility::has_contract('tiny_vimp', $sources));
        $sources['embedcode.php'] = $this->endpoint();
        unset($sources['classes/util/modal_media.php']);
        $this->assertFalse(vimp_compatibility::has_contract('tiny_vimp', $sources));
    }

    public function test_comments_and_quoted_calls_do_not_declare_support(): void {
        $this->assertFalse(vimp_compatibility::has_contract('mod_vimp', ['view.php' => '<?php /* '
            . $this->wrapper() . ' */']));
        foreach (['<?php /* ' . $this->endpoint() . ' */', '<?php echo '
                . var_export(substr($this->endpoint(), 6), true) . ';'] as $source) {
            $this->assertFalse(vimp_compatibility::has_contract('tiny_vimp',
                ['embedcode.php' => $source, 'classes/util/modal_media.php' => $this->wrapper()]));
        }
    }

    public function test_unavailable_or_unknown_contracts_are_not_accepted(): void {
        $this->assertFalse(vimp_compatibility::has_contract('mod_vimp', []));
        $this->assertFalse(vimp_compatibility::has_contract('tiny_vimp', []));
        $this->assertFalse(vimp_compatibility::has_contract('mod_vimp', ['view.php' => '<?php broken!']));
        $this->expectException(\invalid_parameter_exception::class);
        vimp_compatibility::has_contract('mod_other', []);
    }
}
