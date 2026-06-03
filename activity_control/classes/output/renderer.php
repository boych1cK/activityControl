<?php
// classes/output/renderer.php

namespace block_activity_control\output;

defined('MOODLE_INTERNAL') || die();

use plugin_renderer_base;
use html_writer;
use moodle_url;

class renderer extends plugin_renderer_base {

    public function render_teachers_report($teachersdata, $filters) {
        $output = $this->header();
        $output .= $this->render_filters($filters, 'teachers');
        $output .= $this->render_teacher_statistics($teachersdata);
        $output .= $this->render_teachers_table($teachersdata);
        $output .= $this->render_agt_chart($teachersdata);
        $output .= $this->footer();
        return $output;
    }

    public function render_students_report($studentsdata, $filters) {
        $output = $this->header();
        $output .= $this->render_filters($filters, 'students');
        $output .= $this->render_student_statistics($studentsdata);
        $output .= $this->render_students_table($studentsdata);
        $output .= $this->render_ri_chart($studentsdata);
        $output .= $this->footer();
        return $output;
    }

    private function render_filters($currentfilters, $reporttype = 'teachers') {
        global $DB;

        $categories = $DB->get_records_select_menu(
            'course_categories',
            'depth = 2',
            null,
            'name',
            'id, name'
        );

        $baseurl = $reporttype === 'students'
            ? '/blocks/activity_control/students_report.php'
            : '/blocks/activity_control/teachers_report.php';

        $filterform = html_writer::start_div('card mb-3 filters-card');
        $filterform .= html_writer::start_div('card-body');
        $filterform .= html_writer::tag('h5', get_string('filters', 'block_activity_control'),
            ['class' => 'card-title']);
        $filterform .= html_writer::start_tag('form', ['method' => 'get', 'class' => 'row g-3']);

        $filterform .= html_writer::start_div('col-md-3');
        $filterform .= html_writer::tag('label', get_string('department', 'block_activity_control'),
            ['class' => 'form-label']);
        $filterform .= html_writer::select($categories, 'category',
            $currentfilters['category'] ?? 0, ['' => get_string('all')],
            ['class' => 'form-select']);
        $filterform .= html_writer::end_div();

        if ($reporttype === 'students') {
            $courses = ['' => get_string('all')];
            $courseparams = [];
            $coursesql = 'id > 1';
            if (!empty($currentfilters['category'])) {
                $coursesql .= ' AND category = :category';
                $courseparams['category'] = $currentfilters['category'];
            }
            $courserecords = $DB->get_records_select_menu('course', $coursesql, $courseparams, 'fullname', 'id, fullname');
            $courses += $courserecords;

            $filterform .= html_writer::start_div('col-md-3');
            $filterform .= html_writer::tag('label', get_string('course', 'block_activity_control'),
                ['class' => 'form-label']);
            $filterform .= html_writer::select($courses, 'course',
                $currentfilters['course'] ?? 0, false, ['class' => 'form-select']);
            $filterform .= html_writer::end_div();

            $filterform .= html_writer::start_div('col-md-2 d-flex align-items-end');
            $filterform .= html_writer::start_div('form-check');
            $filterform .= html_writer::empty_tag('input', [
                'type' => 'checkbox',
                'class' => 'form-check-input',
                'name' => 'riskonly',
                'value' => '1',
                'id' => 'riskonly',
                'checked' => !empty($currentfilters['riskonly']) ? 'checked' : null,
            ]);
            $filterform .= html_writer::tag('label', get_string('risk_group_only', 'block_activity_control'),
                ['class' => 'form-check-label', 'for' => 'riskonly']);
            $filterform .= html_writer::end_div();
            $filterform .= html_writer::end_div();
        } else {
            $filterform .= html_writer::start_div('col-md-3');
            $filterform .= html_writer::tag('label', get_string('agt_warning_threshold', 'block_activity_control'),
                ['class' => 'form-label']);
            $filterform .= html_writer::empty_tag('input', [
                'type' => 'number',
                'name' => 'agt_threshold',
                'value' => $currentfilters['agt_threshold'] ?? '',
                'class' => 'form-control',
                'step' => '1',
                'placeholder' => get_string('hours'),
            ]);
            $filterform .= html_writer::end_div();
        }

        $filterform .= html_writer::start_div('col-md-2 d-flex align-items-end');
        $filterform .= html_writer::empty_tag('input', [
            'type' => 'submit',
            'value' => get_string('filter', 'block_activity_control'),
            'class' => 'btn btn-primary w-100',
        ]);
        $filterform .= html_writer::end_div();

        $filterform .= html_writer::start_div('col-md-2 d-flex align-items-end');
        $filterform .= html_writer::link(
            new moodle_url($baseurl),
            get_string('reset', 'block_activity_control'),
            ['class' => 'btn btn-secondary w-100']
        );
        $filterform .= html_writer::end_div();

        $filterform .= html_writer::end_tag('form');
        $filterform .= html_writer::end_div();
        $filterform .= html_writer::end_div();

        return $filterform;
    }

    private function render_teacher_statistics($teachersdata) {
        if (empty($teachersdata)) {
            return '';
        }

        $threshold = (int)get_config('block_activity_control', 'agt_warning_threshold') ?: 48;
        $avgcf = array_sum(array_column($teachersdata, 'avg_cf')) / count($teachersdata);
        $highagt = array_filter($teachersdata, function($t) use ($threshold) {
            return $t->avg_agt > $threshold;
        });

        return $this->render_stat_cards([
            ['title' => get_string('avg_cf', 'block_activity_control'), 'value' => round($avgcf, 3), 'class' => 'bg-info'],
            ['title' => get_string('teachers_count', 'block_activity_control'), 'value' => count($teachersdata), 'class' => 'bg-success'],
            ['title' => get_string('high_agt', 'block_activity_control'), 'value' => count($highagt), 'class' => 'bg-warning'],
        ]);
    }

    private function render_student_statistics($studentsdata) {
        if (empty($studentsdata)) {
            return '';
        }

        $rithreshold = (float)get_config('block_activity_control', 'ri_risk_threshold') ?: 0.4;
        $avgsct = array_sum(array_column($studentsdata, 'sct')) / count($studentsdata);
        $riskcount = count(array_filter($studentsdata, function($s) use ($rithreshold) {
            return $s->ri < $rithreshold;
        }));
        $zerosctcount = count(array_filter($studentsdata, function($s) {
            return (float)$s->sct <= 0;
        }));

        return $this->render_stat_cards([
            ['title' => get_string('avg_sct', 'block_activity_control'), 'value' => round($avgsct, 1), 'class' => 'bg-info'],
            ['title' => get_string('students_count', 'block_activity_control'), 'value' => count($studentsdata), 'class' => 'bg-success'],
            ['title' => get_string('risk_students_count', 'block_activity_control'), 'value' => $riskcount, 'class' => 'bg-warning'],
            ['title' => get_string('zero_sct_count', 'block_activity_control'), 'value' => $zerosctcount, 'class' => 'bg-danger'],
        ]);
    }

    private function render_stat_cards(array $cards) {
        $colclass = count($cards) >= 4 ? 'col-md-3' : 'col-md-4';
        $stats = html_writer::start_div('row mb-4');
        foreach ($cards as $card) {
            $stats .= html_writer::start_div($colclass);
            $stats .= html_writer::start_div('card text-white stat-card ' . $card['class']);
            $stats .= html_writer::start_div('card-body');
            $stats .= html_writer::tag('h5', $card['title'], ['class' => 'card-title']);
            $stats .= html_writer::tag('p', $card['value'], ['class' => 'card-text display-4']);
            $stats .= html_writer::end_div();
            $stats .= html_writer::end_div();
            $stats .= html_writer::end_div();
        }
        $stats .= html_writer::end_div();
        return $stats;
    }

    private function render_teachers_table($teachersdata) {
        if (empty($teachersdata)) {
            return $this->notification(get_string('no_data', 'block_activity_control'), 'warning');
        }

        $threshold = (int)get_config('block_activity_control', 'agt_warning_threshold') ?: 48;
        $table = new \html_table();
        $table->id = 'teachers-table';
        $table->class = 'table table-striped table-hover';
        $table->head = [
            get_string('teacher', 'block_activity_control'),
            get_string('department', 'block_activity_control'),
            get_string('courses_count', 'block_activity_control'),
            get_string('avg_cf', 'block_activity_control'),
            get_string('avg_agt_hours', 'block_activity_control'),
            get_string('status', 'block_activity_control'),
            get_string('course_problems', 'block_activity_control'),
        ];
        $table->data = [];

        foreach ($teachersdata as $teacher) {
            $agtclass = $teacher->avg_agt > $threshold ? 'text-danger' : 'text-success';
            $statustext = $teacher->avg_agt > $threshold
                ? get_string('critical', 'block_activity_control')
                : get_string('normal', 'block_activity_control');

            $problemtexts = [];
            if (!empty($teacher->missing_assign_courses)) {
                $problemtexts[] = get_string('missing_assign_in', 'block_activity_control') . ': ' .
                    implode(', ', $teacher->missing_assign_courses);
            }
            if (!empty($teacher->missing_quiz_courses)) {
                $problemtexts[] = get_string('missing_quiz_in', 'block_activity_control') . ': ' .
                    implode(', ', $teacher->missing_quiz_courses);
            }
            if (!empty($teacher->missing_forum_courses)) {
                $problemtexts[] = get_string('missing_forum_in', 'block_activity_control') . ': ' .
                    implode(', ', $teacher->missing_forum_courses);
            }
            if (!empty($teacher->missing_resource_courses)) {
                $problemtexts[] = get_string('missing_resource_in', 'block_activity_control') . ': ' .
                    implode(', ', $teacher->missing_resource_courses);
            }

            if (!empty($problemtexts)) {
                $problemicon = html_writer::tag('span', '⚠️', [
                    'class' => 'problem-icon',
                    'data-toggle' => 'tooltip',
                    'title' => implode("\n", $problemtexts),
                    'style' => 'cursor: help; font-size: 1.2rem;',
                ]);
            } else {
                $problemicon = html_writer::tag('span', '✓', ['class' => 'text-success']);
            }

            $table->data[] = [
                fullname($teacher),
                $teacher->department_name ?? '-',
                $teacher->course_count,
                number_format($teacher->avg_cf, 3),
                html_writer::tag('span', number_format($teacher->avg_agt, 1), ['class' => $agtclass]),
                html_writer::tag('span', $statustext, ['class' => $agtclass]),
                $problemicon,
            ];
        }

        $this->page->requires->js_call_amd('core/tooltip', 'init');
        return html_writer::table($table);
    }

    private function render_students_table($studentsdata) {
        if (empty($studentsdata)) {
            return $this->notification(get_string('no_data', 'block_activity_control'), 'warning');
        }

        $rithreshold = (float)get_config('block_activity_control', 'ri_risk_threshold') ?: 0.4;
        $table = new \html_table();
        $table->id = 'students-table';
        $table->class = 'table table-striped table-hover';
        $table->head = [
            get_string('student', 'block_activity_control'),
            get_string('group', 'block_activity_control'),
            get_string('course', 'block_activity_control'),
            get_string('department', 'block_activity_control'),
            get_string('sct_hours', 'block_activity_control'),
            get_string('risk_index', 'block_activity_control'),
            get_string('status', 'block_activity_control'),
            get_string('risk_reason', 'block_activity_control'),
        ];
        $table->data = [];

        foreach ($studentsdata as $student) {
            $isrisk = $student->ri < $rithreshold;
            $zerosct = (float)$student->sct <= 0;
            $statusclass = $isrisk ? 'text-danger' : 'text-success';
            $statustext = $isrisk
                ? get_string('risk', 'block_activity_control')
                : get_string('normal', 'block_activity_control');

            $sctclass = $zerosct ? 'text-warning fw-bold sct-zero' : '';
            $sctcell = html_writer::tag(
                'span',
                number_format($student->sct, 1),
                [
                    'class' => $sctclass,
                    'title' => $zerosct ? get_string('sct_zero_warning', 'block_activity_control') : '',
                ]
            );

            $rowindex = count($table->data);
            $table->data[] = [
                fullname($student),
                $student->groupname ?? '-',
                $student->coursename,
                $student->categoryname ?? '-',
                $sctcell,
                number_format($student->ri, 3),
                html_writer::tag('span', $statustext, ['class' => $statusclass]),
                $isrisk
                    ? block_activity_control_get_student_risk_reason($student)
                    : ($zerosct ? get_string('sct_zero_warning', 'block_activity_control') : '-'),
            ];
            if ($zerosct) {
                $table->rowclasses[$rowindex] = 'sct-zero-row';
            }
        }

        return html_writer::table($table);
    }

    private function render_agt_chart($teachersdata) {
        if (empty($teachersdata)) {
            return '';
        }

        $intervals = ['0-24' => 0, '24-48' => 0, '48-72' => 0, '72-96' => 0, '96+' => 0];
        foreach ($teachersdata as $teacher) {
            $agt = $teacher->avg_agt;
            if ($agt <= 24) {
                $intervals['0-24']++;
            } else if ($agt <= 48) {
                $intervals['24-48']++;
            } else if ($agt <= 72) {
                $intervals['48-72']++;
            } else if ($agt <= 96) {
                $intervals['72-96']++;
            } else {
                $intervals['96+']++;
            }
        }

        return $this->render_chart_card(
            get_string('agt_distribution', 'block_activity_control'),
            array_keys($intervals),
            array_values($intervals),
            get_string('teachers_count', 'block_activity_control'),
            get_string('agt_intervals', 'block_activity_control')
        );
    }

    private function render_ri_chart($studentsdata) {
        if (empty($studentsdata)) {
            return '';
        }

        $intervals = ['0-0.2' => 0, '0.2-0.4' => 0, '0.4-0.6' => 0, '0.6-0.8' => 0, '0.8-1.0' => 0];
        foreach ($studentsdata as $student) {
            $ri = $student->ri;
            if ($ri < 0.2) {
                $intervals['0-0.2']++;
            } else if ($ri < 0.4) {
                $intervals['0.2-0.4']++;
            } else if ($ri < 0.6) {
                $intervals['0.4-0.6']++;
            } else if ($ri < 0.8) {
                $intervals['0.6-0.8']++;
            } else {
                $intervals['0.8-1.0']++;
            }
        }

        return $this->render_chart_card(
            get_string('ri_distribution', 'block_activity_control'),
            array_keys($intervals),
            array_values($intervals),
            get_string('students_count', 'block_activity_control'),
            get_string('ri_intervals', 'block_activity_control')
        );
    }

    /**
     * Универсальный bar-chart через локальный Chart.js (обход конфликта AMD в Moodle)
     */
    private function render_chart_card($title, array $labels, array $values, $ylabel, $xlabel) {
        $chartid = 'activity-control-chart-' . uniqid();
        $charturl = (new moodle_url('/blocks/activity_control/classes/output/js/chart.umd.min.js'))->out(false);

        $html = html_writer::start_div('card mt-4');
        $html .= html_writer::start_div('card-body');
        $html .= html_writer::tag('h5', $title, ['class' => 'card-title']);
        $html .= html_writer::tag('canvas', '', [
            'id' => $chartid,
            'class' => 'activity-control-chart-canvas',
            'style' => 'max-height: 400px; width: 100%;',
        ]);

        $labelsjson = json_encode($labels);
        $valuesjson = json_encode($values);
        $datasetlabel = json_encode($ylabel);
        $xlabeljson = json_encode($xlabel);
        $ylabeljson = json_encode($ylabel);

        $js = <<<JS
(function() {
    var chartId = '{$chartid}';
    var chartUrl = '{$charturl}';
    var labels = {$labelsjson};
    var values = {$valuesjson};
    var datasetLabel = {$datasetlabel};
    var xTitle = {$xlabeljson};
    var yTitle = {$ylabeljson};
    var chartInstance = null;

    function getChartConstructor() {
        if (typeof window.Chart === 'function') {
            return window.Chart;
        }
        if (window.Chart && typeof window.Chart.Chart === 'function') {
            return window.Chart.Chart;
        }
        return null;
    }

    function renderChart() {
        var canvas = document.getElementById(chartId);
        if (!canvas) {
            return;
        }
        var ChartConstructor = getChartConstructor();
        if (!ChartConstructor) {
            loadChartLibrary(renderChart);
            return;
        }
        var ctx = canvas.getContext('2d');
        if (chartInstance) {
            chartInstance.destroy();
        }
        chartInstance = new ChartConstructor(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: datasetLabel,
                    data: values,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: yTitle }
                    },
                    x: {
                        title: { display: true, text: xTitle }
                    }
                }
            }
        });
    }

    function loadChartLibrary(callback) {
        if (window.__activityControlChartLoading) {
            document.addEventListener('activityControlChartReady', callback, { once: true });
            return;
        }
        if (getChartConstructor()) {
            callback();
            return;
        }
        window.__activityControlChartLoading = true;
        var savedDefine = window.define;
        var savedRequire = window.require;
        window.define = undefined;
        window.require = undefined;
        var script = document.createElement('script');
        script.src = chartUrl;
        script.async = true;
        script.onload = function() {
            window.define = savedDefine;
            window.require = savedRequire;
            window.__activityControlChartLoading = false;
            document.dispatchEvent(new Event('activityControlChartReady'));
            callback();
        };
        script.onerror = function() {
            window.define = savedDefine;
            window.require = savedRequire;
            window.__activityControlChartLoading = false;
            console.error('Chart.js load failed');
        };
        document.head.appendChild(script);
    }

    function start() {
        loadChartLibrary(renderChart);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
JS;

        $html .= html_writer::script($js);
        $html .= html_writer::end_div();
        $html .= html_writer::end_div();

        return $html;
    }
}
