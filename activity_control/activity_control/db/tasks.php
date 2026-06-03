<?php
// db/tasks.php
// Регистрация фоновых задач для cron

defined('MOODLE_INTERNAL') || die();

$tasks = [
    [
        'classname' => 'block_activity_control\task\update_metrics',
        'blocking' => 0,
        'minute' => '0',
        'hour' => '2',
        'day' => '*',
        'month' => '*',
        'dayofweek' => '*',
        'disabled' => 0
    ]
];