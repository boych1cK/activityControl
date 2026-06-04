<?php
// lang/ru/block_activity_control.php
// Языковые строки для русской локализации

defined('MOODLE_INTERNAL') || die();

// Основное название плагина (обязательно!)
$string['pluginname'] = 'Контроль деятельности пользователей';

// Права доступа
$string['activity_control:viewreports'] = 'Просмотр отчётов по активности';
$string['activity_control:configure'] = 'Настройка плагина контроля активности';

// Названия страниц и вкладок
$string['teachers_report'] = 'Отчёт по преподавателям';
$string['students_report'] = 'Активность студентов';
$string['student'] = 'Студент';
$string['group'] = 'Группа';
$string['course'] = 'Курс';
$string['sct_hours'] = 'SCT (часы)';
$string['risk_index'] = 'Индекс риска (RI)';
$string['avg_sct'] = 'Средний SCT (ч)';
$string['students_count'] = 'Количество студентов';
$string['risk_students_count'] = 'В группе риска';
$string['risk'] = 'Риск';
$string['risk_group_only'] = 'Только группа риска';
$string['ri_distribution'] = 'Распределение RI';
$string['ri_intervals'] = 'Интервалы RI';
$string['risk_reason'] = 'Причина';
$string['risk_reason_activity'] = 'Низкая активность';
$string['risk_reason_grade'] = 'Низкая успеваемость';
$string['risk_reason_both'] = 'Низкая активность и успеваемость';
$string['risk_reason_other'] = 'Низкий суммарный RI';
$string['risk_reason_no_logs'] = 'Нет активности в логах курса (SCT = 0)';
$string['sct_zero_warning'] = 'Нет зафиксированной активности в курсе (SCT = 0)';
$string['zero_sct_count'] = 'Без активности (SCT = 0)';
$string['metrics_updated'] = 'Метрики обновлены';
$string['hours'] = 'часы';
$string['all'] = 'Все';
$string['settings'] = 'Настройки';
$string['filters'] = 'Фильтры';
$string['reset'] = 'Сбросить';
$string['filter'] = 'Применить';

// Метрики
$string['course_fullness'] = 'Наполненность курса (CF)';
$string['avg_grading_time'] = 'Среднее время проверки (AGT)';
$string['avg_agt_hours'] = 'Среднее AGT (часы)';
$string['avg_cf'] = 'Средний CF';
$string['teachers_count'] = 'Количество преподавателей';
$string['courses_count'] = 'Количество курсов';
$string['avg_cf_all'] = 'Средний CF по всем курсам';
$string['total_teachers'] = 'Всего преподавателей';

// Статусы
$string['normal'] = 'Норма';
$string['critical'] = 'Критично';
$string['high_agt'] = 'Высокий AGT (>168 ч)';

// Настройки CF
$string['cf_weights'] = 'Весовые коэффициенты CF';
$string['cf_weights_desc'] = 'Веса только для заданий и тестов (расчёт CF). В отчёте преподавателей предупреждение, если в курсе нет задания, теста, форума или ресурса.';
$string['cf_weight_assign'] = 'Вес задания';
$string['cf_weight_assign_desc'] = 'Вес для элементов типа "Задание" при расчёте CF';
$string['cf_weight_quiz'] = 'Вес теста';
$string['cf_weight_quiz_desc'] = 'Вес для элементов типа "Тест" при расчёте CF';
$string['cf_weight_resource'] = 'Вес ресурса';
$string['cf_weight_resource_desc'] = 'Вес для элементов типа "Ресурс" (файлы, страницы) при расчёте CF';
$string['cf_weight_forum'] = 'Вес форума';
$string['cf_weight_forum_desc'] = 'Вес для элементов типа "Форум" при расчёте CF';
$string['cf_weight_page'] = 'Вес страницы';
$string['cf_weight_page_desc'] = 'Вес для элементов типа "Страница" при расчёте CF';
$string['cf_weight_folder'] = 'Вес папки';
$string['cf_weight_folder_desc'] = 'Вес для элементов типа "Папка" при расчёте CF';
$string['cf_weight_url'] = 'Вес ссылки';
$string['cf_weight_url_desc'] = 'Вес для элементов типа "Ссылка" при расчёте CF';

// Настройки AGT
$string['agt_threshold'] = 'Пороговое значение AGT';
$string['agt_threshold_desc'] = 'Максимально допустимое среднее время проверки (в часах)';
$string['agt_warning_threshold'] = 'Порог предупреждения (часы)';
$string['agt_warning_threshold_desc'] = 'Преподаватели со средним временем проверки выше этого порога будут подсвечиваться красным';
$string['agt_threshold_filter'] = 'Порог AGT (часы)';

// Детализация
$string['details'] = 'Детали';
$string['course_details'] = 'Детали по курсам';
$string['graded_count'] = 'Проверенных работ';
$string['last_update'] = 'Последнее обновление';
$string['overdue_count'] = 'Просроченных работ';

// Таблица
$string['teacher'] = 'Преподаватель';
$string['department'] = 'Кафедра';
$string['status'] = 'Статус';
$string['actions'] = 'Действия';
$string['teachers_list'] = 'Список преподавателей';

// График
$string['agt_distribution'] = 'Распределение AGT';
$string['agt_intervals'] = 'Интервалы AGT (часы)';

// Сообщения
$string['accessdenied'] = 'Доступ запрещён. У вас нет прав для просмотра этой страницы.';
$string['no_data'] = 'Нет данных для выбранных фильтров.';
$string['updatemetrics'] = 'Обновление метрик плагина';
$string['sct_settings'] = 'Метрики студентов (SCT, RI)';
$string['sct_session_threshold'] = 'Порог сессии SCT (сек)';
$string['sct_session_threshold_desc'] = 'Максимальный интервал между событиями в логе в одной сессии (по умолчанию 1800 = 30 мин)';
$string['ri_risk_threshold'] = 'Порог RI для группы риска';
$string['ri_risk_threshold_desc'] = 'Студент в группе риска, если RI ниже этого значения (0–1)';
$string['ri_weight_activity'] = 'Вес активности (w1)';
$string['ri_weight_activity_desc'] = 'Вес нормированного SCT в формуле RI';
$string['ri_weight_grade'] = 'Вес успеваемости (w2)';
$string['ri_weight_grade_desc'] = 'Вес нормированной оценки в формуле RI';
$string['changessaved'] = 'Настройки сохранены';
$string['ri_weights_required'] = 'Укажите хотя бы один положительный вес (w1 или w2)';

// Кнопки
$string['save_settings'] = 'Сохранить настройки';
$string['export_csv'] = 'Экспорт в CSV';
$string['export_excel'] = 'Экспорт в Excel';

// Ошибки
$string['err_positive'] = 'Значение должно быть положительным числом';

$string['course_problems'] = 'Проблемы';
$string['missing_forum_in'] = 'Нет форума в курсе';
$string['missing_resource_in'] = 'Нет ресурсов в курсе';
$string['missing_assign_in'] = 'Нет заданий';
$string['missing_quiz_in'] = 'Нет тестов';