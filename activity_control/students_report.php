<?php
// students_report.php — отчёт «Активность студентов»

require_once('../../config.php');
require_once($CFG->dirroot . '/blocks/activity_control/lib.php');
require_login();

$context = context_system::instance();
require_capability('block/activity_control:viewreports', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/blocks/activity_control/students_report.php'));
$PAGE->set_title(get_string('students_report', 'block_activity_control'));
$PAGE->set_heading(get_string('students_report', 'block_activity_control'));
$PAGE->requires->css('/blocks/activity_control/styles.css');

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

$category = optional_param('category', 0, PARAM_INT);
$course = optional_param('course', 0, PARAM_INT);
$riskonly = optional_param('riskonly', 0, PARAM_BOOL);

$studentsdata = block_activity_control_get_all_students_metrics($category, $course, $riskonly);

$renderer = $PAGE->get_renderer('block_activity_control');
echo $renderer->render_students_report($studentsdata, [
    'category' => $category,
    'course' => $course,
    'riskonly' => $riskonly,
]);
