<?php
// test_teacher_problems.php - CLI скрипт для диагностики проблем преподавателя
define('CLI_SCRIPT', true);
require_once('config.php'); // Поднимаемся на два уровня выше
require_once($CFG->dirroot . '/blocks/activity_control/lib.php');

// ID преподавателя для проверки (укажите нужный)
$teacher_id = 3;  // замените на ID преподавателя, у которого проблемы
$category_id = 0;

// Получаем данные
$teachers = block_activity_control_get_all_teachers_metrics($category_id);

if (empty($teachers)) {
    mtrace("Нет преподавателей или данные не найдены");
    exit(1);
}

// Ищем нужного преподавателя
$teacher = null;
foreach ($teachers as $t) {
    if ($t->id == $teacher_id) {
        $teacher = $t;
        break;
    }
}

if (!$teacher) {
    mtrace("Преподаватель с ID $teacher_id не найден в отчёте");
    exit(1);
}

// Выводим информацию
mtrace("\n=== Преподаватель: " . fullname($teacher) . " (ID: {$teacher->id}) ===");
mtrace("Средний CF: {$teacher->avg_cf}");
mtrace("Средний AGT: {$teacher->avg_agt}");
mtrace("Количество курсов: {$teacher->course_count}");
mtrace("\n--- Проблемы по курсам ---");

mtrace("Нет заданий (assign): " . (empty($teacher->missing_assign_courses) ? "нет" : implode(', ', $teacher->missing_assign_courses)));
mtrace("Нет тестов (quiz):   " . (empty($teacher->missing_quiz_courses) ? "нет" : implode(', ', $teacher->missing_quiz_courses)));
mtrace("Нет форумов (forum): " . (empty($teacher->missing_forum_courses) ? "нет" : implode(', ', $teacher->missing_forum_courses)));
mtrace("Нет ресурсов (resource): " . (empty($teacher->missing_resource_courses) ? "нет" : implode(', ', $teacher->missing_resource_courses)));

// Дополнительно: выводим полный объект для отладки
mtrace("\n--- Полный объект преподавателя (для отладки) ---");
print_r($teacher);

exit(0);