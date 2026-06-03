<?php
// pages/teachers_report.php
// Страница отчёта по преподавателям

require_once('../../config.php');
require_once($CFG->dirroot . '/blocks/activity_control/lib.php');
require_login();

$context = context_system::instance();
require_capability('block/activity_control:viewreports', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/blocks/activity_control/teachers_report.php'));

$refresh = optional_param('refresh', 0, PARAM_BOOL);
if ($refresh && has_capability('block/activity_control:configure', $context)) {
    $task = new \block_activity_control\task\update_metrics();
    $task->execute();
    redirect(
        $PAGE->url,
        get_string('metrics_updated', 'block_activity_control'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

$PAGE->set_title(get_string('teachers_report', 'block_activity_control'));
$PAGE->set_heading(get_string('teachers_report', 'block_activity_control'));
$PAGE->requires->css('/blocks/activity_control/styles.css');


// Получаем параметры фильтров
$category = optional_param('category', 0, PARAM_INT);
$agt_threshold = optional_param('agt_threshold', 0, PARAM_INT);

// Загружаем данные
$teachers_data = block_activity_control_get_all_teachers_metrics($category);

// Применяем фильтр по AGT
if ($agt_threshold > 0) {
    $teachers_data = array_filter($teachers_data, function($teacher) use ($agt_threshold) {
        return $teacher->avg_agt <= $agt_threshold;
    });
}

// Рендерим страницу
$renderer = $PAGE->get_renderer('block_activity_control');
echo $renderer->render_teachers_report($teachers_data, [
    'category' => $category,
    'agt_threshold' => $agt_threshold
]);