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

        mtrace("Starting update of teacher metrics at " . date('Y-m-d H:i:s'));

        // 1. Рассчитываем CF для всех курсов
        $this->calculate_course_fullness();

        // 2. Рассчитываем AGT для преподавателей
        $this->calculate_teacher_agt();

        mtrace("Teacher metrics update completed at " . date('Y-m-d H:i:s'));
    }

    /**
     * Расчёт коэффициента наполненности курса (CF)
     * Формула: CF = Σ(вес_i × количество элементов типа i) / Σ(вес_i)
     */
    private function calculate_course_fullness() {
        global $DB;

        // Получаем веса из настроек
        $weights = $this->get_cf_weights();

        // Все курсы кроме сайта (id = 1)
        $courses = $DB->get_records_select('course', 'id > 1');
        $defaultweight = (float)(get_config('block_activity_control', 'cf_weight_default') ?: 1.0);
        $targetscore = (float)(get_config('block_activity_control', 'cf_target_score') ?: array_sum($weights));

        foreach ($courses as $course) {
            // Получаем все модули курса
            $sql = "SELECT cm.id, m.name as modname
                    FROM {course_modules} cm
                    JOIN {modules} m ON m.id = cm.module
                    WHERE cm.course = :courseid
                        AND cm.deletioninprogress = 0
                        AND cm.visible = 1";

            $modules = $DB->get_records_sql($sql, ['courseid' => $course->id]);

            // Взвешенная сумма: известные типы — по настройкам, остальные (кроме label) — дефолтный вес
            $total_weight = 0;
            $modulecount = 0;
            foreach ($modules as $module) {
                if ($module->modname === 'label') {
                    continue;
                }
                $modulecount++;
                if (isset($weights[$module->modname])) {
                    $total_weight += $weights[$module->modname];
                } else {
                    $total_weight += $defaultweight;
                }
            }

            $maxweight = $targetscore > 0 ? $targetscore : array_sum($weights);

            // Нормализуем CF от 0 до 1 относительно целевого порога наполненности
            $normalized_cf = $maxweight > 0 ? min(1, $total_weight / $maxweight) : 0;

            // Сохраняем результат
            $record = [
                'courseid' => $course->id,
                'cf' => round($normalized_cf, 3),
                'total_modules_count' => $modulecount,
                'weighted_sum' => round($total_weight, 3),
                'max_possible_weight' => round($maxweight, 3),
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

        // AGT по курсам, где преподаватель проверял задания
        $agtsql = "SELECT 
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
                    AND (gg.timemodified - asub.timecreated) < 604800
                GROUP BY gg.usermodified, cm.course";

        $agtresults = $DB->get_records_sql($agtsql);
        $agtbycourse = [];
        foreach ($agtresults as $row) {
            $agtbycourse[$row->teacherid . ':' . $row->courseid] = $row;
        }

        // Все пары преподаватель–курс по назначенным ролям
        $teachersql = "SELECT DISTINCT ra.userid AS teacherid, ctx.instanceid AS courseid
                FROM {role_assignments} ra
                JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = 50
                JOIN {role} r ON r.id = ra.roleid
                JOIN {course} c ON c.id = ctx.instanceid
                WHERE r.shortname IN ('editingteacher', 'teacher')
                    AND c.id > 1";

        $teachercourses = $DB->get_records_sql($teachersql);

        $count = 0;
        foreach ($teachercourses as $pair) {
            $key = $pair->teacherid . ':' . $pair->courseid;
            $agtdata = $agtbycourse[$key] ?? null;

            $course_metrics = $DB->get_record('block_activity_control_metrics_course',
                ['courseid' => $pair->courseid]);
            $cf = $course_metrics ? $course_metrics->cf : 0;

            $record = [
                'userid' => $pair->teacherid,
                'courseid' => $pair->courseid,
                'agt' => $agtdata ? round($agtdata->avg_grading_seconds / 3600, 2) : 0,
                'cf' => $cf,
                'total_graded' => $agtdata ? (int)$agtdata->graded_count : 0,
                'timemodified' => time()
            ];

            $DB->insert_record('block_activity_control_teacher_metrics', $record);
            $count++;
        }

        mtrace("Teacher metrics calculated for " . $count . " teacher-course pairs");
    }

    /**
     * Получение весов для CF из настроек
     */
    private function get_cf_weights() {
        $weights = [
            'assign' => get_config('block_activity_control', 'cf_weight_assign') ?: 3.0,
            'quiz' => get_config('block_activity_control', 'cf_weight_quiz') ?: 2.0,
            'resource' => get_config('block_activity_control', 'cf_weight_resource') ?: 1.0,
            'forum' => get_config('block_activity_control', 'cf_weight_forum') ?: 1.5,
            'page' => get_config('block_activity_control', 'cf_weight_page') ?: 1.0,
            'folder' => get_config('block_activity_control', 'cf_weight_folder') ?: 1.0,
            'url' => get_config('block_activity_control', 'cf_weight_url') ?: 0.5
        ];

        return array_filter($weights);
    }
}