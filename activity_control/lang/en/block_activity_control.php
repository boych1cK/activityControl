<?php
// lang/en/block_activity_control.php
// Языковые строки для английской локализации

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Activity Control';
$string['activity_control:viewreports'] = 'View activity reports';
$string['activity_control:configure'] = 'Configure activity control';

// Названия страниц и вкладок
$string['teachers_report'] = 'Teachers Report';
$string['students_report'] = 'Student Activity';
$string['student'] = 'Student';
$string['group'] = 'Group';
$string['course'] = 'Course';
$string['sct_hours'] = 'SCT (hours)';
$string['risk_index'] = 'Risk index (RI)';
$string['avg_sct'] = 'Average SCT (h)';
$string['students_count'] = 'Students count';
$string['risk_students_count'] = 'At risk';
$string['risk'] = 'Risk';
$string['risk_group_only'] = 'Risk group only';
$string['ri_distribution'] = 'RI distribution';
$string['ri_intervals'] = 'RI intervals';
$string['risk_reason'] = 'Reason';
$string['risk_reason_activity'] = 'Low activity';
$string['risk_reason_grade'] = 'Low grades';
$string['risk_reason_both'] = 'Low activity and grades';
$string['risk_reason_other'] = 'Low overall RI';
$string['risk_reason_no_logs'] = 'No course log activity (SCT = 0)';
$string['sct_zero_warning'] = 'No recorded activity in the course (SCT = 0)';
$string['zero_sct_count'] = 'No activity (SCT = 0)';
$string['metrics_updated'] = 'Metrics updated';
$string['ri_weights_required'] = 'At least one positive weight (w1 or w2) is required';
$string['changessaved'] = 'Settings saved';
$string['hours'] = 'hours';
$string['all'] = 'All';
$string['sct_settings'] = 'Student metrics (SCT, RI)';
$string['sct_session_threshold'] = 'SCT session threshold (sec)';
$string['sct_session_threshold_desc'] = 'Max gap between log events in one session';
$string['ri_risk_threshold'] = 'RI risk threshold';
$string['ri_risk_threshold_desc'] = 'Student is at risk if RI is below this value';
$string['ri_weight_activity'] = 'Activity weight (w1)';
$string['ri_weight_activity_desc'] = 'Weight of normalized SCT in RI';
$string['ri_weight_grade'] = 'Grade weight (w2)';
$string['ri_weight_grade_desc'] = 'Weight of normalized grade in RI';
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
$string['high_agt'] = 'High AGT (>168h)';

// Настройки CF
$string['cf_weights'] = 'Course Fullness Weights';
$string['cf_weights_desc'] = 'Weights for assignments and quizzes only (CF). The teachers report warns if a course has no assignment, quiz, forum, or resource.';
$string['cf_weight_assign'] = 'Assignment weight';
$string['cf_weight_assign_desc'] = 'Weight for assignment activities in CF calculation';
$string['cf_weight_quiz'] = 'Quiz weight';
$string['cf_weight_quiz_desc'] = 'Weight for quiz activities in CF calculation';
$string['cf_weight_resource'] = 'Resource weight';
$string['cf_weight_resource_desc'] = 'Weight for resources (files, pages) in CF calculation';
$string['cf_weight_forum'] = 'Forum weight';
$string['cf_weight_forum_desc'] = 'Weight for forum activities in CF calculation';
$string['cf_weight_page'] = 'Page weight';
$string['cf_weight_page_desc'] = 'Weight for page activities in CF calculation';
$string['cf_weight_folder'] = 'Folder weight';
$string['cf_weight_folder_desc'] = 'Weight for folder activities in CF calculation';
$string['cf_weight_url'] = 'URL weight';
$string['cf_weight_url_desc'] = 'Weight for URL activities in CF calculation';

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
$string['updatemetrics'] = 'Update activity control metrics';

// Кнопки
$string['save_settings'] = 'Save settings';
$string['export_csv'] = 'Export to CSV';
$string['export_excel'] = 'Export to Excel';
$string['course_problems'] = 'Course problems';
$string['missing_forum_in'] = 'No forum in courses';
$string['missing_resource_in'] = 'No resource (file/page) in courses';
$string['missing_assign_in'] = 'No assignment (task) in courses';
$string['missing_quiz_in'] = 'No quiz in courses';