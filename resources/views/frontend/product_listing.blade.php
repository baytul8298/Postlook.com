@extends('frontend.layouts.app')

@if (isset($category_id))
    @php
        $meta_title = \App\Category::find($category_id)->meta_title;
        $meta_description = \App\Category::find($category_id)->meta_description;
    @endphp
@elseif (isset($brand_id))
    @php
        $meta_title = \App\Brand::find($brand_id)->meta_title;
        $meta_description = \App\Brand::find($brand_id)->meta_description;
    @endphp
@else
    @php
        $meta_title         = get_setting('meta_title');
        $meta_description   = get_setting('meta_description');
    @endphp
@endif

@section('meta_title'){{ $meta_title }}@stop
@section('meta_description'){{ $meta_description }}@stop

@section('meta')
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="{{ $meta_title }}">
    <meta itemprop="description" content="{{ $meta_description }}">

    <!-- Twitter Card data -->
    <meta name="twitter:title" content="{{ $meta_title }}">
    <meta name="twitter:description" content="{{ $meta_description }}">

    <!-- Open Graph data -->
    <meta property="og:title" content="{{ $meta_title }}" />
    <meta property="og:description" content="{{ $meta_description }}" />
@endsection

@section('content')

    <section class="mb-4 pt-3">
        <div class="container sm-px-0">
            <form class="" id="search-form" action="" method="GET">
                <div class="row">
                    <div class="col-xl-3">
                        <div class="aiz-filter-sidebar collapse-sidebar-wrap sidebar-xl sidebar-right z-1035">
                            <div class="overlay overlay-fixed dark c-pointer" data-toggle="class-toggle" data-target=".aiz-filter-sidebar" data-same=".filter-sidebar-thumb"></div>
                            <div class="collapse-sidebar c-scrollbar-light text-left">
                                <div class="d-flex d-xl-none justify-content-between align-items-center pl-3 border-bottom">
                                    <h3 class="h6 mb-0 fw-600">{{ translate('Filters') }}</h3>
                                    <button type="button" class="btn btn-sm p-2 filter-sidebar-thumb" data-toggle="class-toggle" data-target=".aiz-filter-sidebar" type="button">
                                        <i class="las la-times la-2x"></i>
                                    </button>
                                </div>
                                <div class="bg-white shadow-sm rounded mb-3">
                                    <div class="fs-15 fw-600 p-3 border-bottom">
                                        {{ translate('Categories')}}
                                    </div>
                                    <div class="p-3">
                                        <ul class="list-unstyled">
                                            @if (!isset($category_id))
                                                @foreach (\App\Category::where('level', 0)->get() as $category)
                                                    <li class="mb-2 ml-2">
                                                        <a class="text-reset fs-14" href="{{ route('products.category', $category->slug) }}">{{ $category->getTranslation('name') }}</a>
                                                    </li>
                                                @endforeach
                                            @else
                                                <li class="mb-2">
                                                    <a class="text-reset fs-14 fw-600" href="{{ route('search') }}">
                                                        <i class="las la-angle-left"></i>
                                                        {{ translate('All Categories')}}
                                                    </a>
                                                </li>
                                                @if (\App\Category::find($category_id)->parent_id != 0)
                                                    <li class="mb-2">
                                                        <a class="text-reset fs-14 fw-600" href="{{ route('products.category', \App\Category::find(\App\Category::find($category_id)->parent_id)->slug) }}">
                                                            <i class="las la-angle-left"></i>
                                                            {{ \App\Category::find(\App\Category::find($category_id)->parent_id)->getTranslation('name') }}
                                                        </a>
                                                    </li>
                                                @endif
                                                <li class="mb-2">
                                                    <a class="text-reset fs-14 fw-600" href="{{ route('products.category', \App\Category::find($category_id)->slug) }}">
                                                        <i class="las la-angle-left"></i>
                                                        {{ \App\Category::find($category_id)->getTranslation('name') }}
                                                    </a>
                                                </li>
                                                @foreach (\App\Utility\CategoryUtility::get_immediate_children_ids($category_id) as $key => $id)
                                                    <li class="ml-4 mb-2">
                                                        <a class="text-reset fs-14" href="{{ route('products.category', \App\Category::find($id)->slug) }}">{{ \App\Category::find($id)->getTranslation('name') }}</a>
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                <div class="bg-white shadow-sm rounded mb-3">
                                    <div class="fs-15 fw-600 p-3 border-bottom">
                                        {{ translate('Price range')}}
                                    </div>
                                    <div class="p-3">
                                        <div class="aiz-range-slider">
                                            <div
                                                id="input-slider-range"
                                                data-range-value-min="@if(count(\App\Product::query()->get()) < 1) 0 @else {{ filter_products(\App\Product::query())->get()->min('unit_price') }} @endif"
                                                data-range-value-max="@if(count(\App\Product::query()->get()) < 1) 0 @else {{ filter_products(\App\Product::query())->get()->max('unit_price') }} @endif"
                                            ></div>

                                            <div class="row mt-2">
                                                <div class="col-6">
                                                    <span class="range-slider-value value-low fs-14 fw-600 opacity-70"
                                                        @if (isset($min_price))
                                                            data-range-value-low="{{ $min_price }}"
                                                        @elseif($products->min('unit_price') > 0)
                                                            data-range-value-low="{{ $products->min('unit_price') }}"
                                                        @else
                                                            data-range-value-low="0"
                                                        @endif
                                                        id="input-slider-range-value-low"
                                                    ></span>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <span class="range-slider-value value-high fs-14 fw-600 opacity-70"
                                                        @if (isset($max_price))
                                                            data-range-value-high="{{ $max_price }}"
                                                        @elseif($products->max('unit_price') > 0)
                                                            data-range-value-high="{{ $products->max('unit_price') }}"
                                                        @else
                                                            data-range-value-high="0"
                                                        @endif
                                                        id="input-slider-range-value-high"
                                                    ></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white shadow-sm rounded mb-3">
                                    <div class="fs-15 fw-600 p-3 border-bottom">
                                        {{ translate('Filter by color')}}
                                    </div>
                                    <div class="p-3">
                                        <div class="aiz-radio-inline">
                                            @foreach ($all_colors as $key => $color)
                                            <label class="aiz-megabox pl-0 mr-2" data-toggle="tooltip" data-title="{{ \App\Color::where('code', $color)->first()->name }}">
                                                <input
                                                    type="radio"
                                                    name="color"
                                                    value="{{ $color }}"
                                                    onchange="filter()"
                                                    @if(isset($selected_color) && $selected_color == $color) checked @endif
                                                >
                                                <span class="aiz-megabox-elem rounded d-flex align-items-center justify-content-center p-1 mb-2">
                                                    <span class="size-30px d-inline-block rounded" style="background: {{ $color }};"></span>
                                                </span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                @foreach ($attributes as $key => $attribute)
                                    @if (\App\Attribute::find($attribute['id']) != null)
                                        <div class="bg-white shadow-sm rounded mb-3">
                                            <div class="fs-15 fw-600 p-3 border-bottom">
                                                {{ translate('Filter by') }} {{ \App\Attribute::find($attribute['id'])->getTranslation('name') }}
                                            </div>
                                            <div class="p-3">
                                                <div class="aiz-checkbox-list">
                                                    @if(array_key_exists('values', $attribute))
                                                        @foreach ($attribute['values'] as $key => $value)
                                                            @php
                                                                $flag = false;
                                                                if(isset($selected_attributes)){
                                                                    foreach ($selected_attributes as $key => $selected_attribute) {
                                                                        if($selected_attribute['id'] == $attribute['id']){
                                                                            if(in_array($value, $selected_attribute['values'])){
                                                                                $flag = true;
                                                                                break;
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            @endphp
                                                            <label class="aiz-checkbox">
                                                                <input
                                                                    type="checkbox"
                                                                    name="attribute_{{ $attribute['id'] }}[]"
                                                                    value="{{ $value }}" @if ($flag) checked @endif
                                                                    onchange="filter()"
                                                                >
                                                                <span class="aiz-square-check"></span>
                                                                <span>{{ $value }}</span>
                                                            </label>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                                {{-- <button type="submit" class="btn btn-styled btn-block btn-base-4">Apply filter</button> --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-9" style="margin:0px;padding: 0px;">

{{--                        <ul class="breadcrumb bg-transparent p-0">--}}
{{--                            <li class="breadcrumb-item opacity-50">--}}
{{--                                <a class="text-reset" href="{{ route('home') }}">{{ translate('Home')}}</a>--}}
{{--                            </li>--}}
{{--                            @if(!isset($category_id))--}}
{{--                                <li class="breadcrumb-item fw-600  text-dark">--}}
{{--                                    <a class="text-reset" href="{{ route('search') }}">"{{ translate('All Categories')}}"</a>--}}
{{--                                </li>--}}
{{--                            @else--}}
{{--                                <li class="breadcrumb-item opacity-50">--}}
{{--                                    <a class="text-reset" href="{{ route('search') }}">{{ translate('All Categories')}}</a>--}}
{{--                                </li>--}}
{{--                            @endif--}}
{{--                            @if(isset($category_id))--}}
{{--                                <li class="text-dark fw-600 breadcrumb-item">--}}
{{--                                    <a class="text-reset" href="{{ route('products.category', \App\Category::find($category_id)->slug) }}">"{{ \App\Category::find($category_id)->getTranslation('name') }}"</a>--}}
{{--                                </li>--}}
{{--                            @endif--}}
{{--                        </ul>--}}


   @if(!empty(\App\Category::find($category_id)->banner))
                                        <img src="{{ uploaded_asset(\App\Category::find($category_id)->banner) }}" alt="{{translate('Banner')}}" style="width: 100%; margin-bottom: 10px;" >
 @endif
 
   @if(!empty(\App\Brand::find($brand_id)->banner))
                            <img src="{{ uploaded_asset(\App\Brand::find($brand_id)->banner) }}" alt="{{translate('Banner')}}" style="width: 100%; margin-bottom: 10px;" >
    @endif

{{--                        <div class="text-left">--}}
{{--                            <div class="d-flex">--}}
{{--                                <div class="form-group w-200px">--}}
{{--                                    <label class="mb-0 opacity-50">{{ translate('Sort by')}}</label>--}}
{{--                                    <select class="form-control form-control-sm aiz-selectpicker" name="sort_by" onchange="filter()">--}}
{{--                                        <option value="newest" @isset($sort_by) @if ($sort_by == 'newest') selected @endif @endisset>{{ translate('Newest')}}</option>--}}
{{--                                        <option value="oldest" @isset($sort_by) @if ($sort_by == 'oldest') selected @endif @endisset>{{ translate('Oldest')}}</option>--}}
{{--                                        <option value="price-asc" @isset($sort_by) @if ($sort_by == 'price-asc') selected @endif @endisset>{{ translate('Price low to high')}}</option>--}}
{{--                                        <option value="price-desc" @isset($sort_by) @if ($sort_by == 'price-desc') selected @endif @endisset>{{ translate('Price high to low')}}</option>--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                                <div class="form-group ml-auto mr-0 w-200px d-none d-md-block">--}}
{{--                                    <label class="mb-0 opacity-50">{{ translate('Brands')}}</label>--}}
{{--                                    <select class="form-control form-control-sm aiz-selectpicker" data-live-search="true" name="brand" onchange="filter()">--}}
{{--                                        <option value="">{{ translate('All Brands')}}</option>--}}
{{--                                        @foreach (\App\Brand::all() as $brand)--}}
{{--                                            <option value="{{ $brand->slug }}" @isset($brand_id) @if ($brand_id == $brand->id) selected @endif @endisset>{{ $brand->getTranslation('name') }}</option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                                <div class="form-group ml-2 mr-0 w-200px d-none d-md-block">--}}
{{--                                    <label class="mb-0 opacity-50">{{ translate('Sellers')}}</label>--}}
{{--                                    <select class="form-control form-control-sm aiz-selectpicker" data-live-search="true" name="seller_id" onchange="filter()">--}}
{{--                                        <option value="">{{ translate('All Sellers')}}</option>--}}
{{--                                        @foreach (\App\Seller::all() as $key => $seller)--}}
{{--                                            @if ($seller->user != null && $seller->user->shop != null)--}}
{{--                                                <option value="{{ $seller->id }}" @isset($seller_id) @if ($seller_id == $seller->id) selected @endif @endisset>{{ $seller->user->shop->name }}</option>--}}
{{--                                            @endif--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                </div>--}}
{{--                                <div class="d-xl-none ml-auto ml-md-3 mr-0 form-group align-self-end">--}}
{{--                                    <button type="button" class="btn btn-icon p-0" data-toggle="class-toggle" data-target=".aiz-filter-sidebar">--}}
{{--                                        <i class="la la-filter la-2x"></i>--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <input type="hidden" name="min_price" value="{{ $min_price ?? '' }}">
                        <input type="hidden" name="max_price" value="{{ $max_price ?? '' }}">

                        <!-- Page-Specific Search Bar with Live Word-Matching Suggestions -->
                        <div class="bg-white shadow-sm rounded p-3 mb-3 position-relative" id="listing-search-wrapper">
                            <div class="d-flex align-items-center" style="gap: 8px;">
                                <div class="position-relative flex-grow-1">
                                    <input
                                        type="text"
                                        id="listing-search-input"
                                        name="q"
                                        value="{{ $query ?? '' }}"
                                        class="form-control"
                                        placeholder="{{ translate('Search products by name (e.g. pant, shirt)...') }}"
                                        autocomplete="off"
                                        style="height: 40px; margin: 0; padding-right: 34px;"
                                    >
                                    @if(!empty($query))
                                        <button
                                            type="button"
                                            id="listing-search-clear"
                                            class="btn btn-link p-0 position-absolute text-muted"
                                            title="{{ translate('Clear search') }}"
                                            style="right: 10px; top: 50%; transform: translateY(-50%); margin: 0; border: none;"
                                        >
                                            <i class="las la-times fs-16"></i>
                                        </button>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-dark px-3 px-md-4 d-inline-flex align-items-center justify-content-center" style="height: 40px; margin: 0; white-space: nowrap;" title="{{ translate('Search') }}">
                                    <i class="las la-search mr-md-1 fs-16"></i>
                                    <span class="d-none d-md-inline">{{ translate('Search') }}</span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary d-xl-none px-3" data-toggle="class-toggle" data-target=".aiz-filter-sidebar" style="height: 40px; margin: 0;" title="{{ translate('Filters') }}">
                                    <i class="las la-filter fs-18"></i>
                                </button>
                            </div>

                            <!-- Suggestion Dropdown -->
                            <div id="listing-search-suggestions" class="d-none position-absolute bg-white border rounded shadow-lg w-100" style="left: 0; top: 100%; z-index: 1020; max-height: 360px; overflow-y: auto;"></div>
                        </div>

                        <div class="row gutters-5 row-cols-xxl-4 row-cols-xl-3 row-cols-lg-4 row-cols-md-3 row-cols-2">
                            @forelse ($products as $key => $product)
                                @php
                                    $productColors = json_decode($product->colors ?? '[]', true) ?: [];
                                    $defaultCardImg = uploaded_asset($product->thumbnail_img);
                                    $colorImgMap = [];
                                    if (count($productColors) > 0) {
                                        foreach ($productColors as $hex) {
                                            $cObj = \App\Color::where('code', $hex)->first();
                                            if ($cObj) {
                                                $stockWithImg = $product->stocks->first(function ($s) use ($cObj) {
                                                    return $s->image && str_starts_with((string) $s->variant, $cObj->name);
                                                });
                                                if ($stockWithImg) {
                                                    $colorImgMap[$hex] = uploaded_asset($stockWithImg->image);
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                <div class="col mb-3">
                                    <div class="aiz-card-box h-100 d-flex flex-column border border-light rounded shadow-sm hov-shadow-md has-transition bg-white">
                                        <div class="position-relative">
                                            <a href="{{ route('product', $product->slug) }}" class="d-block">
                                                <img
                                                    id="listing-card-img-{{ $product->id }}"
                                                    class="img-fit lazyload mx-auto h-160px h-md-220px h-xl-270px h-xxl-250px"
                                                    src="{{ static_asset('assets/img/placeholder.jpg') }}"
                                                    data-src="{{ $defaultCardImg }}"
                                                    alt="{{  $product->getTranslation('name')  }}"
                                                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';"
                                                >
                                            </a>
                                            <div class="absolute-top-right aiz-p-hov-icon">
                                                <a href="javascript:void(0)" onclick="addToWishList({{ $product->id }})" data-toggle="tooltip" data-title="{{ translate('Add to wishlist') }}" data-placement="left">
                                                    <i class="la la-heart-o"></i>
                                                </a>
                                                <a href="javascript:void(0)" onclick="addToCompare({{ $product->id }})" data-toggle="tooltip" data-title="{{ translate('Add to compare') }}" data-placement="left">
                                                    <i class="las la-sync"></i>
                                                </a>
                                                <a href="javascript:void(0)" onclick="showAddToCartModal({{ $product->id }})" data-toggle="tooltip" data-title="{{ translate('Add to cart') }}" data-placement="left">
                                                    <i class="las la-shopping-cart"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="aura-card-body text-left">
                                            @if(count($productColors) > 0)
                                                <div class="d-flex align-items-center flex-wrap mb-2" style="gap: 5px;">
                                                    @foreach(array_slice($productColors, 0, 6) as $idx => $hex)
                                                        @php
                                                            $cName = optional(\App\Color::where('code', $hex)->first())->name;
                                                            $cImg = $colorImgMap[$hex] ?? $defaultCardImg;
                                                        @endphp
                                                        <button
                                                            type="button"
                                                            class="listing-color-swatch p-0 rounded-circle {{ $idx === 0 ? 'active' : '' }}"
                                                            style="width: 14px; height: 14px; background-color: {{ $hex }}; border: 1px solid #d4d4d4; cursor: pointer; margin: 0;"
                                                            title="{{ $cName }}"
                                                            onclick="var img = document.getElementById('listing-card-img-{{ $product->id }}'); if (img) { img.src = '{{ $cImg }}'; } $(this).siblings('.listing-color-swatch').removeClass('active'); $(this).addClass('active');"
                                                        ></button>
                                                    @endforeach
                                                </div>
                                            @endif

                                            <a href="{{ route('product', $product->slug) }}" class="aura-card-title text-truncate text-decoration-none">
                                                {{ $product->getTranslation('name') }}
                                            </a>
                                            <div class="aura-card-subtitle text-truncate mb-3">
                                                {{ $product->getTranslation('subtitle') ?: ($product->fabric_composition ?: translate('Atelier Essential')) }}
                                            </div>

                                            <div class="mt-auto d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: var(--aura-border, #e9ecef) !important;">
                                                <div>
                                                    <span class="fw-600 fs-14" style="color: var(--aura-text, #111);">{{ home_discounted_base_price($product->id) }}</span>
                                                    @if(home_base_price($product->id) != home_discounted_base_price($product->id))
                                                        <del class="fs-11 ml-1" style="color: var(--aura-muted, #6c757d);">{{ home_base_price($product->id) }}</del>
                                                    @endif
                                                </div>
                                                <button
                                                    type="button"
                                                    onclick="showAddToCartModal({{ $product->id }})"
                                                    class="btn btn-link p-0 fs-11 fw-600 text-uppercase text-dark text-decoration-none"
                                                    style="margin: 0; letter-spacing: 0.1em;"
                                                >
                                                    {{ translate('View') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="bg-white rounded shadow-sm p-5 text-center">
                                        <p class="fs-15 fw-600 mb-2">{{ translate('No products found') }}</p>
                                        @if(!empty($query))
                                            <p class="fs-13 text-muted mb-3">{{ translate('Try another keyword or clear your search filter.') }}</p>
                                            <a href="{{ route('search') }}" class="btn btn-sm btn-dark">{{ translate('Show All Products') }}</a>
                                        @endif
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <div class="aiz-pagination aiz-pagination-center mt-4">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <style>
        .listing-color-swatch.active {
            outline: 2px solid #111;
            outline-offset: 1px;
        }
        .listing-suggestion-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            cursor: pointer;
            border-bottom: 1px solid #f1f1f1;
            transition: background-color 0.15s ease;
        }
        .listing-suggestion-item:hover {
            background-color: #f8f9fa;
        }
        .listing-suggestion-item:last-child {
            border-bottom: none;
        }
    </style>

@endsection

@section('script')
    <script type="text/javascript">
        function filter(){
            $('#search-form').submit();
        }
        function rangefilter(arg){
            $('input[name=min_price]').val(arg[0]);
            $('input[name=max_price]').val(arg[1]);
            filter();
        }

        (function(){
            var $input = $('#listing-search-input');
            var $box = $('#listing-search-suggestions');
            var timer = null;

            function escapeHtml(str) {
                return $('<div>').text(str || '').html();
            }

            function renderSuggestions(items, query) {
                if (!items || items.length === 0) {
                    $box.html(
                        '<div class="p-3 text-center text-muted fs-13">' +
                        '{{ translate("No matching products found for") }} <strong>"' + escapeHtml(query) + '"</strong>' +
                        '</div>'
                    ).removeClass('d-none');
                    return;
                }

                var html = '';
                items.forEach(function(item) {
                    var priceHtml = '<span class="fw-700 text-primary fs-13">' + escapeHtml(item.price) + '</span>';
                    if (item.base_price && item.base_price !== item.price) {
                        priceHtml += ' <del class="text-muted fs-11 ml-1">' + escapeHtml(item.base_price) + '</del>';
                    }
                    html +=
                        '<div class="listing-suggestion-item" data-id="' + item.id + '" data-name="' + escapeHtml(item.name) + '">' +
                            '<img src="' + escapeHtml(item.thumbnail) + '" alt="" style="width: 42px; height: 42px; object-fit: cover; border-radius: 4px; flex-shrink: 0;" onerror="this.onerror=null;this.src=\'{{ static_asset("assets/img/placeholder.jpg") }}\';">' +
                            '<div class="flex-grow-1 min-width-0">' +
                                '<div class="fs-13 fw-600 text-dark text-truncate">' + escapeHtml(item.name) + '</div>' +
                                '<div>' + priceHtml + '</div>' +
                            '</div>' +
                            '<span class="badge badge-light border fs-10 text-uppercase">{{ translate("View") }}</span>' +
                        '</div>';
                });

                html +=
                    '<div class="p-2 text-center bg-light border-top">' +
                        '<button type="button" class="btn btn-link btn-sm fs-12 fw-600 text-dark p-0" id="listing-search-all-btn">' +
                            '{{ translate("Show all results for") }} "' + escapeHtml(query) + '"' +
                        '</button>' +
                    '</div>';

                $box.html(html).removeClass('d-none');
            }

            $input.on('input', function() {
                var q = $.trim($(this).val());
                clearTimeout(timer);
                if (q.length < 1) {
                    $box.addClass('d-none').empty();
                    return;
                }
                timer = setTimeout(function() {
                    $.get('{{ route('search.suggestions') }}', { q: q }, function(data) {
                        renderSuggestions(data, q);
                    });
                }, 180);
            });

            $input.on('focus', function() {
                if ($.trim($(this).val()).length > 0 && $box.children().length > 0) {
                    $box.removeClass('d-none');
                }
            });

            $(document).on('click', '.listing-suggestion-item', function() {
                var id = $(this).data('id');
                $box.addClass('d-none');
                if (id) {
                    showAddToCartModal(id);
                }
            });

            $(document).on('click', '#listing-search-all-btn', function() {
                $box.addClass('d-none');
                $('#search-form').submit();
            });

            $('#listing-search-clear').on('click', function() {
                $input.val('');
                $box.addClass('d-none').empty();
                $('#search-form').submit();
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#listing-search-wrapper').length) {
                    $box.addClass('d-none');
                }
            });
        })();
    </script>
@endsection
