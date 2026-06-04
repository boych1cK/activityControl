<?php
// settings_page.php — единая страница настроек плагина.

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/blocks/activity_control/classes/form/settings_form.php');

require_login();
require_capability('block/activity_control:configure', context_system::instance());

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/blocks/activity_control/settings_page.php'));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('settings', 'block_activity_control'));
$PAGE->set_heading(get_string('settings', 'block_activity_control'));

admin_externalpage_setup('block_activity_control_settings', '', null, '', ['pagelayout' => 'admin']);

$mform = new \block_activity_control\form\settings_form();

if ($mform->is_cancelled()) {
    redirect(new moodle_url('/'));
}

if ($data = $mform->get_data()) {
    foreach (\block_activity_control\form\settings_form::get_config_names() as $name) {
        if (property_exists($data, $name)) {
            set_config($name, $data->$name, 'block_activity_control');
        }
    }

    redirect(
        $PAGE->url,
        get_string('changessaved'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('settings', 'block_activity_control'));
$mform->display();
echo $OUTPUT->footer();
