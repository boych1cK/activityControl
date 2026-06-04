// amd/src/reports.js — экспорт отчётов в Excel (SheetJS / xlsx)

define(['jquery'], function($) {
    var xlsxUrl = M.cfg.wwwroot + '/blocks/activity_control/classes/output/js/xlsx.full.min.js';
    var loading = false;
    var loaded = false;

    function loadXlsxLibrary() {
        return new Promise(function(resolve, reject) {
            if (typeof window.XLSX !== 'undefined') {
                loaded = true;
                resolve(window.XLSX);
                return;
            }
            if (loaded) {
                resolve(window.XLSX);
                return;
            }
            if (loading) {
                document.addEventListener('activityControlXlsxReady', function handler() {
                    document.removeEventListener('activityControlXlsxReady', handler);
                    resolve(window.XLSX);
                }, {once: true});
                return;
            }
            loading = true;
            var savedDefine = window.define;
            var savedRequire = window.require;
            window.define = undefined;
            window.require = undefined;
            var script = document.createElement('script');
            script.src = xlsxUrl;
            script.async = true;
            script.onload = function() {
                window.define = savedDefine;
                window.require = savedRequire;
                loading = false;
                loaded = true;
                document.dispatchEvent(new Event('activityControlXlsxReady'));
                resolve(window.XLSX);
            };
            script.onerror = function() {
                window.define = savedDefine;
                window.require = savedRequire;
                loading = false;
                reject(new Error('xlsx.js load failed'));
            };
            document.head.appendChild(script);
        });
    }

    function exportToExcel(config) {
        return loadXlsxLibrary().then(function(XLSX) {
            var aoa = [config.headers].concat(config.rows);
            var ws = XLSX.utils.aoa_to_sheet(aoa);
            var wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, (config.sheetname || 'Report').substring(0, 31));
            var filename = (config.filename || 'report') + '_' +
                new Date().toISOString().slice(0, 10) + '.xlsx';
            XLSX.writeFile(wb, filename);
        });
    }

    return {
        init: function(config) {
            if (!config || !config.rows || !config.rows.length) {
                return;
            }

            $(document).on('click', '.activity-control-export-excel', function() {
                var $btn = $(this);
                if ($btn.prop('disabled')) {
                    return;
                }
                $btn.prop('disabled', true);
                exportToExcel(config).catch(function(err) {
                    window.console.error(err);
                }).finally(function() {
                    $btn.prop('disabled', false);
                });
            });
        }
    };
});
