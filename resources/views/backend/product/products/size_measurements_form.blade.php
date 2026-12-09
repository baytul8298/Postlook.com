@php
    $smColumns = ['Collar', 'Chest (round)', 'Length', 'Sleeve'];
    $smRows = [];
    $smNote = 'Expected Deviation < 3%';

    if (isset($product) && $product) {
        $smNote = $product->size_chart_note ?: $smNote;
        $existingMeasurements = $product->sizeMeasurements()->get();
        if ($existingMeasurements->isNotEmpty()) {
            $smColumns = is_array($product->size_chart_columns) && !empty($product->size_chart_columns)
                ? array_values($product->size_chart_columns)
                : array_keys($existingMeasurements->first()->measurements_in ?? $smColumns);
            foreach ($existingMeasurements as $m) {
                $smRows[] = [
                    'size' => $m->size_label,
                    'in' => $m->measurements_in ?? [],
                    'cm' => $m->measurements_cm ?? [],
                ];
            }
        }
    }

    $sizeGuidesJson = \App\SizeGuide::where('status', 1)->get()->mapWithKeys(function ($sg) {
        $rawCols = is_array($sg->columns_json) ? $sg->columns_json : [];
        $cols = count($rawCols) > 1 ? array_slice($rawCols, 1) : $rawCols;
        $rows = [];
        foreach ($sg->rows_json ?? [] as $r) {
            if (!is_array($r) || empty($r)) continue;
            $rows[] = [
                'size' => (string) ($r[0] ?? ''),
                'vals' => array_slice($r, 1),
                'unit' => strtolower((string) $sg->unit),
            ];
        }
        return [$sg->id => [
            'columns' => array_values($cols),
            'rows' => $rows,
            'note' => $sg->fit_note ?: 'Expected Deviation < 3%',
        ]];
    });
@endphp

<div class="mb-3" id="size-measurements-wrapper">
    <input type="hidden" name="size_measurements_field_present" value="1">
    <label class="d-block mb-2" style="font-weight: 600; font-size: 13px; color: #1b1b28;">
        {{ translate('Size-wise Measurements') }}
        <small class="d-block text-muted font-weight-normal">{{ translate('Dynamic size chart (INCH & CM)') }}</small>
    </label>
    <div class="w-100">
        <div class="border rounded p-3 bg-light">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 8px;">
                <div class="d-flex flex-wrap" style="gap: 6px;">
                    <button type="button" class="btn btn-xs btn-soft-primary" onclick="smSyncFromAttributes()">
                        <i class="las la-sync"></i> {{ translate('Sync Sizes from Attributes') }}
                    </button>
                    <button type="button" class="btn btn-xs btn-soft-info" onclick="smLoadFromSizeGuide()">
                        <i class="las la-ruler-combined"></i> {{ translate('Load from Size Guide') }}
                    </button>
                    <div class="btn-group">
                        <button type="button" class="btn btn-xs btn-soft-secondary dropdown-toggle" data-toggle="dropdown">
                            {{ translate('Presets') }}
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="javascript:void(0)" onclick="smApplyPreset(['Collar','Chest (round)','Length','Sleeve'])">Shirt (Collar, Chest (round), Length, Sleeve)</a>
                            <a class="dropdown-item" href="javascript:void(0)" onclick="smApplyPreset(['Chest','Shoulder','Length'])">Tops (Chest, Shoulder, Length)</a>
                            <a class="dropdown-item" href="javascript:void(0)" onclick="smApplyPreset(['Waist','Hip','Inseam'])">Trousers (Waist, Hip, Inseam)</a>
                        </div>
                    </div>
                </div>
                <div class="d-flex" style="gap: 6px;">
                    <button type="button" class="btn btn-xs btn-outline-dark" onclick="smAddColumn()">+ {{ translate('Add Column') }}</button>
                    <button type="button" class="btn btn-xs btn-primary" onclick="smAddRow('')">+ {{ translate('Add Size Row') }}</button>
                </div>
            </div>

            <div class="form-group mb-2">
                <input type="text" class="form-control form-control-sm" name="size_chart_note" id="sm-chart-note"
                       value="{{ $smNote }}" placeholder="{{ translate('e.g. Expected Deviation < 3%') }}">
            </div>

            <div class="table-responsive bg-white rounded border">
                <table class="table table-sm table-bordered mb-0" id="sm-matrix-table">
                    <thead class="thead-light" id="sm-matrix-head"></thead>
                    <tbody id="sm-matrix-body"></tbody>
                </table>
            </div>
            <small class="text-muted d-block mt-2">
                {{ translate('Enter values in INCH (CM auto-calculates, or edit CM directly). Leave empty if this product does not use size measurements.') }}
            </small>
        </div>
    </div>
</div>

<script>
    (function () {
        var smColumns = @json($smColumns);
        var smRows = @json($smRows);
        var sizeGuidesMap = @json($sizeGuidesJson);

        function toCm(val) {
            var num = parseFloat(val);
            if (isNaN(num)) return '';
            return String(parseFloat((num * 2.54).toFixed(2)));
        }

        function toIn(val) {
            var num = parseFloat(val);
            if (isNaN(num)) return '';
            return String(parseFloat((num / 2.54).toFixed(2)));
        }

        function escapeAttr(str) {
            return String(str == null ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        function captureCurrentState() {
            var headEl = document.getElementById('sm-matrix-head');
            var bodyEl = document.getElementById('sm-matrix-body');
            if (!headEl || !bodyEl) return;

            var cols = [];
            headEl.querySelectorAll('input[name="size_chart_columns[]"]').forEach(function (inp) {
                cols.push(inp.value);
            });
            if (cols.length) smColumns = cols;

            var rows = [];
            var rowEls = bodyEl.querySelectorAll('tr[data-row]');
            rowEls.forEach(function (tr) {
                var sizeInp = tr.querySelector('input[name="sm_size[]"]');
                var sizeVal = sizeInp ? sizeInp.value : '';
                var inObj = {};
                var cmObj = {};
                smColumns.forEach(function (colName, cIdx) {
                    var inInp = tr.querySelector('.sm-in-input[data-col="' + cIdx + '"]');
                    var cmInp = tr.querySelector('.sm-cm-input[data-col="' + cIdx + '"]');
                    inObj[colName] = inInp ? inInp.value : '';
                    cmObj[colName] = cmInp ? cmInp.value : '';
                });
                rows.push({ size: sizeVal, in: inObj, cm: cmObj });
            });
            smRows = rows;
        }

        function renderMatrix() {
            var headEl = document.getElementById('sm-matrix-head');
            var bodyEl = document.getElementById('sm-matrix-body');
            if (!headEl || !bodyEl) return;

            var headHtml = '<tr><th style="min-width:90px;">Size</th>';
            smColumns.forEach(function (col, cIdx) {
                headHtml += '<th style="min-width:150px;">' +
                    '<div class="input-group input-group-sm">' +
                    '<input type="text" class="form-control form-control-sm fw-600" name="size_chart_columns[]" value="' + escapeAttr(col) + '" placeholder="Column">' +
                    '<div class="input-group-append">' +
                    '<button type="button" class="btn btn-outline-danger btn-xs" onclick="smRemoveColumn(' + cIdx + ')" title="Remove column">&times;</button>' +
                    '</div></div></th>';
            });
            headHtml += '<th style="width:45px;"></th></tr>';
            headEl.innerHTML = headHtml;

            var bodyHtml = '';
            if (!smRows.length) {
                bodyHtml = '<tr><td colspan="' + (smColumns.length + 2) + '" class="text-center text-muted py-3 fs-12">No size rows yet. Click "Sync Sizes from Attributes" or "+ Add Size Row".</td></tr>';
            } else {
                smRows.forEach(function (row, rIdx) {
                    bodyHtml += '<tr data-row="' + rIdx + '">' +
                        '<td><input type="text" class="form-control form-control-sm fw-600" name="sm_size[]" value="' + escapeAttr(row.size) + '" placeholder="e.g. S"></td>';
                    smColumns.forEach(function (col, cIdx) {
                        var inVal = (row.in && row.in[col] !== undefined) ? row.in[col] : '';
                        var cmVal = (row.cm && row.cm[col] !== undefined) ? row.cm[col] : (inVal !== '' ? toCm(inVal) : '');
                        bodyHtml += '<td>' +
                            '<div class="d-flex align-items-center mb-1" style="gap:4px;">' +
                            '<span class="badge badge-inline badge-light fs-10" style="min-width:28px;">IN</span>' +
                            '<input type="text" class="form-control form-control-sm sm-in-input" data-col="' + cIdx + '" name="sm_in[' + rIdx + '][' + cIdx + ']" value="' + escapeAttr(inVal) + '" placeholder="0.00">' +
                            '</div>' +
                            '<div class="d-flex align-items-center" style="gap:4px;">' +
                            '<span class="badge badge-inline badge-secondary fs-10" style="min-width:28px;">CM</span>' +
                            '<input type="text" class="form-control form-control-sm sm-cm-input" data-col="' + cIdx + '" name="sm_cm[' + rIdx + '][' + cIdx + ']" value="' + escapeAttr(cmVal) + '" placeholder="0.00">' +
                            '</div>' +
                            '</td>';
                    });
                    bodyHtml += '<td class="text-center align-middle"><button type="button" class="btn btn-soft-danger btn-xs" onclick="smRemoveRow(' + rIdx + ')">&times;</button></td></tr>';
                });
            }
            bodyEl.innerHTML = bodyHtml;
        }

        document.addEventListener('input', function (e) {
            var target = e.target;
            if (!target || !target.classList) return;
            if (target.classList.contains('sm-in-input')) {
                var td = target.closest('td');
                var cmInp = td ? td.querySelector('.sm-cm-input') : null;
                if (cmInp) cmInp.value = toCm(target.value);
            } else if (target.classList.contains('sm-cm-input')) {
                var td2 = target.closest('td');
                var inInp = td2 ? td2.querySelector('.sm-in-input') : null;
                if (inInp) inInp.value = toIn(target.value);
            }
        });

        window.smAddColumn = function () {
            captureCurrentState();
            smColumns.push('Measurement ' + (smColumns.length + 1));
            renderMatrix();
        };

        window.smRemoveColumn = function (cIdx) {
            captureCurrentState();
            if (smColumns.length <= 1) return;
            smColumns.splice(cIdx, 1);
            renderMatrix();
        };

        window.smAddRow = function (sizeLabel) {
            captureCurrentState();
            smRows.push({ size: sizeLabel || '', in: {}, cm: {} });
            renderMatrix();
        };

        window.smRemoveRow = function (rIdx) {
            captureCurrentState();
            smRows.splice(rIdx, 1);
            renderMatrix();
        };

        window.smApplyPreset = function (cols) {
            captureCurrentState();
            smColumns = cols.slice();
            renderMatrix();
        };

        window.smSyncFromAttributes = function () {
            captureCurrentState();
            var detected = [];
            document.querySelectorAll('#customer_choice_options input.aiz-tag-input').forEach(function (inp) {
                var raw = inp.value || '';
                try {
                    var parsed = JSON.parse(raw);
                    if (Array.isArray(parsed)) {
                        parsed.forEach(function (item) {
                            var v = (item && item.value !== undefined) ? String(item.value).trim() : String(item).trim();
                            if (v && detected.indexOf(v) === -1) detected.push(v);
                        });
                        return;
                    }
                } catch (e) {}
                raw.split(',').forEach(function (part) {
                    var v = part.trim();
                    if (v && detected.indexOf(v) === -1) detected.push(v);
                });
            });

            if (!detected.length) {
                if (window.AIZ && AIZ.plugins && AIZ.plugins.notify) {
                    AIZ.plugins.notify('warning', '{{ translate("Please enter attribute values (e.g. S, M, L, XL) first.") }}');
                } else {
                    alert('{{ translate("Please enter attribute values (e.g. S, M, L, XL) first.") }}');
                }
                return;
            }

            var existingMap = {};
            smRows.forEach(function (r) {
                if (r.size) existingMap[r.size.toLowerCase()] = r;
            });

            smRows = detected.map(function (sz) {
                return existingMap[sz.toLowerCase()] || { size: sz, in: {}, cm: {} };
            });
            renderMatrix();
        };

        window.smLoadFromSizeGuide = function () {
            var sgSelect = document.querySelector('select[name="size_guide_id"]');
            var sgId = sgSelect ? sgSelect.value : '';
            if (!sgId || !sizeGuidesMap[sgId]) {
                if (window.AIZ && AIZ.plugins && AIZ.plugins.notify) {
                    AIZ.plugins.notify('warning', '{{ translate("Please select a Size & Fit Guide above first.") }}');
                } else {
                    alert('{{ translate("Please select a Size & Fit Guide above first.") }}');
                }
                return;
            }
            var sg = sizeGuidesMap[sgId];
            smColumns = sg.columns.slice();
            smRows = sg.rows.map(function (r) {
                var inObj = {};
                var cmObj = {};
                smColumns.forEach(function (col, idx) {
                    var v = r.vals[idx] !== undefined ? String(r.vals[idx]) : '';
                    if (r.unit === 'cm') {
                        cmObj[col] = v;
                        inObj[col] = toIn(v);
                    } else {
                        inObj[col] = v;
                        cmObj[col] = toCm(v);
                    }
                });
                return { size: r.size, in: inObj, cm: cmObj };
            });
            var noteInp = document.getElementById('sm-chart-note');
            if (sg.note && noteInp) {
                noteInp.value = sg.note;
            }
            renderMatrix();
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderMatrix);
        } else {
            renderMatrix();
        }
    })();
</script>
