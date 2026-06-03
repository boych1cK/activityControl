<?php
// pages/settings_page.php
// Страница настроек плагина (только для администраторов)

require_once('../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_login();

// Только администраторы
require_capability('block/activity_control:configure', context_system::instance());

$PAGE->set_url(new moodle_url('/blocks/activity_control/pages/settings_page.php'));
$PAGE->set_title(get_string('settings', 'block_activity_control'));
$PAGE->set_heading(get_string('settings', 'block_activity_control'));

// Создаём форму
$mform = new \block_activity_control\form\settings_form();

if ($data = $mform->get_data()) {
    // Сохраняем настройки
    $settings = [
        'cf_weight_assign' => $data->cf_weight_assign,
        'cf_weight_quiz' => $data->cf_weight_quiz,
        'cf_weight_resource' => $data->cf_weight_resource,
        'cf_weight_forum' => $data->cf_weight_forum,
        'agt_warning_threshold' => $data->agt_warning_threshold
    ];

    foreach ($settings as $name => $value) {
        set_config($name, $value, 'block_activity_control');
    }

    redirect($PAGE->url, get_string('changessaved'), null,
        \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
$mform->display();
echo $OUTPUT->footer();