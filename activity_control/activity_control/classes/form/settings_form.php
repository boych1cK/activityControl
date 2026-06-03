<?php
// classes/form/settings_form.php
// Форма для страницы настроек

namespace block_activity_control\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

class settings_form extends \moodleform {

    protected function definition() {
        $mform = $this->_form;

        // Заголовок секции CF
        $mform->addElement('header', 'cf_weights',
            get_string('cf_weights', 'block_activity_control'));

        // Вес для заданий
        $mform->addElement('text', 'cf_weight_assign',
            get_string('cf_weight_assign', 'block_activity_control'));
        $mform->setType('cf_weight_assign', PARAM_FLOAT);
        $mform->setDefault('cf_weight_assign',
            get_config('block_activity_control', 'cf_weight_assign') ?: 3.0);
        $mform->addRule('cf_weight_assign', null, 'numeric', null, 'client');

        // Вес для тестов
        $mform->addElement('text', 'cf_weight_quiz',
            get_string('cf_weight_quiz', 'block_activity_control'));
        $mform->setType('cf_weight_quiz', PARAM_FLOAT);
        $mform->setDefault('cf_weight_quiz',
            get_config('block_activity_control', 'cf_weight_quiz') ?: 2.0);
        $mform->addRule('cf_weight_quiz', null, 'numeric', null, 'client');

        // Вес для ресурсов
        $mform->addElement('text', 'cf_weight_resource',
            get_string('cf_weight_resource', 'block_activity_control'));
        $mform->setType('cf_weight_resource', PARAM_FLOAT);
        $mform->setDefault('cf_weight_resource',
            get_config('block_activity_control', 'cf_weight_resource') ?: 1.0);
        $mform->addRule('cf_weight_resource', null, 'numeric', null, 'client');

        // Вес для форумов
        $mform->addElement('text', 'cf_weight_forum',
            get_string('cf_weight_forum', 'block_activity_control'));
        $mform->setType('cf_weight_forum', PARAM_FLOAT);
        $mform->setDefault('cf_weight_forum',
            get_config('block_activity_control', 'cf_weight_forum') ?: 1.5);
        $mform->addRule('cf_weight_forum', null, 'numeric', null, 'client');

        // Заголовок секции AGT
        $mform->addElement('header', 'agt_settings',
            get_string('agt_threshold', 'block_activity_control'));

        // Пороговое значение AGT
        $mform->addElement('text', 'agt_warning_threshold',
            get_string('agt_warning_threshold', 'block_activity_control'));
        $mform->setType('agt_warning_threshold', PARAM_INT);
        $mform->setDefault('agt_warning_threshold',
            get_config('block_activity_control', 'agt_warning_threshold') ?: 48);
        $mform->addRule('agt_warning_threshold', null, 'numeric', null, 'client');

        // Кнопки
        $this->add_action_buttons(true, get_string('save_settings', 'block_activity_control'));
    }

    /**
     * Валидация данных формы
     */
    public function validation($data, $files) {
        $errors = [];

        // Проверка: веса должны быть положительными
        $weight_fields = ['cf_weight_assign', 'cf_weight_quiz',
            'cf_weight_resource', 'cf_weight_forum'];
        foreach ($weight_fields as $field) {
            if (isset($data[$field]) && $data[$field] <= 0) {
                $errors[$field] = get_string('err_positive', 'form');
            }
        }

        // Проверка: порог AGT должен быть положительным
        if (isset($data['agt_warning_threshold']) && $data['agt_warning_threshold'] <= 0) {
            $errors['agt_warning_threshold'] = get_string('err_positive', 'form');
        }

        return $errors;
    }
}