<?php
// settings.php
// Добавляет страницу настроек плагина в административный интерфейс Moodle

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    // Создаём новую страницу настроек в разделе "Плагины → Блоки"
    $settings = new admin_settingpage(
        'block_activity_control_settings',
        get_string('pluginname', 'block_activity_control')
    );

    // Добавляем заголовок секции для весов CF
    $settings->add(new admin_setting_heading(
        'block_activity_control/cf_weights_heading',
        get_string('cf_weights', 'block_activity_control'),
        get_string('cf_weights_desc', 'block_activity_control')
    ));

    // Настройка: вес для заданий (assign)
    $settings->add(new admin_setting_configtext(
        'block_activity_control/cf_weight_assign',
        get_string('cf_weight_assign', 'block_activity_control'),
        get_string('cf_weight_assign_desc', 'block_activity_control'),
        3.0,
        PARAM_FLOAT
    ));

    // Настройка: вес для тестов (quiz)
    $settings->add(new admin_setting_configtext(
        'block_activity_control/cf_weight_quiz',
        get_string('cf_weight_quiz', 'block_activity_control'),
        get_string('cf_weight_quiz_desc', 'block_activity_control'),
        2.0,
        PARAM_FLOAT
    ));

    // Настройка: вес для ресурсов (resource - файлы, страницы)
    $settings->add(new admin_setting_configtext(
        'block_activity_control/cf_weight_resource',
        get_string('cf_weight_resource', 'block_activity_control'),
        get_string('cf_weight_resource_desc', 'block_activity_control'),
        1.0,
        PARAM_FLOAT
    ));

    // Настройка: вес для форумов
    $settings->add(new admin_setting_configtext(
        'block_activity_control/cf_weight_forum',
        get_string('cf_weight_forum', 'block_activity_control'),
        get_string('cf_weight_forum_desc', 'block_activity_control'),
        1.5,
        PARAM_FLOAT
    ));

    // Заголовок секции для порогов AGT
    $settings->add(new admin_setting_heading(
        'block_activity_control/agt_threshold_heading',
        get_string('agt_threshold', 'block_activity_control'),
        get_string('agt_threshold_desc', 'block_activity_control')
    ));

    // Настройка: пороговое значение AGT в часах
    $settings->add(new admin_setting_configtext(
        'block_activity_control/agt_warning_threshold',
        get_string('agt_warning_threshold', 'block_activity_control'),
        get_string('agt_warning_threshold_desc', 'block_activity_control'),
        48,
        PARAM_INT
    ));

    // Регистрируем страницу настроек
    $ADMIN->add('blocksettings', $settings);
}