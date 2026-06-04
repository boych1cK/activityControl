<?php
// block_activity_control.php
defined('MOODLE_INTERNAL') || die();

class block_activity_control extends block_base {

    /**
     * Инициализация блока.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_activity_control');
    }

    /**
     * Отображение ссылок на страницы отчётов.
     */
    public function get_content() {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';
        $this->content->footer = '';

        // Проверяем права доступа
        if (!has_capability('block/activity_control:viewreports', $this->context)) {
            $this->content->text = $OUTPUT->notification(get_string('accessdenied', 'error'), 'error');
            return $this->content;
        }

        // Формируем ссылки на страницы отчётов
        $renderer = $this->page->get_renderer('block_activity_control');

        $links = [];

        $links[] = html_writer::link(
            new moodle_url('/blocks/activity_control/students_report.php'),
            get_string('students_report', 'block_activity_control'),
            ['class' => 'btn btn-primary w-100 mb-2']
        );

        $links[] = html_writer::link(
            new moodle_url('/blocks/activity_control/teachers_report.php'),
            get_string('teachers_report', 'block_activity_control'),
            ['class' => 'btn btn-primary w-100 mb-2']
        );

        // Ссылка на настройки (только для администраторов)
        if (has_capability('block/activity_control:configure', $this->context)) {
            $links[] = html_writer::link(
                new moodle_url('/blocks/activity_control/settings_page.php'),
                get_string('settings', 'block_activity_control'),
                ['class' => 'btn btn-secondary w-100']
            );
        }

        $this->content->text = html_writer::div(implode('', $links), 'activity-control-links');

        return $this->content;
    }

    /**
     * Разрешаем множественные экземпляры блока.
     */
    public function instance_allow_multiple() {
        return false;
    }

    /**
     * Блок имеет глобальную конфигурацию.
     */
    public function has_config() {
        return true;
    }
}