<?php
// db/access.php
// Определение прав доступа для плагина

defined('MOODLE_INTERNAL') || die();

$capabilities = [

    // Право на просмотр отчётов
    'block/activity_control:viewreports' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'manager' => CAP_ALLOW,
            'admin' => CAP_ALLOW,
        ],
    ],

    // Право на настройку плагина
    'block/activity_control:configure' => [
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'admin' => CAP_ALLOW,
        ],
    ],
];