@php
    $photos = array_values(array_filter(explode(',', (string) $product->photos)));
    if (empty($photos) && $product->thumbnail_img) {
        $photos = [$product->thumbnail_img];
    }
    $colors = json_decode($product->colors ?? '[]', true) ?: [];
    $choices = json_decode($product->choice_options ?? '[]') ?: [];
    $reviewCount = $product->reviews()->count();
    $avgRating = $product->rating > 0 ? number_format($product->rating, 1) : '4.8';

    $qty = 0;
    if ($product->variant_product) {
        foreach ($product->stocks as $stock) {
            $qty += $stock->qty;
        }
    } else {
        $qty = $product->current_stock;
    }

    // Build color-wise gallery items from product_stocks.image
    $galleryItems = [];
    $seenUrls = [];
    foreach ($colors as $hex) {
        $cObj = \App\Color::where('code', $hex)->first();
        if ($cObj) {
            foreach ($product->stocks as $s) {
                if ($s->image && str_starts_with((string) $s->variant, $cObj->name)) {
                    foreach (array_filter(explode(',', (string) $s->image)) as $imgId) {
                        $url = uploaded_asset(trim($imgId));
                        if (!in_array($url, $seenUrls, true)) {
                            $seenUrls[] = $url;
                            $galleryItems[] = [
                                'url' => $url,
                                'color' => $hex,
                                'color_name' => $cObj->name,
                            ];
                        }
                    }
                }
            }
        }
    }

    // Fallback to product->photos if no color-wise stock images exist
    if (empty($galleryItems)) {
        foreach ($photos as $idx => $p) {
            $galleryItems[] = [
                'url' => uploaded_asset($p),
                'color' => $colors[$idx] ?? ($colors[0] ?? ''),
                'color_name' => '',
            ];
        }
    }

    $trustBadges = $product->trust_badges ?: (json_decode(get_setting('product_trust_badges') ?? '[]', true) ?: [
        ['icon' => 'las la-leaf', 'text' => 'Sustainably milled & traceable'],
        ['icon' => 'las la-sync-alt', 'text' => '30-Day complimentary exchanges'],
    ]);
    $badgeLabel = $product->badge_text ?: ($product->is_eco_certified ? 'ECO CERTIFIED' : null);
@endphp

<style>
    .qv-thumb-btn {
        width: 64px;
        height: 76px;
        background: #EFECE6;
        border: 2px solid transparent !important;
        transition: border-color 0.2s ease, transform 0.15s ease;
        cursor: pointer;
    }
    .qv-thumb-btn.qv-thumb-active {
        border-color: #141414 !important;
        box-shadow: 0 0 0 1px #141414;
    }
</style>

<div class="modal-body p-4 p-lg-5 c-scrollbar-light position-relative">
    <div class="row align-items-start">
        <!-- Left Column: Main Image + Color-Wise Thumbnails -->
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="rounded overflow-hidden mb-3" style="background: #EFECE6; aspect-ratio: 4/5;">
                <img id="qv-main-image"
                     src="{{ !empty($galleryItems) ? $galleryItems[0]['url'] : static_asset('assets/img/placeholder.jpg') }}"
                     alt="{{ $product->getTranslation('name') }}"
                     class="w-100 h-100"
                     style="object-fit: cover;"
                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
            </div>
            @if(count($galleryItems) > 0)
                <div id="qv-thumbs" class="d-flex flex-wrap" style="gap: 8px;">
                    @foreach($galleryItems as $idx => $item)
                        <button type="button"
                                class="p-0 rounded overflow-hidden qv-thumb-btn {{ $idx === 0 ? 'qv-thumb-active' : '' }}"
                                data-color="{{ $item['color'] }}"
                                data-url="{{ $item['url'] }}"
                                title="{{ $item['color_name'] }}"
                                onclick="selectQvThumb(this)">
                            <img src="{{ $item['url'] }}" class="w-100 h-100" style="object-fit: cover;"
                                 onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right Column: Editorial Clothing Quick View -->
        <div class="col-lg-6 pl-lg-4 text-left">
            <div class="d-flex align-items-center flex-wrap mb-2" style="gap: 12px;">
                @if($badgeLabel)
                    <span class="aura-qv-badge">{{ $badgeLabel }}</span>
                @endif
                <span class="fs-13" style="color: var(--aura-muted);">
                    <i class="las la-star text-warning"></i>
                    <strong class="text-dark">{{ $avgRating }}</strong>
                    ({{ $reviewCount }} {{ translate('reviews') }})
                </span>
            </div>

            <h2 class="aura-qv-title mb-1">{{ $product->getTranslation('name') }}</h2>
            @if($product->getTranslation('subtitle') || $product->fabric_composition)
                <div class="aura-qv-subtitle mb-3">
                    {{ $product->getTranslation('subtitle') ?: $product->fabric_composition }}
                </div>
            @endif

            <div class="d-flex align-items-baseline mb-3" style="gap: 10px;">
                <span class="aura-serif fs-28 fw-600" style="color: var(--aura-text);">{{ home_discounted_price($product->id) }}</span>
                @if(home_price($product->id) != home_discounted_price($product->id))
                    <del class="fs-16" style="color: var(--aura-muted);">{{ home_price($product->id) }}</del>
                @endif
            </div>

            @if($product->getTranslation('short_description') || $product->fit_type || $product->model_info)
                <p class="fs-13 mb-4" style="line-height: 1.65; color: var(--aura-muted);">
                    {{ $product->getTranslation('short_description') }}
                    @if($product->fit_type || $product->model_info)
                        <span class="d-block mt-1 fs-12">
                            {{ implode(' • ', array_filter([$product->fit_type, $product->model_info])) }}
                        </span>
                    @endif
                </p>
            @endif

            <form id="option-choice-form">
                @csrf
                <input type="hidden" name="id" value="{{ $product->id }}">

                @if($product->digital != 1)
                    <!-- Color Selector -->
                    @if(count($colors) > 0)
                        @php $firstColor = \App\Color::where('code', $colors[0])->first(); @endphp
                        <div class="mb-3">
                            <div class="aura-eyebrow mb-2">
                                {{ translate('Color') }}: <strong id="qv-color-name" class="text-dark">{{ optional($firstColor)->name }}</strong>
                            </div>
                            <div class="d-flex flex-wrap" style="gap: 10px;">
                                @foreach($colors as $key => $color)
                                    @php $cObj = \App\Color::where('code', $color)->first(); @endphp
                                    <label class="aura-qv-color-label mb-0">
                                        <input type="radio" class="d-none" name="color" value="{{ $color }}"
                                               data-color-name="{{ optional($cObj)->name }}"
                                               data-color-index="{{ $key }}"
                                               @if($key == 0) checked @endif>
                                        <span class="aura-qv-color-ring" style="background-color: {{ $color }};" title="{{ optional($cObj)->name }}"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Size / Attribute Selector -->
                    @php
                        $isSinglePerAttr = count($choices) > 1 && collect($choices)->every(fn($c) => count($c->values ?? []) === 1);
                    @endphp
                    @if($isSinglePerAttr)
                        @php $flatSizes = collect($choices)->flatMap(fn($c) => $c->values ?? [])->values(); @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="aura-eyebrow">{{ translate('Select Size') }}</span>
                                @if($product->sizeGuide)
                                    <a href="javascript:void(0)" class="fs-12 text-dark" style="text-decoration: underline;" onclick="$('#qv-size-guide-box').toggleClass('d-none')">
                                        {{ translate('Size & Fit Guide') }}
                                    </a>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap" style="gap: 8px;">
                                @foreach($flatSizes as $key => $value)
                                    <label class="aura-qv-size-label mb-0">
                                        <input type="radio" class="d-none" name="selected_size" value="{{ $value }}" @if($key == 0) checked @endif>
                                        <span class="aura-qv-size-box">{{ $value }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @else
                        @foreach($choices as $choice)
                            @php $attr = \App\Attribute::find($choice->attribute_id); @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="aura-eyebrow">{{ translate('Select') }} {{ optional($attr)->getTranslation('name') }}</span>
                                    @if($product->sizeGuide && ($loop->first || strtolower(optional($attr)->name) === 'size'))
                                        <a href="javascript:void(0)" class="fs-12 text-dark" style="text-decoration: underline;" onclick="$('#qv-size-guide-box').toggleClass('d-none')">
                                            {{ translate('Size & Fit Guide') }}
                                        </a>
                                    @endif
                                </div>
                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                    @foreach($choice->values as $key => $value)
                                        <label class="aura-qv-size-label mb-0">
                                            <input type="radio" class="d-none" name="attribute_id_{{ $choice->attribute_id }}" value="{{ $value }}" @if($key == 0) checked @endif>
                                            <span class="aura-qv-size-box">{{ $value }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <!-- Inline Size & Fit Guide Table -->
                    @if($product->sizeGuide)
                        <div id="qv-size-guide-box" class="d-none border rounded p-3 mb-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="fs-12 text-uppercase">{{ $product->sizeGuide->name }} ({{ strtoupper($product->sizeGuide->unit) }})</strong>
                                <button type="button" class="close fs-16" onclick="$('#qv-size-guide-box').addClass('d-none')">&times;</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-1 fs-12 bg-white">
                                    <thead>
                                        <tr>
                                            @foreach($product->sizeGuide->columns_json ?? [] as $col)
                                                <th>{{ $col }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($product->sizeGuide->rows_json ?? [] as $row)
                                            <tr>
                                                @foreach($row as $cell)
                                                    <td>{{ $cell }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($product->sizeGuide->fit_note)
                                <small class="text-muted">{{ $product->sizeGuide->fit_note }}</small>
                            @endif
                        </div>
                    @endif

                    <!-- Hidden quantity (default min_qty) + available stock -->
                    <input type="hidden" name="quantity" value="{{ max(1, (int) $product->min_qty) }}">
                    <div class="d-none" id="chosen_price_div">
                        <span id="chosen_price"></span>
                        <span id="available-quantity">{{ $qty }}</span>
                    </div>
                @endif
            </form>

            <!-- Action Row: Add to Shopping Bag + Wishlist -->
            <div class="d-flex align-items-center mt-4 pt-2 border-top" style="gap: 10px; border-color: var(--aura-border) !important;">
                @if($product->digital == 1 || $qty > 0)
                    <button type="button" class="aura-btn-dark flex-grow-1 py-3 add-to-cart" onclick="addToCart()">
                        <i class="las la-shopping-bag fs-16"></i>
                        <span>{{ translate('Add to Shopping Bag') }}</span>
                    </button>
                @else
                    <button type="button" class="btn btn-secondary flex-grow-1 py-3" disabled>
                        {{ translate('Out of Stock') }}
                    </button>
                @endif
                <button type="button" onclick="addToWishList({{ $product->id }})" class="aura-btn-outline px-3 py-3" title="{{ translate('Save to Wishlist') }}">
                    <i class="la la-heart-o fs-18"></i>
                </button>
            </div>

            <!-- Trust Badges Footer -->
            @if(!empty($trustBadges))
                <div class="row mt-4 pt-2">
                    @foreach($trustBadges as $tb)
                        <div class="col-6 d-flex align-items-start" style="gap: 8px;">
                            <i class="{{ $tb['icon'] ?? 'las la-check' }} fs-16 mt-1" style="color: var(--aura-accent);"></i>
                            <span class="fs-11" style="color: var(--aura-muted); line-height: 1.4;">{{ $tb['text'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script type="text/javascript">
    function selectQvThumb(btn) {
        var $btn = $(btn);
        var url = $btn.data('url');
        if (url) {
            $('#qv-main-image').attr('src', url);
        }
        $('.qv-thumb-btn').removeClass('qv-thumb-active');
        $btn.addClass('qv-thumb-active');
    }

    $('#option-choice-form input[name="color"]').on('change', function () {
        var hex = $(this).val();
        var name = $(this).data('color-name');
        var idx = parseInt($(this).data('color-index') || 0, 10);
        if (name) $('#qv-color-name').text(name);

        var $match = $('.qv-thumb-btn').filter(function () {
            return String($(this).data('color')).toLowerCase() === String(hex).toLowerCase();
        }).first();

        if ($match.length) {
            selectQvThumb($match[0]);
        } else {
            var $thumbs = $('.qv-thumb-btn');
            if ($thumbs.length) {
                selectQvThumb($thumbs.eq(idx % $thumbs.length)[0]);
            }
        }
    });

    $('#option-choice-form input').on('change', function () {
        getVariantPrice();
    });
</script>
