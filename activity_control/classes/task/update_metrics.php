<?php
// classes/task/update_metrics.php
// Фоновая задача для расчёта метрик

namespace block_activity_control\task;

defined('MOODLE_INTERNAL') || die();

class update_metrics extends \core\task\scheduled_task {

    /**
     * Название задачи (отображается в интерфейсе)
     */
    public function get_name() {
        return get_string('updatemetrics', 'block_activity_control');
    }

    /**
     * Выполнение задачи
     */
    public function execute() {
        global $DB;

        mtrace('Starting activity control metrics update at ' . date('Y-m-d H:i:s'));

        $this->calculate_course_fullness();
        $this->calculate_teacher_agt();
        $this->calculate_student_metrics();

        mtrace('Activity control metrics update completed at ' . date('Y-m-d H:i:s'));
    }

    /**
     * Расчёт коэффициента наполненности курса (CF)
     * Формула: CF = Σ(вес_i × количество элементов типа i) / Σ(вес_i)
     */
    private function calculate_course_fullness() {
        global $DB;

        $weights = $this->get_cf_weights(); // Только assign и quiz; forum/resource — отдельные предупреждения.

        $courses = $DB->get_records('course', ['visible' => 1]);

        foreach ($courses as $course) {
            $sql = "SELECT cm.id, m.name as modname
                FROM {course_modules} cm
                JOIN {modules} m ON m.id = cm.module
                WHERE cm.course = :courseid AND cm.deletioninprogress = 0";
            $modules = $DB->get_records_sql($sql, ['courseid' => $course->id]);

            $total_weight = 0;
            $has_assign = false;
            $has_quiz = false;
            $has_forum = false;
            $has_resource = false;

            foreach ($modules as $module) {
                switch ($module->modname) {
                    case 'assign': $has_assign = true; break;
                    case 'quiz':   $has_quiz = true; break;
                    case 'forum':  $has_forum = true; break;
                    case 'resource': $has_resource = true; break;
                }
                if (isset($weights[$module->modname])) {
                    $total_weight += $weights[$module->modname];
                }
            }

            $max_weight = array_sum($weights);
            $normalized_cf = $max_weight > 0 ? min(1, $total_weight / $max_weight) : 0;

            $record = [
                'courseid' => $course->id,
                'cf' => round($normalized_cf, 3),
                'has_assign' => (int)$has_assign,
                'has_quiz'   => (int)$has_quiz,
                'has_forum'  => (int)$has_forum,
                'has_resource' => (int)$has_resource,
                'weights_used' => json_encode($weights),
                'timemodified' => time()
            ];

            $existing = $DB->get_record('block_activity_control_metrics_course',
                ['courseid' => $course->id]);

            if ($existing) {
                $record['id'] = $existing->id;
                $DB->update_record('block_activity_control_metrics_course', $record);
            } else {
                $DB->insert_record('block_activity_control_metrics_course', $record);
            }
        }

        mtrace("CF calculated for " . count($courses) . " courses");
    }

    /**
     * Расчёт среднего времени проверки заданий (AGT)
     * Формула: AGT = Σ(время_проверки - время_отправки) / количество_проверенных_работ
     */
    private function calculate_teacher_agt() {
        global $DB;

        // Очищаем старые данные
        $DB->delete_records('block_activity_control_teacher_metrics');

        // SQL запрос для расчёта AGT по каждому преподавателю и курсу
        $sql = "SELECT 
                    gg.usermodified AS teacherid,
                    cm.course AS courseid,
                    COUNT(DISTINCT gg.id) AS graded_count,
                    AVG(gg.timemodified - asub.timecreated) AS avg_grading_seconds
                FROM {grade_grades} gg
                JOIN {grade_items} gi ON gi.id = gg.itemid
                JOIN {assign} a ON a.id = gi.iteminstance
                JOIN {course_modules} cm ON cm.instance = a.id 
                    AND cm.module = (SELECT id FROM {modules} WHERE name = 'assign')
                JOIN {assign_submission} asub ON asub.assignment = a.id 
                    AND asub.userid = gg.userid
                WHERE gi.itemmodule = 'assign'
                    AND gg.finalgrade IS NOT NULL
                    AND asub.status = 'submitted'
                    AND gg.timemodified > asub.timecreated
                    AND (gg.timemodified - asub.timecreated) < 604800  -- Не больше 7 дней
                GROUP BY gg.usermodified, cm.course";

        $results = $DB->get_records_sql($sql);

        $count = 0;
        foreach ($results as $result) {
            // Получаем CF для этого курса
            $course_metrics = $DB->get_record('block_activity_control_metrics_course',
                ['courseid' => $result->courseid]);
            $cf = $course_metrics ? $course_metrics->cf : 0;

            $record = [
                'userid' => $result->teacherid,
                'courseid' => $result->courseid,
                'agt' => round($result->avg_grading_seconds / 3600, 2), // часы
                'cf' => $cf,
                'total_graded' => $result->graded_count,
                'timemodified' => time()
            ];

            $DB->insert_record('block_activity_control_teacher_metrics', $record);
            $count++;
        }

        mtrace('AGT calculated for ' . $count . ' teacher-course pairs');
    }

    /**
     * Расчёт SCT и RI для студентов по курсам
     */
    private function calculate_student_metrics() {
        global $DB;

        if (!$DB->get_manager()->table_exists(new \xmldb_table('block_activity_control_metrics_user_course'))) {
            mtrace('Student metrics table not found, skipping');
            return;
        }

        $DB->delete_records('block_activity_control_metrics_user_course');

        $threshold = (int)get_config('block_activity_control', 'sct_session_threshold');
        if ($threshold <= 0) {
            $threshold = 1800;
        }

        $w1 = (float)get_config('block_activity_control', 'ri_weight_activity');
        $w2 = (float)get_config('block_activity_control', 'ri_weight_grade');
        if ($w1 <= 0 && $w2 <= 0) {
            $w1 = 0.4;
            $w2 = 0.6;
        }
        $wsum = $w1 + $w2;
        if ($wsum > 0) {
            $w1 /= $wsum;
            $w2 /= $wsum;
        }

        $courses = $DB->get_records_select('course', 'id > 1');
        $count = 0;

        foreach ($courses as $course) {
            $studentsql = "SELECT DISTINCT ra.userid
                           FROM {role_assignments} ra
                           JOIN {context} ctx ON ctx.id = ra.contextid
                           JOIN {role} r ON r.id = ra.roleid
                           WHERE ctx.contextlevel = 50
                             AND ctx.instanceid = :courseid
                             AND r.shortname = 'student'";
            $studentids = $DB->get_fieldset_sql($studentsql, ['courseid' => $course->id]);
            if (empty($studentids)) {
                continue;
            }

            $sctseconds = [];
            $gradenorms = [];
            foreach ($studentids as $userid) {
                $sctseconds[$userid] = $this->calculate_student_sct_seconds((int)$userid, (int)$course->id, $threshold);
                $gradenorms[$userid] = $this->calculate_student_grade_norm((int)$userid, (int)$course->id);
            }

            $maxsct = max($sctseconds);
            if ($maxsct <= 0) {
                $maxsct = 1;
            }

            foreach ($studentids as $userid) {
                $activitynorm = $sctseconds[$userid] / $maxsct;
                $gradenorm = $gradenorms[$userid];
                $ri = ($w1 * $activitynorm) + ($w2 * $gradenorm);

                $DB->insert_record('block_activity_control_metrics_user_course', [
                    'userid' => $userid,
                    'courseid' => $course->id,
                    'sct' => round($sctseconds[$userid] / 3600, 2),
                    'ri' => round($ri, 3),
                    'activity_norm' => round($activitynorm, 3),
                    'grade_norm' => round($gradenorm, 3),
                    'timemodified' => time(),
                ]);
                $count++;
            }
        }

        mtrace('Student metrics calculated for ' . $count . ' student-course pairs');
    }

    /**
     * SCT в секундах по логам Moodle
     */
    private function calculate_student_sct_seconds(int $userid, int $courseid, int $threshold): int {
        global $DB;

        $dbman = $DB->get_manager();
        if ($dbman->table_exists(new \xmldb_table('logstore_standard_log'))) {
            $times = $DB->get_fieldset_sql(
                "SELECT timecreated
                 FROM {logstore_standard_log}
                 WHERE userid = :userid AND courseid = :courseid
                 ORDER BY timecreated ASC",
                ['userid' => $userid, 'courseid' => $courseid]
            );
        } else if ($dbman->table_exists(new \xmldb_table('log'))) {
            $times = $DB->get_fieldset_sql(
                "SELECT time
                 FROM {log}
                 WHERE userid = :userid AND course = :courseid
                 ORDER BY time ASC",
                ['userid' => $userid, 'courseid' => $courseid]
            );
        } else {
            return 0;
        }

        if (empty($times)) {
            return 0;
        }

        // SCT = Σ duration_session; duration = last_action − first_action в сессии.
        // Сессия: цепочка событий с интервалом не более T_threshold (формулы #1–#2, НИР/ВКР).
        $total = 0;
        $sessionstart = (int)$times[0];
        $sessionlast = $sessionstart;

        for ($i = 1, $max = count($times); $i < $max; $i++) {
            $t = (int)$times[$i];
            if (($t - $sessionlast) <= $threshold) {
                $sessionlast = $t;
            } else {
                $total += $sessionlast - $sessionstart;
                $sessionstart = $t;
                $sessionlast = $t;
            }
        }
        $total += $sessionlast - $sessionstart;

        return $total;
    }

    /**
     * Нормированная успеваемость студента в курсе (0–1)
     */
    private function calculate_student_grade_norm(int $userid, int $courseid): float {
        global $DB;

        $avg = $DB->get_field_sql(
            "SELECT AVG(gg.finalgrade / gi.grademax)
             FROM {grade_grades} gg
             JOIN {grade_items} gi ON gi.id = gg.itemid
             WHERE gg.userid = :userid
               AND gi.courseid = :courseid
               AND gi.grademax > 0
               AND gg.finalgrade IS NOT NULL",
            ['userid' => $userid, 'courseid' => $courseid]
        );

        if ($avg === false || $avg === null) {
            return 0.0;
        }

        return min(1.0, max(0.0, (float)$avg));
    }

    /**
     * Получение весов для CF из настроек
     */
    private function get_cf_weights() {
        $weights = [
            'assign' => get_config('block_activity_control', 'cf_weight_assign'),
            'quiz'   => get_config('block_activity_control', 'cf_weight_quiz'),
        ];

        mtrace("--- CF WEIGHTS RAW FROM DB: " . json_encode($weights));

        $defaults = [
            'assign' => 3.0,
            'quiz'   => 2.0,
        ];
        foreach ($weights as $key => $value) {
            if ($value === null || $value === '') {
                $weights[$key] = $defaults[$key] ?? 0.0;
            } else {
                $weights[$key] = (float)$value;
            }
        }

        // Убираем только те, что стали равны 0 (или null, но их мы уже заменили)
        $filtered_weights = array_filter($weights, function($val) {
            return $val > 0;
        });

        mtrace("--- CF WEIGHTS AFTER FILTER: " . json_encode($filtered_weights));
        return $filtered_weights;
    }
}