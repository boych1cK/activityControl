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
$string['high_agt'] = 'Высокий AGT (>48 ч)';

// Настройки CF
$string['cf_weights'] = 'Весовые коэффициенты CF';
$string['cf_weights_desc'] = 'Настройка весов для различных типов элементов курса';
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
$string['updatemetrics'] = 'Обновление метрик преподавателей';
$string['changessaved'] = 'Настройки сохранены';

// Кнопки
$string['save_settings'] = 'Сохранить настройки';
$string['export_csv'] = 'Экспорт в CSV';
$string['export_excel'] = 'Экспорт в Excel';

// Ошибки
$string['err_positive'] = 'Значение должно быть положительным числом';