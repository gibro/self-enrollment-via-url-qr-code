<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Upgrade steps for enrol_linkself.
 *
 * @package    enrol_linkself
 * @copyright  2026 Guido Brombach
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade enrol_linkself.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_enrol_linkself_upgrade($oldversion) {
    global $DB;

    if ($oldversion < 2026120300) {
        // The handout PDF is stored as a file when the instance is created. Rebuild the existing ones so they
        // get the link annotation: right click on the link, "Copy link" copies the whole URL in every viewer.
        $instances = $DB->get_records('enrol', ['enrol' => 'linkself']);
        foreach ($instances as $instance) {
            try {
                \enrol_linkself\local\handout_activity::refresh($instance);
            } catch (\Throwable $e) {
                // A broken course must not stop the upgrade.
                debugging('enrol_linkself: handout of course ' . $instance->courseid . ' could not be rebuilt: ' .
                    $e->getMessage(), DEBUG_DEVELOPER);
            }
        }
        upgrade_plugin_savepoint(true, 2026120300, 'enrol', 'linkself');
    }

    return true;
}
