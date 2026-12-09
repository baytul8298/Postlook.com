@php
    $choices = json_decode($product->choice_options ?? '[]') ?: [];
    $isSinglePerAttr = count($choices) > 1 && collect($choices)->every(fn($c) => count($c->values ?? []) === 1);
    $sizeAttrId = null;
    $sizes = [];

    if ($isSinglePerAttr) {
        $sizes = collect($choices)->flatMap(fn($c) => $c->values ?? [])->values()->all();
    } elseif (!empty($choices)) {
        $sizeAttrId = $choices[0]->attribute_id;
        $sizes = $choices[0]->values ?? [];
    }

    $chart = $product->getSizeChartData();
    if (empty($sizes) && $chart['has_data']) {
        $sizes = array_map(fn($r) => $r['size'], $chart['rows']);
    }
@endphp

<style>
    .csm-header {
        background: #242c39;
        color: #fff;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .csm-close {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        border: none;
        color: #fff;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .csm-close:hover {
        background: rgba(255, 255, 255, 0.25);
    }
    .csm-size-btn {
        min-width: 50px;
        height: 40px;
        padding: 0 12px;
        border: 1px solid #d5d5d5;
        background: #fff;
        color: #222;
        font-size: 13px;
        font-weight: 500;
        border-radius: 3px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    input[name="csm_size"]:checked + .csm-size-btn {
        background: #141b29;
        color: #fff;
        border-color: #141b29;
        font-weight: 600;
    }
    .csm-qty-box {
        display: inline-flex;
        align-items: center;
        border: 1px solid #d5d5d5;
        border-radius: 4px;
        overflow: hidden;
        height: 38px;
    }
    .csm-qty-btn {
        width: 38px;
        height: 100%;
        border: none;
        background: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }
    .csm-qty-btn:hover {
        background: #f5f5f5;
    }
    .csm-qty-input {
        width: 46px;
        height: 100%;
        border: none;
        border-left: 1px solid #eee;
        border-right: 1px solid #eee;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
    }
    .csm-unit-btn {
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #d5d5d5;
        background: #f3f3f3;
        color: #333;
        cursor: pointer;
    }
    .csm-unit-btn.active {
        background: #141b29;
        color: #fff;
        border-color: #141b29;
    }
    .csm-chart-table th {
        background: #f8f9fa;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        padding: 7px 6px;
        border-bottom: 2px solid #222 !important;
    }
    .csm-chart-table td {
        font-size: 12px;
        text-align: center;
        padding: 7px 6px;
        border-bottom: 1px solid #222 !important;
    }
</style>

<div class="csm-header">
    <h6 class="mb-0 fw-600 fs-15">{{ translate('Choose Size') }}</h6>
    <button type="button" class="csm-close" data-dismiss="modal" aria-label="Close">&times;</button>
</div>

<div class="modal-body p-4">
    <form id="csm-add-form">
        @csrf
        <input type="hidden" name="id" value="{{ $product->id }}">
        @if(!empty($color))
            <input type="hidden" name="color" value="{{ $color }}">
        @endif

        <!-- Top Row: Image/Title/Size Guide + Expandable Size Chart (4th image) -->
        <div class="row align-items-start pb-3 border-bottom" id="csm-top-row">
            <div class="col-12 text-center" id="csm-left-col">
                <img src="{{ uploaded_asset($product->thumbnail_img) }}"
                     alt="{{ $product->getTranslation('name') }}"
                     class="rounded mb-2 mx-auto d-block"
                     style="max-height: 220px; width: auto; object-fit: cover; box-shadow: 0 2px 10px rgba(0,0,0,0.08);"
                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                <div class="fs-14 fw-500 text-dark mb-2">{{ $product->getTranslation('name') }}</div>
                @if($chart['has_data'])
                    <a href="javascript:void(0)"
                       class="fs-13 text-muted"
                       style="text-decoration: underline;"
                       onclick="csmToggleSizeGuide()">
                        {{ translate('Size Guide') }}
                    </a>
                @endif
            </div>

            @if($chart['has_data'])
            <div class="col-md-7 d-none pl-md-4 border-left" id="csm-chart-col">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fs-14 fw-600 text-dark">{{ translate('Size Chart') }}</span>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="csm-unit-btn" data-unit="cm" onclick="csmSwitchChartUnit('cm', this)">CM</button>
                        <button type="button" class="csm-unit-btn active" data-unit="in" onclick="csmSwitchChartUnit('in', this)">INCH</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0 csm-chart-table">
                        <thead>
                            <tr>
                                <th>{{ translate('Size') }}</th>
                                @foreach($chart['columns'] as $col)
                                    <th>{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($chart['rows'] as $row)
                                <tr>
                                    <td class="fw-600">{{ $row['size'] }}</td>
                                    @foreach($chart['columns'] as $col)
                                        <td class="csm-cell"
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
            @endif
        </div>

        <!-- Bottom Section: Choose Size + Choose Quantity + Add to Cart -->
        <div class="pt-3 text-center">
            @if(!empty($sizes))
                <div class="fs-15 fw-500 text-dark mb-2">{{ translate('Choose Size') }}</div>
                <div class="d-flex flex-wrap justify-content-center mb-3" style="gap: 8px;">
                    @foreach($sizes as $idx => $sz)
                        <label class="mb-0">
                            <input type="radio"
                                   class="d-none"
                                   name="csm_size"
                                   value="{{ $sz }}"
                                   @if($idx === 0) checked @endif>
                            <span class="csm-size-btn">{{ $sz }}</span>
                        </label>
                    @endforeach
                </div>
            @endif

            <div class="fs-15 fw-500 text-dark mb-2">{{ translate('Choose Quantity') }}</div>
            <div class="mb-4">
                <div class="csm-qty-box">
                    <button type="button" class="csm-qty-btn" onclick="csmStepQty(-1)">&minus;</button>
                    <input type="text" class="csm-qty-input" name="quantity" id="csm-qty-input" value="1" readonly>
                    <button type="button" class="csm-qty-btn" onclick="csmStepQty(1)">+</button>
                </div>
            </div>

            <button type="button"
                    class="btn btn-dark btn-block py-2 fw-600 fs-15"
                    style="background:#141b29; border-color:#141b29; border-radius: 6px;"
                    onclick="csmSubmitAddToCart({{ $sizeAttrId ? (int) $sizeAttrId : 'null' }})">
                {{ translate('Add to Cart') }}
            </button>
        </div>
    </form>
</div>
