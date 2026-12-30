<?php
// SPDX-License-Identifier: GPL-3.0-or-later
// Copyright 2026 Andreas Giesen.
namespace local_modalviewexample\local;
defined('MOODLE_INTERNAL') || die();

/** Load the adapter on native Page activity views, after Moodle established access and context. */
final class output {
    public static function before_headers(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;
        if (CLI_SCRIPT || !$PAGE->cm || $PAGE->cm->modname !== 'page'
                || $PAGE->url->get_path() !== (new \moodle_url('/mod/page/view.php'))->get_path()) {
            return;
        }
        $PAGE->requires->js_call_amd('local_modalviewexample/player', 'init');
    }
}
