<?php
// db/upgrade.php

defined('MOODLE_INTERNAL') || die();

function xmldb_block_activity_control_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026060200) {
        $table = new xmldb_table('block_activity_control_metrics_user_course');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL);
            $table->add_field('sct', XMLDB_TYPE_NUMBER, '10, 2', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('ri', XMLDB_TYPE_NUMBER, '10, 3', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('activity_norm', XMLDB_TYPE_NUMBER, '10, 3', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('grade_norm', XMLDB_TYPE_NUMBER, '10, 3', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('user_course', XMLDB_KEY_UNIQUE, ['userid', 'courseid']);
            $table->add_index('courseid', XMLDB_INDEX_NOTUNIQUE, ['courseid']);
            $table->add_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);
            $dbman->create_table($table);
        }

        $coursetable = new xmldb_table('block_activity_control_metrics_course');
        $fields = [
            'has_assign' => ['type' => XMLDB_TYPE_INTEGER, 'length' => '1', 'default' => '0'],
            'has_quiz' => ['type' => XMLDB_TYPE_INTEGER, 'length' => '1', 'default' => '0'],
            'has_forum' => ['type' => XMLDB_TYPE_INTEGER, 'length' => '1', 'default' => '0'],
            'has_resource' => ['type' => XMLDB_TYPE_INTEGER, 'length' => '1', 'default' => '0'],
        ];
        foreach ($fields as $name => $def) {
            $field = new xmldb_field($name, $def['type'], $def['length'], null, XMLDB_NOTNULL, null, $def['default']);
            if (!$dbman->field_exists($coursetable, $field)) {
                $dbman->add_field($coursetable, $field);
            }
        }

        upgrade_block_savepoint(true, 2026060200, 'activity_control');
    }

    return true;
}
