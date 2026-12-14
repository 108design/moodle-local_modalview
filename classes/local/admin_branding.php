<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Product identity on native administration surfaces, following the shared 108design pattern.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;

defined('MOODLE_INTERNAL') || die();

/** Keep each icon relative to its native heading or link size. */
final class admin_branding {
    public static function head(\core\hook\output\before_standard_head_html_generation $hook): void {
        global $CFG, $PAGE;
        if (CLI_SCRIPT || during_initial_install() || !isloggedin() || isguestuser()
                || (int)$PAGE->context->contextlevel !== CONTEXT_SYSTEM
                || !has_capability('moodle/site:config', \context_system::instance())) {
            return;
        }
        $path = $PAGE->url->get_path();
        $native = static fn(string $route): string => (new \moodle_url($route))->get_path();
        $image = json_encode($hook->renderer->image_url('adminbrand', 'local_modalview')->out(false),
            JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        $css = '';
        if ($path === $native('/local/modalview/index.php')) {
            $css = self::icon_css('#page-header h1::before', $image);
            $css .= '@media (max-width:575.98px) {'
                . '#page-header .d-flex:has(> .header-actions-container){flex-wrap:wrap;row-gap:.5rem;}'
                . '#page-header .d-flex:has(> .header-actions-container) > :is(.me-auto,.mr-auto){flex:1 0 100%;}'
                . '#page-header .header-actions-container{order:-1;flex:0 0 100%;display:flex;justify-content:flex-end;}'
                . '}';
        } else if ($path === $native('/' . $CFG->admin . '/plugins.php')) {
            $row = 'body#page-admin-plugins tr.name-local_modalview .pluginname .displayname';
            $css = $row . ' > img.icon{display:none;}' . self::icon_css($row . '::before', $image);
        } else if ($path === $native('/' . $CFG->admin . '/index.php')) {
            $row = 'body#page-admin-index #plugins-check tr.name-local_modalview td.displayname';
            $css = $row . ' > img.pluginicon{display:none;}' . self::icon_css($row . ' > .pluginname::before', $image);
        } else if (in_array($path, [$native('/' . $CFG->admin . '/search.php'),
                $native('/' . $CFG->admin . '/category.php')], true)) {
            $link = json_encode((new \moodle_url('/local/modalview/index.php'))->out(false),
                JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            // Native category pages use a category-specific page ID, e.g. page-admin-setting-localplugins.
            // This branch is already restricted to the two authorised administration paths.
            $css = self::icon_css('#region-main a[href=' . $link . ']::before', $image);
        }
        if ($css !== '') {
            $hook->add_html(\html_writer::tag('style', $css, ['id' => 'local_modalview-admin-branding']));
        }
    }

    private static function icon_css(string $selector, string $image): string {
        return $selector . '{content:"";display:inline-block;width:1em;height:1em;'
            . 'margin-inline-end:.35em;vertical-align:-.125em;background:url(' . $image . ') center/contain no-repeat;}';
    }
}
