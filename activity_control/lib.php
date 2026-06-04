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
    $categorysql = '';
    if ($category_id > 0) {
        $categorysql = ' AND c.category = :category';
        $params['category'] = $category_id;
    }

    $sql = "SELECT 
                u.id,
                u.firstname,
                u.lastname,
                COALESCE(AVG(mc.cf), 0) AS avg_cf,
                COALESCE(AVG(tm.agt), 0) AS avg_agt,
                COUNT(DISTINCT c.id) AS course_count,
                (SELECT MAX(cc2.name)
                 FROM {course} co
                 JOIN {course_categories} cc2 ON cc2.id = co.category
                 JOIN {context} ctx2 ON ctx2.instanceid = co.id AND ctx2.contextlevel = 50
                 JOIN {role_assignments} ra2 ON ra2.contextid = ctx2.id AND ra2.userid = u.id
                 WHERE ra2.roleid IN (
                     SELECT id FROM {role} WHERE shortname IN ('editingteacher', 'teacher')
                 )) AS department_name
            FROM {user} u
            JOIN {role_assignments} ra ON ra.userid = u.id
            JOIN {context} ctx ON ctx.id = ra.contextid
            JOIN {course} c ON c.id = ctx.instanceid
            LEFT JOIN {block_activity_control_metrics_course} mc ON mc.courseid = c.id
            LEFT JOIN {block_activity_control_teacher_metrics} tm ON tm.userid = u.id AND tm.courseid = c.id
            WHERE u.deleted = 0
                AND ctx.contextlevel = 50
                AND ra.roleid IN (SELECT id FROM {role} WHERE shortname IN ('editingteacher', 'teacher'))
                $categorysql
            GROUP BY u.id, u.firstname, u.lastname
            ORDER BY avg_agt DESC";

    $teachers = $DB->get_records_sql($sql, $params);

    if (empty($teachers)) {
        return [];
    }

    $teacherids = array_keys($teachers);
    list($insql, $inparams) = $DB->get_in_or_equal($teacherids, SQL_PARAMS_NAMED);
    // DISTINCT: у одного преподавателя может быть несколько назначений ролей в одном курсе.
    $problemsql = "SELECT DISTINCT
                    u.id AS teacherid,
                    c.id AS courseid,
                    c.fullname,
                    COALESCE(mc.has_assign, 0) AS has_assign,
                    COALESCE(mc.has_quiz, 0) AS has_quiz,
                    COALESCE(mc.has_forum, 0) AS has_forum,
                    COALESCE(mc.has_resource, 0) AS has_resource
                FROM {user} u
                JOIN {role_assignments} ra ON ra.userid = u.id
                JOIN {context} ctx ON ctx.id = ra.contextid
                JOIN {course} c ON c.id = ctx.instanceid
                LEFT JOIN {block_activity_control_metrics_course} mc ON mc.courseid = c.id
                WHERE u.deleted = 0
                    AND ctx.contextlevel = 50
                    AND ra.roleid IN (SELECT id FROM {role} WHERE shortname IN ('editingteacher', 'teacher'))
                    AND u.id $insql
                    $categorysql
                ORDER BY u.id, c.fullname";
    $paramsproblems = array_merge($inparams, $params);
    // get_records_sql индексирует по первому полю (teacherid) — для нескольких курсов остаётся одна строка.
    $problems = $DB->get_recordset_sql($problemsql, $paramsproblems);

    $teacherproblems = [];
    foreach ($problems as $p) {
        $tid = $p->teacherid;
        if (!isset($teacherproblems[$tid])) {
            $teacherproblems[$tid] = [
                'missing_assign' => [],
                'missing_quiz' => [],
                'missing_forum' => [],
                'missing_resource' => [],
            ];
        }
        if (!$p->has_assign && !in_array($p->fullname, $teacherproblems[$tid]['missing_assign'], true)) {
            $teacherproblems[$tid]['missing_assign'][] = $p->fullname;
        }
        if (!$p->has_quiz && !in_array($p->fullname, $teacherproblems[$tid]['missing_quiz'], true)) {
            $teacherproblems[$tid]['missing_quiz'][] = $p->fullname;
        }
        if (!$p->has_forum && !in_array($p->fullname, $teacherproblems[$tid]['missing_forum'], true)) {
            $teacherproblems[$tid]['missing_forum'][] = $p->fullname;
        }
        if (!$p->has_resource && !in_array($p->fullname, $teacherproblems[$tid]['missing_resource'], true)) {
            $teacherproblems[$tid]['missing_resource'][] = $p->fullname;
        }
    }
    $problems->close();

    foreach ($teachers as $teacher) {
        $tid = $teacher->id;
        if (isset($teacherproblems[$tid])) {
            $teacher->missing_assign_courses = $teacherproblems[$tid]['missing_assign'];
            $teacher->missing_quiz_courses = $teacherproblems[$tid]['missing_quiz'];
            $teacher->missing_forum_courses = $teacherproblems[$tid]['missing_forum'];
            $teacher->missing_resource_courses = $teacherproblems[$tid]['missing_resource'];
        } else {
            $teacher->missing_assign_courses = [];
            $teacher->missing_quiz_courses = [];
            $teacher->missing_forum_courses = [];
            $teacher->missing_resource_courses = [];
        }
    }

    return $teachers;
}

/**
 * Текст предупреждений о недостающих элементах в курсах преподавателя (для таблицы и Excel).
 *
 * @param stdClass $teacher
 * @return string
 */
function block_activity_control_format_teacher_problems_text($teacher) {
    $parts = [];
    if (!empty($teacher->missing_assign_courses)) {
        $parts[] = get_string('missing_assign_in', 'block_activity_control') . ': ' .
            implode(', ', $teacher->missing_assign_courses);
    }
    if (!empty($teacher->missing_quiz_courses)) {
        $parts[] = get_string('missing_quiz_in', 'block_activity_control') . ': ' .
            implode(', ', $teacher->missing_quiz_courses);
    }
    if (!empty($teacher->missing_forum_courses)) {
        $parts[] = get_string('missing_forum_in', 'block_activity_control') . ': ' .
            implode(', ', $teacher->missing_forum_courses);
    }
    if (!empty($teacher->missing_resource_courses)) {
        $parts[] = get_string('missing_resource_in', 'block_activity_control') . ': ' .
            implode(', ', $teacher->missing_resource_courses);
    }

    return $parts ? implode('; ', $parts) : get_string('normal', 'block_activity_control');
}

/**
 * Получить метрики студентов (SCT, RI) из кэша
 *
 * @param int $category_id Фильтр по категории курса (0 = все)
 * @param int $course_id Фильтр по курсу (0 = все)
 * @param bool $riskonly Только студенты группы риска
 * @return array
 */
function block_activity_control_get_all_students_metrics($category_id = 0, $course_id = 0, $riskonly = false) {
    global $DB;

    $params = [];
    $filtersql = '';

    if ($course_id > 0) {
        $filtersql .= ' AND muc.courseid = :courseid';
        $params['courseid'] = $course_id;
    } else if ($category_id > 0) {
        $filtersql .= ' AND c.category = :category';
        $params['category'] = $category_id;
    }

    $rithreshold = (float)get_config('block_activity_control', 'ri_risk_threshold');
    if ($rithreshold <= 0) {
        $rithreshold = 0.4;
    }

    if ($riskonly) {
        $filtersql .= ' AND muc.ri < :rithreshold';
        $params['rithreshold'] = $rithreshold;
    }

    $sql = "SELECT muc.id AS metricid,
                   u.id,
                   u.firstname,
                   u.lastname,
                   c.id AS courseid,
                   c.fullname AS coursename,
                   cc.name AS categoryname,
                   muc.sct,
                   muc.ri,
                   muc.activity_norm,
                   muc.grade_norm,
                   (SELECT g.name
                    FROM {groups_members} gm
                    JOIN {groups} g ON g.id = gm.groupid AND g.courseid = c.id
                    WHERE gm.userid = u.id
                    ORDER BY g.id
                    LIMIT 1) AS groupname
            FROM {block_activity_control_metrics_user_course} muc
            JOIN {user} u ON u.id = muc.userid AND u.deleted = 0
            JOIN {course} c ON c.id = muc.courseid
            JOIN {course_categories} cc ON cc.id = c.category
            JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = 50
            JOIN {role_assignments} ra ON ra.userid = u.id AND ra.contextid = ctx.id
            JOIN {role} r ON r.id = ra.roleid AND r.shortname = 'student'
            WHERE c.id > 1
                $filtersql
            ORDER BY muc.ri ASC, u.lastname, u.firstname";

    return $DB->get_records_sql($sql, $params);
}

/**
 * Причина попадания в группу риска (для отображения в отчёте)
 *
 * @param stdClass $student
 * @return string
 */
function block_activity_control_get_student_risk_reason($student) {
    if (isset($student->sct) && (float)$student->sct <= 0) {
        return get_string('risk_reason_no_logs', 'block_activity_control');
    }

    $lowactivity = $student->activity_norm < 0.35;
    $lowgrade = $student->grade_norm < 0.35;

    if ($lowactivity && $lowgrade) {
        return get_string('risk_reason_both', 'block_activity_control');
    }
    if ($lowactivity) {
        return get_string('risk_reason_activity', 'block_activity_control');
    }
    if ($lowgrade) {
        return get_string('risk_reason_grade', 'block_activity_control');
    }
    return get_string('risk_reason_other', 'block_activity_control');
}
