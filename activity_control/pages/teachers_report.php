<?php
// pages/teachers_report.php
// Страница отчёта по преподавателям

require_once('../../config.php');
require_login();

// Проверка прав доступа
require_capability('block/activity_control:viewreports', context_system::instance());
if (has_capability('block/activity_control:configure', context_system::instance())) {
    echo $OUTPUT->single_button(
        new moodle_url($PAGE->url, ['refresh' => 1]),
        'Принудительно обновить метрики',
        'get'
    );
}
$PAGE->set_url(new moodle_url('/blocks/activity_control/pages/teachers_report.php'));
$PAGE->set_title(get_string('teachers_report', 'block_activity_control'));
$PAGE->set_heading(get_string('teachers_report', 'block_activity_control'));
$PAGE->requires->css('/blocks/activity_control/styles.css');

// Подключаем JavaScript для интерактивности
$PAGE->requires->js_call_amd('block_activity_control/reports', 'init');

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