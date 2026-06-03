<?php
// classes/form/settings_form.php — единая форма всех настроек плагина.

namespace block_activity_control\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

class settings_form extends \moodleform {

    /** @var array<string, float> */
    private const CF_WEIGHT_DEFAULTS = [
        'cf_weight_assign' => 3.0,
        'cf_weight_quiz' => 2.0,
    ];

    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('header', 'cf_weights',
            get_string('cf_weights', 'block_activity_control'));
        $mform->addElement('static', 'cf_weights_desc', '',
            get_string('cf_weights_desc', 'block_activity_control'));

        foreach (self::CF_WEIGHT_DEFAULTS as $name => $default) {
            $this->add_float_field($mform, $name, $default);
        }

        $mform->addElement('header', 'agt_settings',
            get_string('agt_threshold', 'block_activity_control'));
        $mform->addElement('static', 'agt_threshold_desc', '',
            get_string('agt_threshold_desc', 'block_activity_control'));

        $mform->addElement('text', 'agt_warning_threshold',
            get_string('agt_warning_threshold', 'block_activity_control'),
            ['size' => 6]);
        $mform->setType('agt_warning_threshold', PARAM_INT);
        $mform->setDefault('agt_warning_threshold', $this->get_int_config('agt_warning_threshold', 48));
        $mform->addElement('static', 'agt_warning_threshold_info', '',
            get_string('agt_warning_threshold_desc', 'block_activity_control'));
        $mform->addRule('agt_warning_threshold', null, 'numeric', null, 'client');

        $mform->addElement('header', 'sct_settings',
            get_string('sct_settings', 'block_activity_control'));

        $mform->addElement('text', 'sct_session_threshold',
            get_string('sct_session_threshold', 'block_activity_control'),
            ['size' => 8]);
        $mform->setType('sct_session_threshold', PARAM_INT);
        $mform->setDefault('sct_session_threshold', $this->get_int_config('sct_session_threshold', 1800));
        $mform->addElement('static', 'sct_session_threshold_info', '',
            get_string('sct_session_threshold_desc', 'block_activity_control'));
        $mform->addRule('sct_session_threshold', null, 'numeric', null, 'client');

        $mform->addElement('text', 'ri_risk_threshold',
            get_string('ri_risk_threshold', 'block_activity_control'),
            ['size' => 6]);
        $mform->setType('ri_risk_threshold', PARAM_FLOAT);
        $mform->setDefault('ri_risk_threshold', $this->get_float_config('ri_risk_threshold', 0.4));
        $mform->addElement('static', 'ri_risk_threshold_info', '',
            get_string('ri_risk_threshold_desc', 'block_activity_control'));
        $mform->addRule('ri_risk_threshold', null, 'numeric', null, 'client');

        $mform->addElement('text', 'ri_weight_activity',
            get_string('ri_weight_activity', 'block_activity_control'),
            ['size' => 6]);
        $mform->setType('ri_weight_activity', PARAM_FLOAT);
        $mform->setDefault('ri_weight_activity', $this->get_float_config('ri_weight_activity', 0.4));
        $mform->addElement('static', 'ri_weight_activity_info', '',
            get_string('ri_weight_activity_desc', 'block_activity_control'));
        $mform->addRule('ri_weight_activity', null, 'numeric', null, 'client');

        $mform->addElement('text', 'ri_weight_grade',
            get_string('ri_weight_grade', 'block_activity_control'),
            ['size' => 6]);
        $mform->setType('ri_weight_grade', PARAM_FLOAT);
        $mform->setDefault('ri_weight_grade', $this->get_float_config('ri_weight_grade', 0.6));
        $mform->addElement('static', 'ri_weight_grade_info', '',
            get_string('ri_weight_grade_desc', 'block_activity_control'));
        $mform->addRule('ri_weight_grade', null, 'numeric', null, 'client');

        $this->add_action_buttons(true, get_string('save_settings', 'block_activity_control'));
    }

    /**
     * @param \MoodleQuickForm $mform
     */
    private function add_float_field($mform, string $name, float $default): void {
        $mform->addElement('text', $name,
            get_string($name, 'block_activity_control'),
            ['size' => 6]);
        $mform->setType($name, PARAM_FLOAT);
        $mform->setDefault($name, $this->get_float_config($name, $default));
        $mform->addRule($name, null, 'numeric', null, 'client');
    }

    private function get_float_config(string $name, float $default): float {
        $value = get_config('block_activity_control', $name);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return (float)$value;
    }

    private function get_int_config(string $name, int $default): int {
        $value = get_config('block_activity_control', $name);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return (int)$value;
    }

    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        foreach (array_keys(self::CF_WEIGHT_DEFAULTS) as $field) {
            if (isset($data[$field]) && $data[$field] <= 0) {
                $errors[$field] = get_string('err_positive', 'form');
            }
        }

        if (isset($data['agt_warning_threshold']) && $data['agt_warning_threshold'] <= 0) {
            $errors['agt_warning_threshold'] = get_string('err_positive', 'form');
        }

        if (isset($data['sct_session_threshold']) && $data['sct_session_threshold'] <= 0) {
            $errors['sct_session_threshold'] = get_string('err_positive', 'form');
        }

        if (isset($data['ri_risk_threshold'])
            && ($data['ri_risk_threshold'] < 0 || $data['ri_risk_threshold'] > 1)) {
            $errors['ri_risk_threshold'] = get_string('err_range', 'form', (object)[
                'min' => 0,
                'max' => 1,
            ]);
        }

        $w1 = isset($data['ri_weight_activity']) ? (float)$data['ri_weight_activity'] : 0;
        $w2 = isset($data['ri_weight_grade']) ? (float)$data['ri_weight_grade'] : 0;
        if ($w1 < 0 || $w2 < 0) {
            if ($w1 < 0) {
                $errors['ri_weight_activity'] = get_string('err_positive', 'form');
            }
            if ($w2 < 0) {
                $errors['ri_weight_grade'] = get_string('err_positive', 'form');
            }
        } else if ($w1 <= 0 && $w2 <= 0) {
            $errors['ri_weight_activity'] = get_string('ri_weights_required', 'block_activity_control');
        }

        return $errors;
    }

    /** @return string[] */
    public static function get_config_names(): array {
        return array_merge(
            array_keys(self::CF_WEIGHT_DEFAULTS),
            [
                'agt_warning_threshold',
                'sct_session_threshold',
                'ri_risk_threshold',
                'ri_weight_activity',
                'ri_weight_grade',
            ]
        );
    }
}
