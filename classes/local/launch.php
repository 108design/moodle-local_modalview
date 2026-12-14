<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Short-lived per-frame display context.
 *
 * @package   local_modalview
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   See LICENSE.md
 */
namespace local_modalview\local;
defined('MOODLE_INTERNAL') || die();

/** Display tickets are bound to Moodle's current session and never substitute for module access. */
final class launch {
    public const TTL = 7200;

    public static function target(int $cmid, int $originid = 0): \cm_info {
        global $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        $record = get_coursemodule_from_id(null, $cmid, 0, false, MUST_EXIST);
        $course = get_course((int)$record->course);
        require_login($course, true, $record);
        $cm = get_fast_modinfo($course)->get_cm($cmid);
        if (!$cm->uservisible || !$cm->url || $cm->deletioninprogress
                || !frontpage_bridge::validate_origin($originid, $cm)) {
            throw new \required_capability_exception($cm->context, 'moodle/course:view', 'nopermissions', '');
        }
        return $cm;
    }

    public static function create(\cm_info $cm, int $originid, string $host): array {
        global $SESSION, $USER;
        $decision = policy::resolve($cm);
        if ($decision['mode'] !== 'modal') {
            throw new \moodle_exception('notmodal', 'local_modalview');
        }
        self::prune();
        if (count($SESSION->local_modalview) >= 30) {
            throw new \moodle_exception('toomanycontexts', 'local_modalview');
        }
        $token = bin2hex(random_bytes(24));
        $ticket = ['cmid' => (int)$cm->id, 'courseid' => (int)$cm->course,
            'userid' => (int)$USER->id, 'originid' => $originid, 'host' => $host,
            'expires' => time() + self::TTL];
        $SESSION->local_modalview[$token] = $ticket;
        $url = new \moodle_url($cm->url);
        if ($cm->modname === 'scorm') {
            // A native pre-header skipview redirect cannot carry our ticket. Use the native entry form instead.
            $url->params(['preventskip' => 1, 'modalviewstart' => 1]);
        }
        if ($originid && $cm->modname !== 'frontpage') {
            $url->param('fpnav', $originid);
        }
        $url->param('modalview', $token);
        return ['token' => $token, 'url' => $url->out(false), 'decision' => $decision];
    }

    public static function get(string $token): ?array {
        global $SESSION, $USER;
        self::prune();
        $ticket = $SESSION->local_modalview[$token] ?? null;
        return $ticket && (int)$ticket['userid'] === (int)$USER->id ? $ticket : null;
    }

    public static function revoke(string $token): void {
        global $SESSION;
        unset($SESSION->local_modalview[$token]);
    }

    private static function prune(): void {
        global $SESSION;
        $SESSION->local_modalview ??= [];
        foreach ($SESSION->local_modalview as $token => $ticket) {
            if ($ticket['expires'] < time()) {
                unset($SESSION->local_modalview[$token]);
            }
        }
    }

    /** Native module subpages may retain the frame; output::prepare also checks their actual Moodle CM context. */
    public static function allows_path(\cm_info $cm, string $path, array $params = []): bool {
        $scope = self::navigation($cm);
        $filename = substr($path, strlen($scope['modulepath']));
        if (!str_starts_with($path, $scope['modulepath']) || !preg_match('/^[a-z][a-z0-9_]*\.php$/D', $filename)) {
            return false;
        }
        foreach ($scope['excludedparams'] as $name) {
            if (!empty($params[$name])) {
                return false;
            }
        }
        return true;
    }

    /** The browser uses the same finite route shape; a matching URL alone never authorises embedding. */
    public static function navigation(\cm_info $cm): array {
        return ['modulepath' => (new \moodle_url('/mod/' . $cm->modname . '/'))->get_path(),
            'excludedparams' => ['edit', 'revisionid', 'frontpageedit', 'frontpagerevisionid', 'action']];
    }
}
