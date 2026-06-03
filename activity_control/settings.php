<?php
// settings.php — пункт «Настройки плагина» в админке (все параметры на одной странице).

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $ADMIN->add('blocksettings', new admin_externalpage(
        'block_activity_control_settings',
        get_string('pluginname', 'block_activity_control'),
        new moodle_url('/blocks/activity_control/settings_page.php'),
        'block/activity_control:configure'
    ));
}
