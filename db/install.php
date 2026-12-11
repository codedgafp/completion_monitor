<?php

use block_completion_monitor\hook\installed;

/**
 * Install script for block_completion_monitor.
 *
 * @package   block_completion_monitor
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

function xmldb_block_completion_monitor_install() {
    
    global $DB;

    $dbman = $DB->get_manager();

    $table = new xmldb_table('user_completion');

    if (!$dbman->table_exists($table)) {
        // Champs.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('completion', XMLDB_TYPE_INTEGER, '3', null, null, null, null);
        $table->add_field('processed', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('lastupdate', XMLDB_TYPE_INTEGER, '10', null, null, null, null);

        // Clés.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('fk_mdl_user', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_key('fk_mdl_course', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);

        // Index.
        $table->add_index('user-course', XMLDB_INDEX_UNIQUE, ['userid', 'courseid']);
        $table->add_index('user-course-completion', XMLDB_INDEX_NOTUNIQUE, ['userid', 'courseid', 'completion']);

        $dbman->create_table($table);
    }

    \core\di::get(\core\hook\manager::class)
        ->dispatch(new installed());

    return true;
}
