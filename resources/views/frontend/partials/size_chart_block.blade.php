@php
    $chart = $product->getSizeChartData();
    $uid = $uid ?? ('sc-' . $product->id);
@endphp

@if($chart['has_data'])
<style>
    .sc-wrapper-{{ $uid }} .sc-tabs {
        display: flex;
        border-bottom: 1px solid #dee2e6;
        margin-bottom: 0;
    }
    .sc-wrapper-{{ $uid }} .sc-tab-btn {
        padding: 7px 16px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid transparent;
        border-bottom: none;
        background: #f3f3f3;
        color: #555;
        cursor: pointer;
        border-radius: 3px 3px 0 0;
        margin-right: 4px;
    }
    .sc-wrapper-{{ $uid }} .sc-tab-btn.active {
        background: #fff;
        color: #141414;
        border-color: #dee2e6;
        margin-bottom: -1px;
        padding-bottom: 8px;
    }
    .sc-wrapper-{{ $uid }} .sc-table th {
        background: #f7f7f7;
        font-size: 12px;
        font-weight: 600;
        color: #222;
        border-color: #ececec;
        padding: 8px 10px;
    }
    .sc-wrapper-{{ $uid }} .sc-table td {
        font-size: 12px;
        color: #333;
        border-color: #ececec;
        padding: 8px 10px;
    }
    .sc-wrapper-{{ $uid }} .sc-table tbody tr:nth-child(odd) {
        background-color: #fafafa;
    }
    .sc-wrapper-{{ $uid }} .sc-table tbody tr.sc-row-active {
        background-color: #fff6e6 !important;
        font-weight: 600;
    }
    .sc-wrapper-{{ $uid }} .sc-table tbody tr {
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .sc-live-strip {
        background: #f8f7f4;
        border: 1px solid #e5e1d8;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 12px;
        color: #222;
    }
</style>

<div class="sc-wrapper-{{ $uid }} mt-3 mb-3" id="{{ $uid }}-container">
    <div class="fw-600 fs-13 mb-2 text-dark">
        <span class="sc-title-text">{{ translate('Size chart - In inches') }}</span>
        @if(!empty($chart['note']))
            <span class="fw-400 text-muted">({{ $chart['note'] }})</span>
        @endif
    </div>

    <div class="sc-tabs">
        <button type="button" class="sc-tab-btn active" data-unit="in" onclick="scSwitchUnit('{{ $uid }}', 'in', this)">INCH</button>
        <button type="button" class="sc-tab-btn" data-unit="cm" onclick="scSwitchUnit('{{ $uid }}', 'cm', this)">CM</button>
    </div>

    <div class="table-responsive border border-top-0 bg-white">
        <table class="table table-sm mb-0 sc-table">
            <thead>
                <tr>
                    <th>{{ translate('Size') }}</th>
                    @foreach($chart['columns'] as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($chart['rows'] as $rIdx => $row)
                    <tr data-size="{{ $row['size'] }}" onclick="scSelectSizeFromRow('{{ $uid }}', '{{ addslashes($row['size']) }}')">
                        <td class="fw-600">{{ $row['size'] }}</td>
                        @foreach($chart['columns'] as $col)
                            <td class="sc-cell"
                                data-in="{{ $row['in'][$col] ?? '' }}"
                                data-cm="{{ $row['cm'][$col] ?? '' }}">
                                {{ $row['in'][$col] ?? '' }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    (function () {
        var chartData = @json($chart);
        var uid = @json($uid);
        var currentUnit = 'in';

        function getSelectedSizeFromForm() {
            var form = document.getElementById('option-choice-form');
            if (!form) return '';
            var selSize = form.querySelector('input[name="selected_size"]:checked');
            if (selSize) return String(selSize.value).trim();

            var found = '';
            var checkedRadios = form.querySelectorAll('input[type="radio"]:checked');
            for (var i = 0; i < checkedRadios.length; i++) {
                var r = checkedRadios[i];
                var name = r.getAttribute('name') || '';
                if (name.indexOf('attribute_id_') === 0) {
                    var val = String(r.value).trim();
                    if (chartData.by_size && chartData.by_size[val.toLowerCase()]) {
                        return val;
                    }
                    if (!found) found = val;
                }
            }
            return found;
        }

        function updateLiveMeasurement() {
            var sizeVal = getSelectedSizeFromForm();
            var container = document.getElementById(uid + '-container');
            var strip = document.getElementById(uid + '-live-strip');
            if (!container) return;

            container.querySelectorAll('tbody tr').forEach(function (tr) {
                tr.classList.remove('sc-row-active');
                if (sizeVal && String(tr.getAttribute('data-size') || '').toLowerCase() === sizeVal.toLowerCase()) {
                    tr.classList.add('sc-row-active');
                }
            });

            if (!strip) return;
            if (!sizeVal) {
                strip.classList.add('d-none');
                return;
            }

            var entry = chartData.by_size ? chartData.by_size[sizeVal.toLowerCase()] : null;
            if (!entry) {
                strip.classList.add('d-none');
                return;
            }

            var unitSuffix = currentUnit === 'cm' ? ' cm' : '"';
            var map = entry[currentUnit] || entry['in'] || {};
            var parts = [];
            (chartData.columns || []).forEach(function (col) {
                if (map[col] !== undefined && map[col] !== '') {
                    parts.push('<span><strong>' + col + ':</strong> ' + map[col] + unitSuffix + '</span>');
                }
            });

            if (parts.length) {
                strip.innerHTML = '<span class="fw-600 mr-2 text-uppercase">[' + entry.size + ']</span> ' + parts.join(' &bull; ');
                strip.classList.remove('d-none');
            } else {
                strip.classList.add('d-none');
            }
        }

        window.scSwitchUnit = function (targetUid, unit, btn) {
            if (targetUid !== uid) return;
            currentUnit = unit;
            var container = document.getElementById(uid + '-container');
            if (!container) return;

            container.querySelectorAll('.sc-tab-btn').forEach(function (b) {
                b.classList.remove('active');
            });
            if (btn) btn.classList.add('active');

            var titleEl = container.querySelector('.sc-title-text');
            if (titleEl) {
                titleEl.textContent = unit === 'cm'
                    ? '{{ translate("Size chart - In centimeters") }}'
                    : '{{ translate("Size chart - In inches") }}';
            }

            container.querySelectorAll('.sc-cell').forEach(function (cell) {
                var v = cell.getAttribute('data-' + unit);
                cell.textContent = v !== null ? v : '';
            });
            updateLiveMeasurement();
        };

        window.scSelectSizeFromRow = function (targetUid, sizeLabel) {
            if (targetUid !== uid) return;
            var form = document.getElementById('option-choice-form');
            if (!form) return;
            var inputs = form.querySelectorAll('input[name="selected_size"], input[name^="attribute_id_"]');
            for (var i = 0; i < inputs.length; i++) {
                var inp = inputs[i];
                if (String(inp.value).toLowerCase() === String(sizeLabel).toLowerCase()) {
                    inp.checked = true;
                    inp.dispatchEvent(new Event('change', { bubbles: true }));
                    if (window.jQuery) {
                        window.jQuery(inp).trigger('change');
                    }
                    updateLiveMeasurement();
                    break;
                }
            }
        };

        document.addEventListener('change', function (e) {
            var target = e.target;
            if (target && target.type === 'radio' && target.closest('#option-choice-form')) {
                updateLiveMeasurement();
            }
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', updateLiveMeasurement);
        } else {
            updateLiveMeasurement();
        }
        setTimeout(updateLiveMeasurement, 30);
    })();
</script>
@endif
