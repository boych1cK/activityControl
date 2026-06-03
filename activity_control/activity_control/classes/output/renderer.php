<?php
// classes/output/renderer.php
// Рендерер для отображения страниц плагина

namespace block_activity_control\output;

defined('MOODLE_INTERNAL') || die();

use plugin_renderer_base;
use html_writer;
use moodle_url;

class renderer extends plugin_renderer_base {

    /**
     * Полная страница отчёта по преподавателям
     */
    public function render_teachers_report($teachers_data, $filters) {
        $output = '';
        $output .= $this->header();

        $output .= $this->heading(get_string('teachers_report', 'block_activity_control'));

        // Форма фильтров
        $output .= $this->render_filters($filters);

        // Статистические карточки
        $output .= $this->render_statistics($teachers_data);

        // Таблица с данными
        $output .= $this->render_teachers_table($teachers_data);

        // График распределения AGT
        $output .= $this->render_agt_chart($teachers_data);

        $output .= $this->footer();
        return $output;
    }

    /**
     * Форма фильтрации
     */
    private function render_filters($current_filters) {
        global $DB;

        // Получаем категории курсов (кафедры)
        $categories = $DB->get_records_select_menu(
            'course_categories',
            'depth = 2',
            null,
            'name',
            'id, name'
        );

        $filter_form = html_writer::start_div('card mb-3');
        $filter_form .= html_writer::start_div('card-body');
        $filter_form .= html_writer::tag('h5', get_string('filters', 'block_activity_control'),
            ['class' => 'card-title']);

        $filter_form .= html_writer::start_tag('form', ['method' => 'get', 'class' => 'row g-3']);

        // Фильтр по кафедре
        $filter_form .= html_writer::start_div('col-md-4');
        $filter_form .= html_writer::tag('label', get_string('department', 'block_activity_control'),
            ['class' => 'form-label']);
        $filter_form .= html_writer::select($categories, 'category',
            $current_filters['category'] ?? 0, ['' => get_string('all')],
            ['class' => 'form-select']);
        $filter_form .= html_writer::end_div();

        // Фильтр по порогу AGT
        $filter_form .= html_writer::start_div('col-md-3');
        $filter_form .= html_writer::tag('label', get_string('agt_warning_threshold', 'block_activity_control'),
            ['class' => 'form-label']);
        $filter_form .= html_writer::empty_tag('input', [
            'type' => 'number',
            'name' => 'agt_threshold',
            'value' => $current_filters['agt_threshold'] ?? '',
            'class' => 'form-control',
            'step' => '1',
            'placeholder' => get_string('hours')
        ]);
        $filter_form .= html_writer::end_div();

        // Кнопки
        $filter_form .= html_writer::start_div('col-md-2 d-flex align-items-end');
        $filter_form .= html_writer::empty_tag('input', [
            'type' => 'submit',
            'value' => get_string('filter', 'block_activity_control'),
            'class' => 'btn btn-primary w-100'
        ]);
        $filter_form .= html_writer::end_div();

        $filter_form .= html_writer::start_div('col-md-2 d-flex align-items-end');
        // Исправлен путь: убрано "pages/"
        $filter_form .= html_writer::link(
            new moodle_url('/blocks/activity_control/teachers_report.php'),
            get_string('reset', 'block_activity_control'),
            ['class' => 'btn btn-secondary w-100']
        );
        $filter_form .= html_writer::end_div();

        $filter_form .= html_writer::end_tag('form');
        $filter_form .= html_writer::end_div();
        $filter_form .= html_writer::end_div();

        return $filter_form;
    }

    /**
     * Статистические карточки
     */
    private function render_statistics($teachers_data) {
        if (empty($teachers_data)) {
            return '';
        }

        // $teachers_data - массив объектов, используем -> для доступа к свойствам
        $avg_cf = array_sum(array_column($teachers_data, 'avg_cf')) / count($teachers_data);
        $high_agt = array_filter($teachers_data, function($t) {
            return $t->avg_agt > 48;
        });

        $stats = html_writer::start_div('row mb-4');

        // Карточка: средний CF
        $stats .= html_writer::start_div('col-md-4');
        $stats .= html_writer::start_div('card text-white bg-info stat-card');
        $stats .= html_writer::start_div('card-body');
        $stats .= html_writer::tag('h5', get_string('avg_cf', 'block_activity_control'),
            ['class' => 'card-title']);
        $stats .= html_writer::tag('p', round($avg_cf, 3), ['class' => 'card-text display-4']);
        $stats .= html_writer::end_div();
        $stats .= html_writer::end_div();
        $stats .= html_writer::end_div();

        // Карточка: количество преподавателей
        $stats .= html_writer::start_div('col-md-4');
        $stats .= html_writer::start_div('card text-white bg-success stat-card');
        $stats .= html_writer::start_div('card-body');
        $stats .= html_writer::tag('h5', get_string('teachers_count', 'block_activity_control'),
            ['class' => 'card-title']);
        $stats .= html_writer::tag('p', count($teachers_data), ['class' => 'card-text display-4']);
        $stats .= html_writer::end_div();
        $stats .= html_writer::end_div();
        $stats .= html_writer::end_div();

        // Карточка: преподаватели с высоким AGT
        $stats .= html_writer::start_div('col-md-4');
        $stats .= html_writer::start_div('card text-white bg-warning stat-card');
        $stats .= html_writer::start_div('card-body');
        $stats .= html_writer::tag('h5', get_string('high_agt', 'block_activity_control'),
            ['class' => 'card-title']);
        $stats .= html_writer::tag('p', count($high_agt), ['class' => 'card-text display-4']);
        $stats .= html_writer::end_div();
        $stats .= html_writer::end_div();
        $stats .= html_writer::end_div();

        $stats .= html_writer::end_div();
        return $stats;
    }

    /**
     * Таблица преподавателей
     */
    private function render_teachers_table($teachers_data) {
        if (empty($teachers_data)) {
            return $this->notification(get_string('no_data', 'block_activity_control'), 'warning');
        }

        $threshold = get_config('block_activity_control', 'agt_warning_threshold') ?: 48;

        $table = new \html_table();
        $table->id = 'teachers-table';
        $table->class = 'table table-striped table-hover';
        $table->head = [
            get_string('teacher', 'block_activity_control'),
            get_string('department', 'block_activity_control'),
            get_string('courses_count', 'block_activity_control'),
            get_string('avg_cf', 'block_activity_control'),
            get_string('avg_agt_hours', 'block_activity_control'),
            get_string('status', 'block_activity_control')
        ];

        $table->data = [];
        foreach ($teachers_data as $teacher) {
            // Доступ к свойствам объекта через ->
            $agt_class = $teacher->avg_agt > $threshold ? 'text-danger' : 'text-success';
            $status_text = $teacher->avg_agt > $threshold ?
                get_string('critical', 'block_activity_control') :
                get_string('normal', 'block_activity_control');

            $table->data[] = [
                fullname($teacher),  // $teacher уже объект, не нужно (object)
                $teacher->department_name ?? '-',  // если поле не выбрано, будет '-'
                $teacher->course_count,
                number_format($teacher->avg_cf, 3),
                html_writer::tag('span', number_format($teacher->avg_agt, 1), ['class' => $agt_class]),
                html_writer::tag('span', $status_text, ['class' => $agt_class])
            ];
        }

        return html_writer::table($table);
    }

    /**
     * График распределения AGT (Chart.js с обходом конфликта AMD)
     */
    private function render_agt_chart($teachers_data) {
        if (empty($teachers_data)) {
            return '';
        }

        // Подсчёт интервалов
        $intervals = ['0-24' => 0, '24-48' => 0, '48-72' => 0, '72-96' => 0, '96+' => 0];
        foreach ($teachers_data as $teacher) {
            $agt = $teacher->avg_agt;
            if ($agt <= 24) $intervals['0-24']++;
            elseif ($agt <= 48) $intervals['24-48']++;
            elseif ($agt <= 72) $intervals['48-72']++;
            elseif ($agt <= 96) $intervals['72-96']++;
            else $intervals['96+']++;
        }

        $chart_html = html_writer::start_div('card mt-4');
        $chart_html .= html_writer::start_div('card-body');
        $chart_html .= html_writer::tag('h5', get_string('agt_distribution', 'block_activity_control'),
            ['class' => 'card-title']);

        $chart_id = 'agt-chart-' . uniqid();
        $chart_html .= html_writer::tag('canvas', '', ['id' => $chart_id, 'style' => 'height: 400px; width: 100%;']);

        $labels_json = json_encode(array_keys($intervals));
        $values_json = json_encode(array_values($intervals));
        $chart_js_url = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';

        $js = "
    (function() {
        var chartId = '{$chart_id}';
        var labels = {$labels_json};
        var values = {$values_json};
        var chartInstance = null;
        var chartLoading = false;

        function renderChart() {
            var ctx = document.getElementById(chartId).getContext('2d');
            if (chartInstance) {
                chartInstance.destroy();
            }
            chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: '" . addslashes(get_string('teachers_count', 'block_activity_control')) . "',
                        data: values,
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: '" . addslashes(get_string('teachers_count', 'block_activity_control')) . "' } },
                        x: { title: { display: true, text: '" . addslashes(get_string('agt_intervals', 'block_activity_control')) . "' } }
                    }
                }
            });
        }

        if (typeof Chart !== 'undefined') {
            renderChart();
            return;
        }

        if (chartLoading) return;
        chartLoading = true;

        // Обходим AMD-регистрацию: временно удаляем window.define
        var originalDefine = window.define;
        window.define = undefined;

        var script = document.createElement('script');
        script.src = '{$chart_js_url}';
        script.onload = function() {
            window.define = originalDefine;
            // Небольшая задержка для гарантии инициализации Chart
            setTimeout(renderChart, 50);
        };
        script.onerror = function() {
            window.define = originalDefine;
            console.error('Не удалось загрузить Chart.js');
        };
        document.head.appendChild(script);
    })();
    ";

        $chart_html .= html_writer::script($js);
        $chart_html .= html_writer::end_div();
        $chart_html .= html_writer::end_div();

        return $chart_html;
    }
}