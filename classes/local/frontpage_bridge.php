<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Optional native Frontpage adapter.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

/** Keep actual course surfaces and closed embedded profiles outside modal targets. */
final class frontpage_bridge {
    public const VERSION = 1;

    public static function exclusion(\cm_info $cm): string {
        try {
            return self::target_exclusion($cm);
        } catch (\moodle_exception | \JsonException $exception) {
            // An orphaned/unpublished optional FP target must not break its containing course.
            return 'unavailable';
        }
    }

    private static function target_exclusion(\cm_info $cm): string {
        global $CFG, $DB;
        if ($cm->modname !== 'frontpage') {
            return '';
        }
        require_once($CFG->dirroot . '/course/lib.php');
        $format = course_get_format((int)$cm->course);
        if ($format->get_format() === 'frontpage') {
            $options = $format->get_format_options();
            $selected = (int)($options['frontpagecmid'] ?? 0);
            $source = $selected ? $DB->get_record('course_modules',
                ['id' => $selected, 'course' => $cm->course], 'id,module,deletioninprogress', IGNORE_MISSING) : null;
            $fpmodule = (int)$DB->get_field('modules', 'id', ['name' => 'frontpage']);
            if (!$source || (int)$source->module !== $fpmodule || $source->deletioninprogress
                    || $selected === (int)$cm->id) {
                return 'frontpagecourse';
            }
        }
        $instance = $DB->get_record('frontpage', ['id' => $cm->instance], '*', IGNORE_MISSING);
        if (!$instance || !empty($instance->embedincourse)) {
            return 'frontpageembedded';
        }
        $repositoryclass = '\\local_frontpage\\local\\persistence\\page_repository';
        // Verify the exact public reader identity, never an editor/draft bypass.
        if (!class_exists($repositoryclass)) {
            return 'frontpageadapter';
        }
        $repo = new $repositoryclass($DB);
        $page = $repo->get_page((int)$instance->pageid);
        if (($page->ownercomponent ?? '') !== 'mod_frontpage'
                || (int)$page->ownerinstanceid !== (int)$cm->instance
                || (int)\local_frontpage\local\page_access::context_for_page($page)->instanceid !== (int)$cm->id
                || !\local_frontpage\local\page_access::can_view_published($page)) {
            return 'unavailable';
        }
        return '';
    }

    /** Discover only a real FP reader host, retaining its native publication checks. */
    public static function host_origin(\moodle_page $page): int {
        if ($page->cm && $page->cm->modname === 'frontpage') {
            return (int)$page->cm->id;
        }
        if ($page->url->get_path() === (new \moodle_url('/course/view.php'))->get_path()
                && $page->course->id > SITEID) {
            $format = course_get_format($page->course);
            if ($format->get_format() === 'frontpage') {
                return (int)($format->get_format_options()['frontpagecmid'] ?? 0);
            }
        }
        return 0;
    }

    /** Validate origin membership using FP's published document and native activity-reference policy. */
    public static function validate_origin(int $originid, \cm_info $target): bool {
        if (!$originid) {
            return true;
        }
        if (!class_exists('\\local_frontpage\\local\\activity_navigation')) {
            return false;
        }
        return \local_frontpage\local\activity_navigation::resolve($originid, $target) !== null;
    }
}
