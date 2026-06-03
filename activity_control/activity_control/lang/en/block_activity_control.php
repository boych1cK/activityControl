<?php
// lang/en/block_activity_control.php
// Языковые строки для английской локализации

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Activity Control';
$string['activity_control:viewreports'] = 'View activity reports';
$string['activity_control:configure'] = 'Configure activity control';

// Названия страниц и вкладок
$string['teachers_report'] = 'Teachers Report';
$string['settings'] = 'Settings';
$string['filters'] = 'Filters';
$string['reset'] = 'Reset';
$string['filter'] = 'Filter';

// Метрики
$string['course_fullness'] = 'Course Fullness (CF)';
$string['avg_grading_time'] = 'Avg Grading Time (AGT)';
$string['avg_agt_hours'] = 'Avg AGT (hours)';
$string['avg_cf'] = 'Avg CF';
$string['teachers_count'] = 'Teachers count';
$string['courses_count'] = 'Courses';

// Статусы
$string['normal'] = 'Normal';
$string['critical'] = 'Critical';
$string['high_agt'] = 'High AGT (>48h)';

// Настройки CF
$string['cf_weights'] = 'Course Fullness Weights';
$string['cf_weights_desc'] = 'Set weights for different course module types';
$string['cf_weight_assign'] = 'Assignment weight';
$string['cf_weight_assign_desc'] = 'Weight for assignment activities in CF calculation';
$string['cf_weight_quiz'] = 'Quiz weight';
$string['cf_weight_quiz_desc'] = 'Weight for quiz activities in CF calculation';
$string['cf_weight_resource'] = 'Resource weight';
$string['cf_weight_resource_desc'] = 'Weight for resources (files, pages) in CF calculation';
$string['cf_weight_forum'] = 'Forum weight';
$string['cf_weight_forum_desc'] = 'Weight for forum activities in CF calculation';

// Настройки AGT
$string['agt_threshold'] = 'AGT Warning Threshold';
$string['agt_threshold_desc'] = 'Maximum allowed average grading time in hours before warning';
$string['agt_warning_threshold'] = 'Warning threshold (hours)';
$string['agt_warning_threshold_desc'] = 'AGT values above this threshold will be highlighted in red';

// Детализация
$string['details'] = 'Details';
$string['course_details'] = 'Course Details';
$string['graded_count'] = 'Graded assignments';
$string['last_update'] = 'Last update';

// Таблица
$string['teacher'] = 'Teacher';
$string['department'] = 'Department';
$string['status'] = 'Status';
$string['actions'] = 'Actions';

// График
$string['agt_distribution'] = 'AGT Distribution';
$string['agt_intervals'] = 'AGT intervals (hours)';

// Сообщения
$string['accessdenied'] = 'Access denied. You do not have permission to view this page.';
$string['no_data'] = 'No data available for the selected filters.';
$string['updatemetrics'] = 'Update teacher metrics';

// Кнопки
$string['save_settings'] = 'Save settings';
$string['export_csv'] = 'Export to CSV';