<?php
require_once('../../config.php');
require_once($CFG->dirroot . '/blocks/activity_control/lib.php');

$teachers = block_activity_control_get_all_teachers_metrics(0);

echo "<pre>";
echo "===== TEACHERS METRICS =====\n";
foreach ($teachers as $t) {
    echo "{$t->firstname} {$t->lastname} (id={$t->userid}): avg_cf={$t->avg_cf}, avg_agt={$t->avg_agt}, courses={$t->course_count}\n";

    // Детали по курсам этого преподавателя
    $sql = "
        SELECT c.id, c.fullname, cm.cf as course_cf
        FROM {course} c
        JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = 50
        JOIN {role_assignments} ra ON ra.contextid = ctx.id AND ra.userid = :userid
        LEFT JOIN {block_activity_control_metrics_course} cm ON cm.courseid = c.id
        WHERE ra.roleid = (SELECT id FROM {role} WHERE shortname = 'teacher')
    ";
    $courses = $DB->get_records_sql($sql, ['userid' => $t->userid]);
    echo "  Courses:\n";
    foreach ($courses as $course) {
        echo "    - ID {$course->id}: {$course->fullname} -> cf = " . ($course->course_cf ?? 'NULL') . "\n";
    }
    echo "\n";
}
echo "</pre>";