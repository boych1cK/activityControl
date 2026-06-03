<?php
// lib.php
defined('MOODLE_INTERNAL') || die();

/**
 * Получить всех преподавателей с их метриками AGT и CF
 *
 * @param int $category_id ID категории курса (кафедры) для фильтрации (0 = все)
 * @return array Массив объектов с данными преподавателей
 */
function block_activity_control_get_all_teachers_metrics($category_id = 0) {
    global $DB;

    $params = [];
    $category_sql = '';
    if ($category_id > 0) {
        $category_sql = " AND c.category = :category";
        $params['category'] = $category_id;
    }

    $sql = "
        SELECT 
            u.id as userid,
            u.firstname,
            u.lastname,
            COALESCE(AVG(cm.cf), 0) as avg_cf,
            COALESCE(AVG(tm.agt), 0) as avg_agt,
            COUNT(DISTINCT c.id) as course_count,
            cc.name as department_name
        FROM {user} u
        JOIN {role_assignments} ra ON ra.userid = u.id
        JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = 50
        JOIN {course} c ON c.id = ctx.instanceid
        LEFT JOIN {course_categories} cc ON cc.id = c.category
        LEFT JOIN {block_activity_control_metrics_course} cm ON cm.courseid = c.id
        LEFT JOIN {block_activity_control_teacher_metrics} tm ON tm.userid = u.id AND tm.courseid = c.id
        WHERE ra.roleid = (SELECT id FROM {role} WHERE shortname = 'teacher')
        $category_sql
        GROUP BY u.id, u.firstname, u.lastname, cc.name
    ";

    $result = $DB->get_records_sql($sql, $params);

    // === ОТЛАДКА ===
    error_log("=== block_activity_control_get_all_teachers_metrics ===");
    error_log("SQL: " . $sql);
    error_log("Params: " . json_encode($params));
    error_log("Result count: " . count($result));
    foreach ($result as $teacher) {
        error_log("Teacher {$teacher->userid}: avg_cf={$teacher->avg_cf}, avg_agt={$teacher->avg_agt}, course_count={$teacher->course_count}");
    }
    // === КОНЕЦ ОТЛАДКИ ===

    return $result;
}