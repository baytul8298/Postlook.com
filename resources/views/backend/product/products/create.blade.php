@extends('backend.layouts.app')

@section('content')
<style>
    .ap-wrap {
        max-width: 1280px;
        margin: 0 auto;
        padding-bottom: 40px;
    }
    .ap-topbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 12px;
        padding: 16px 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 10px rgba(16, 24, 40, 0.04);
    }
    .ap-topbar-title {
        font-size: 18px;
        font-weight: 700;
        color: #101828;
        margin: 0;
        line-height: 1.25;
    }
    .ap-topbar-sub {
        font-size: 12.5px;
        color: #667085;
        margin-top: 2px;
    }
    .ap-card {
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(16, 24, 40, 0.035);
        margin-bottom: 20px;
        overflow: visible;
    }
    .ap-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 22px;
        border-bottom: 1px solid #f2f4f7;
        background: #fcfcfd;
        border-radius: 12px 12px 0 0;
    }
    .ap-card-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #f2f4f7;
        color: #1d2939;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .ap-card-title {
        font-size: 14.5px;
        font-weight: 700;
        color: #101828;
        margin: 0;
    }
    .ap-card-desc {
        font-size: 12px;
        color: #667085;
        margin: 1px 0 0;
    }
    .ap-card-body {
        padding: 20px 22px;
    }
    .ap-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #344054;
        margin-bottom: 6px;
        display: block;
    }
    .ap-card .form-control {
        border-radius: 8px;
        border-color: #d0d5dd;
        font-size: 13px;
        min-height: 40px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .ap-card .form-control:focus {
        border-color: #111827;
        box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.08);
    }
    .ap-card .bootstrap-select > .dropdown-toggle {
        border-radius: 8px;
        border-color: #d0d5dd;
        min-height: 40px;
        font-size: 13px;
    }
    .ap-card .input-group .input-group-text {
        border-radius: 8px 0 0 8px;
        border-color: #d0d5dd;
        font-size: 12.5px;
    }
    .ap-card .input-group .form-control.file-amount {
        border-radius: 0 8px 8px 0;
        display: flex;
        align-items: center;
    }
    .ap-switch-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 14px;
        border: 1px solid #eaecf0;
        border-radius: 9px;
        background: #f9fafb;
        margin-bottom: 10px;
    }
    .ap-switch-row:last-child {
        margin-bottom: 0;
    }
    .ap-switch-title {
        font-size: 13px;
        font-weight: 600;
        color: #1d2939;
    }
    .ap-switch-hint {
        font-size: 11.5px;
        color: #667085;
    }
    .ap-sticky-sidebar {
        position: sticky;
        top: 84px;
    }
    .ap-nav-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    .ap-nav-pill {
        font-size: 11.5px;
        font-weight: 600;
        color: #475467;
        background: #f2f4f7;
        padding: 5px 11px;
        border-radius: 20px;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .ap-nav-pill:hover {
        background: #101828;
        color: #ffffff;
    }
    .ap-save-btn {
        background: #101828;
        border-color: #101828;
        color: #ffffff;
        font-weight: 600;
        font-size: 13px;
        padding: 10px 20px;
        border-radius: 8px;
        transition: background 0.15s ease, transform 0.1s ease;
    }
    .ap-save-btn:hover {
        background: #1f2937;
        border-color: #1f2937;
        color: #ffffff;
    }
    .ap-divider {
        height: 1px;
        background: #f2f4f7;
        margin: 18px 0;
    }
    @media (max-width: 991.98px) {
        .ap-sticky-sidebar {
            position: static;
        }
        .ap-card-body,
        .ap-card-header {
            padding: 15px 16px;
        }
    }
</style>

<div class="ap-wrap">
    <form class="form form-horizontal mar-top" action="{{route('products.store')}}" method="POST" enctype="multipart/form-data" id="choice_form">
        @csrf
        <input type="hidden" name="added_by" value="admin">

        <!-- Top Action Bar -->
        <div class="ap-topbar">
            <div>
                <h5 class="ap-topbar-title">{{translate('Add New Product')}}</h5>
                <div class="ap-topbar-sub">{{translate('Configure product details, pricing, variations, fit guide, and SEO')}}</div>
            </div>
            <div class="d-flex align-items-center" style="gap: 10px;">
                <a href="{{ route('products.admin') }}" class="btn btn-light border btn-sm px-3 py-2" style="border-radius: 8px; font-weight: 600;">
                    <i class="las la-arrow-left mr-1"></i> {{translate('Back')}}
                </a>
                <button type="submit" name="button" class="btn ap-save-btn">
                    <i class="las la-check-circle mr-1"></i> {{ translate('Save Product') }}
                </button>
            </div>
        </div>

        <div class="row">
            <!-- Left Main Column -->
            <div class="col-lg-8">

                <!-- 1. Product Information -->
                <div class="ap-card" id="sec-info">
                    <div class="ap-card-header">
                        <span class="ap-card-icon"><i class="las la-box-open"></i></span>
                        <div>
                            <h5 class="ap-card-title">{{translate('Product Information')}}</h5>
                            <p class="ap-card-desc">{{translate('Core identity, categorization, and search tags')}}</p>
                        </div>
                    </div>
                    <div class="ap-card-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="ap-label">{{translate('Product Name')}} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" placeholder="{{ translate('Product Name') }}" onchange="update_sku()" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="ap-label">{{translate('Fabric / Material Subtitle')}}</label>
                                <input type="text" class="form-control" name="subtitle" placeholder="{{ translate('e.g. Extra-Fine 19.5 Micron Australian Wool') }}">
                            </div>

                            <div class="col-md-6 mb-3" id="category">
                                <label class="ap-label">{{translate('Category')}} <span class="text-danger">*</span></label>
                                <select class="form-control aiz-selectpicker" name="category_id" id="category_id" data-live-search="true" required>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}">{{ $category->getTranslation('name') }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3" id="brand">
                                <label class="ap-label">{{translate('Brand')}}</label>
                                <select class="form-control aiz-selectpicker" name="brand_id" id="brand_id" data-live-search="true">
                                    <option value="">{{ ('Select Brand') }}</option>
                                    @foreach (\App\Brand::all() as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->getTranslation('name') }}</option>
                                    @endforeach
                                </select>
                            </div>

                            @php
                                $product = \App\Models\Product::all()->count();
                                $product_number = $product + 1;
                            @endphp
                            <div class="col-md-4 mb-3">
                                <label class="ap-label">{{translate('Serial Number')}} <span class="text-danger">*</span></label>
                                <input type="hidden" value="{{$product_number}}" id="product_sl_number" name="product_sl_number" class="form-control">
                                <input type="text" placeholder="{{translate('Serial Number')}}" value="{{$product_number}}" id="product_sl" name="product_sl" class="form-control" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="ap-label">{{translate('Unit')}} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="unit" placeholder="{{ translate('e.g. Pc, KG') }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="ap-label">{{translate('Minimum Qty')}} <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="min_qty" value="1" min="1" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="ap-label">{{translate('Tags')}} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control aiz-tag-input" name="tags[]" placeholder="{{ translate('Type and hit enter to add a tag') }}" required>
                                <small class="text-muted d-block mt-1">{{translate('This is used for search. Input those words by which cutomer can find this product.')}}</small>
                            </div>

                            @php
                                $pos_addon = \App\Addon::where('unique_identifier', 'pos_system')->first();
                            @endphp
                            @if ($pos_addon != null && $pos_addon->activated == 1)
                                <div class="col-md-12 mb-1">
                                    <label class="ap-label">{{translate('Barcode')}}</label>
                                    <input type="text" class="form-control" name="barcode" placeholder="{{ translate('Barcode') }}">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2. Product Media & Videos -->
                <div class="ap-card" id="sec-media">
                    <div class="ap-card-header">
                        <span class="ap-card-icon"><i class="las la-images"></i></span>
                        <div>
                            <h5 class="ap-card-title">{{translate('Product Media')}}</h5>
                            <p class="ap-card-desc">{{translate('Gallery photos, thumbnail, and product video')}}</p>
                        </div>
                    </div>
                    <div class="ap-card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Gallery Images')}} <small class="text-muted">(600x600)</small></label>
                                <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                    </div>
                                    <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                    <input type="hidden" name="photos" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                                <small class="text-muted d-block mt-1">{{translate('These images are visible in product details page gallery. Use 600x600 sizes images.')}}</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Thumbnail Image')}} <small class="text-muted">(300x300)</small></label>
                                <div class="input-group" data-toggle="aizuploader" data-type="image">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                    </div>
                                    <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                    <input type="hidden" name="thumbnail_img" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                                <small class="text-muted d-block mt-1">{{translate('This image is visible in all product box. Use 300x300 sizes image.')}}</small>
                            </div>
                        </div>

                        <div class="ap-divider"></div>

                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="ap-label">{{translate('Video Provider')}}</label>
                                <select class="form-control aiz-selectpicker" name="video_provider" id="video_provider">
                                    <option value="youtube">{{translate('Youtube')}}</option>
                                    <option value="dailymotion">{{translate('Dailymotion')}}</option>
                                    <option value="vimeo">{{translate('Vimeo')}}</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="ap-label">{{translate('Video Link')}}</label>
                                <input type="text" class="form-control" name="video_link" placeholder="{{ translate('Video Link') }}">
                                <small class="text-muted d-block mt-1">{{translate("Use proper link without extra parameter. Don't use short share link/embeded iframe code.")}}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Product Variation -->
                <div class="ap-card" id="sec-variation">
                    <div class="ap-card-header">
                        <span class="ap-card-icon"><i class="las la-palette"></i></span>
                        <div>
                            <h5 class="ap-card-title">{{translate('Product Variation')}}</h5>
                            <p class="ap-card-desc">{{translate('Configure colors and size/custom attributes')}}</p>
                        </div>
                    </div>
                    <div class="ap-card-body">
                        <div class="form-group row align-items-center">
                            <div class="col-md-3">
                                <input type="text" class="form-control" value="{{translate('Colors')}}" disabled>
                            </div>
                            <div class="col-md-7 mt-2 mt-md-0">
                                <select class="form-control aiz-selectpicker" data-live-search="true" data-selected-text-format="count" name="colors[]" id="colors" multiple disabled>
                                    @foreach (\App\Color::orderBy('name', 'asc')->get() as $key => $color)
                                        <option value="{{ $color->code }}" data-content="<span><span class='size-15px d-inline-block mr-2 rounded border' style='background:{{ $color->code }}'></span><span>{{ $color->name }}</span></span>"></option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mt-2 mt-md-0 text-md-right">
                                <label class="aiz-switch aiz-switch-success mb-0">
                                    <input value="1" type="checkbox" name="colors_active">
                                    <span></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group row align-items-center">
                            <div class="col-md-3">
                                <input type="text" class="form-control" value="{{translate('Attributes')}}" disabled>
                            </div>
                            <div class="col-md-9 mt-2 mt-md-0">
                                <select name="choice_attributes[]" id="choice_attributes" class="form-control aiz-selectpicker" data-selected-text-format="count" data-live-search="true" multiple data-placeholder="{{ translate('Choose Attributes') }}">
                                    @foreach (\App\Attribute::all() as $key => $attribute)
                                        <option value="{{ $attribute->id }}">{{ $attribute->getTranslation('name') }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <p class="fs-12 text-muted mb-3">{{ translate('Choose the attributes of this product and then input values of each attribute') }}</p>

                        <div class="customer_choice_options" id="customer_choice_options"></div>
                    </div>
                </div>

                <!-- 4. Product Price + Stock -->
                <div class="ap-card" id="sec-pricing">
                    <div class="ap-card-header">
                        <span class="ap-card-icon"><i class="las la-tags"></i></span>
                        <div>
                            <h5 class="ap-card-title">{{translate('Product price + stock')}}</h5>
                            <p class="ap-card-desc">{{translate('Unit pricing, tax, discount, and stock levels')}}</p>
                        </div>
                    </div>
                    <div class="ap-card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Unit price')}} <span class="text-danger">*</span></label>
                                <input type="number" min="0" value="0" step="0.01" placeholder="{{ translate('Unit price') }}" name="unit_price" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Purchase price')}} <span class="text-danger">*</span></label>
                                <input type="number" min="0" value="0" step="0.01" placeholder="{{ translate('Purchase price') }}" name="purchase_price" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Tax')}} <span class="text-danger">*</span></label>
                                <div class="row gutters-5">
                                    <div class="col-7">
                                        <input type="number" min="0" value="0" step="0.01" placeholder="{{ translate('Tax') }}" name="tax" class="form-control" required>
                                    </div>
                                    <div class="col-5">
                                        <select class="form-control aiz-selectpicker" name="tax_type">
                                            <option value="amount">{{translate('Flat')}}</option>
                                            <option value="percent">{{translate('Percent')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Discount')}} <span class="text-danger">*</span></label>
                                <div class="row gutters-5">
                                    <div class="col-7">
                                        <input type="number" min="0" value="0" step="0.01" placeholder="{{ translate('Discount') }}" name="discount" class="form-control" required>
                                    </div>
                                    <div class="col-5">
                                        <select class="form-control aiz-selectpicker" name="discount_type">
                                            <option value="amount">{{translate('Flat')}}</option>
                                            <option value="percent">{{translate('Percent')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-2" id="quantity">
                                <label class="ap-label">{{translate('Quantity')}} <span class="text-danger">*</span></label>
                                <input type="number" min="0" value="0" step="1" placeholder="{{ translate('Quantity') }}" name="current_stock" class="form-control" required>
                            </div>
                        </div>

                        <div class="sku_combination mt-3" id="sku_combination"></div>
                    </div>
                </div>

                <!-- 5. Product Description -->
                <div class="ap-card" id="sec-description">
                    <div class="ap-card-header">
                        <span class="ap-card-icon"><i class="las la-align-left"></i></span>
                        <div>
                            <h5 class="ap-card-title">{{translate('Product Description')}}</h5>
                            <p class="ap-card-desc">{{translate('Editorial summary and full product story')}}</p>
                        </div>
                    </div>
                    <div class="ap-card-body">
                        <div class="mb-3">
                            <label class="ap-label">{{translate('Short Description')}}</label>
                            <textarea class="form-control" name="short_description" rows="3" placeholder="{{ translate('Concise editorial summary for Quick View modal') }}"></textarea>
                        </div>
                        <div>
                            <label class="ap-label">{{translate('Description')}}</label>
                            <textarea class="aiz-text-editor" name="description"></textarea>
                        </div>
                    </div>
                </div>

                <!-- 6. Clothing & Fit Details -->
                <div class="ap-card" id="sec-fit">
                    <div class="ap-card-header">
                        <span class="ap-card-icon"><i class="las la-tshirt"></i></span>
                        <div>
                            <h5 class="ap-card-title">{{translate('Clothing & Fit Details')}}</h5>
                            <p class="ap-card-desc">{{translate('Composition, sizing measurements, care, and traceability')}}</p>
                        </div>
                    </div>
                    <div class="ap-card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Badge Text')}}</label>
                                <input type="text" class="form-control" name="badge_text" placeholder="{{ translate('e.g. BEST SELLER, ECO CERTIFIED, NEW ARRIVAL, LIMITED') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Fabric Composition')}}</label>
                                <input type="text" class="form-control" name="fabric_composition" placeholder="{{ translate('e.g. 100% Organic Cotton / 100% Merino Wool') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Fit Type')}}</label>
                                <input type="text" class="form-control" name="fit_type" placeholder="{{ translate('e.g. Boxy Fit, Tailored Fit, Relaxed Fit') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Model Info')}}</label>
                                <input type="text" class="form-control" name="model_info" placeholder="{{ translate('e.g. Model is 6ft 1in and wears size M') }}">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="ap-label">{{translate('Size & Fit Guide')}}</label>
                                <select class="form-control aiz-selectpicker" name="size_guide_id" data-live-search="true">
                                    <option value="">{{ translate('None') }}</option>
                                    @foreach (\App\SizeGuide::where('status', 1)->get() as $sg)
                                        <option value="{{ $sg->id }}">{{ $sg->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @include('backend.product.products.size_measurements_form', ['product' => null])

                        <div class="ap-divider"></div>

                        <div class="mb-3">
                            <label class="ap-label">{{translate('Care Instructions')}}</label>
                            <textarea class="form-control" name="care_instructions" rows="2" placeholder="{{ translate('e.g. Hand wash cold, lay flat to dry') }}"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="ap-label">{{translate('Trust Badges (Quick View)')}}</label>
                            <div class="row gutters-5 mb-2">
                                <div class="col-4"><input type="text" class="form-control" name="trust_badge_icon[]" value="las la-leaf" placeholder="Icon class"></div>
                                <div class="col-8"><input type="text" class="form-control" name="trust_badge_text[]" placeholder="{{ translate('e.g. Sustainably milled & traceable') }}"></div>
                            </div>
                            <div class="row gutters-5">
                                <div class="col-4"><input type="text" class="form-control" name="trust_badge_icon[]" value="las la-sync-alt" placeholder="Icon class"></div>
                                <div class="col-8"><input type="text" class="form-control" name="trust_badge_text[]" placeholder="{{ translate('e.g. 30-Day complimentary exchanges') }}"></div>
                            </div>
                        </div>

                        <div>
                            <label class="ap-label">{{translate('Traceability (Supplier / Mill)')}}</label>
                            <input type="hidden" name="traceability_field_present" value="1">
                            <div class="row gutters-5">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <select name="trace_supplier_id[]" class="form-control aiz-selectpicker" data-live-search="true">
                                        <option value="">{{ translate('Select Supplier') }}</option>
                                        @foreach (\App\Supplier::all() as $sup)
                                            <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->country_code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <select name="trace_stage[]" class="form-control">
                                        <option value="">{{ translate('Stage') }}</option>
                                        <option value="raw_fibre">Raw Fibre</option>
                                        <option value="spinning">Spinning</option>
                                        <option value="weaving">Weaving</option>
                                        <option value="tanning">Tanning</option>
                                        <option value="assembly">Assembly</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0"><input type="text" class="form-control" name="trace_batch[]" placeholder="Batch Code"></div>
                                <div class="col-md-2"><input type="number" step="0.01" class="form-control" name="trace_carbon[]" placeholder="CO2 kg"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 7. PDF & SEO Meta Tags -->
                <div class="ap-card" id="sec-seo">
                    <div class="ap-card-header">
                        <span class="ap-card-icon"><i class="las la-search"></i></span>
                        <div>
                            <h5 class="ap-card-title">{{translate('SEO & Specification')}}</h5>
                            <p class="ap-card-desc">{{translate('Search engine metadata and downloadable specification')}}</p>
                        </div>
                    </div>
                    <div class="ap-card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('Meta Title')}}</label>
                                <input type="text" class="form-control" name="meta_title" placeholder="{{ translate('Meta Title') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="ap-label">{{translate('PDF Specification')}}</label>
                                <div class="input-group" data-toggle="aizuploader" data-type="document">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                    </div>
                                    <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                    <input type="hidden" name="pdf" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="ap-label">{{translate('Meta Description')}}</label>
                                <textarea name="meta_description" rows="4" class="form-control" placeholder="{{ translate('Write a concise search snippet...') }}"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label class="ap-label">{{ translate('Meta Image') }}</label>
                                <div class="input-group" data-toggle="aizuploader" data-type="image">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                                    </div>
                                    <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                    <input type="hidden" name="meta_img" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Sidebar -->
            <div class="col-lg-4">
                <div class="ap-sticky-sidebar">

                    <!-- Quick Navigation -->
                    <div class="ap-card">
                        <div class="ap-card-body py-3">
                            <div class="ap-label mb-2">{{translate('Quick Sections')}}</div>
                            <div class="ap-nav-pills">
                                <a href="#sec-info" class="ap-nav-pill">{{translate('Info')}}</a>
                                <a href="#sec-media" class="ap-nav-pill">{{translate('Media')}}</a>
                                <a href="#sec-variation" class="ap-nav-pill">{{translate('Variations')}}</a>
                                <a href="#sec-pricing" class="ap-nav-pill">{{translate('Pricing')}}</a>
                                <a href="#sec-description" class="ap-nav-pill">{{translate('Description')}}</a>
                                <a href="#sec-fit" class="ap-nav-pill">{{translate('Fit & Size')}}</a>
                                <a href="#sec-seo" class="ap-nav-pill">{{translate('SEO')}}</a>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Collections -->
                    <div class="ap-card">
                        <div class="ap-card-header">
                            <span class="ap-card-icon"><i class="las la-sliders-h"></i></span>
                            <div>
                                <h5 class="ap-card-title">{{translate('Status & Organization')}}</h5>
                                <p class="ap-card-desc">{{translate('Badges, flags, and collections')}}</p>
                            </div>
                        </div>
                        <div class="ap-card-body">
                            @php
                                $refund_request_addon = \App\Addon::where('unique_identifier', 'refund_request')->first();
                            @endphp
                            @if ($refund_request_addon != null && $refund_request_addon->activated == 1)
                                <div class="ap-switch-row">
                                    <div>
                                        <div class="ap-switch-title">{{translate('Refundable')}}</div>
                                        <div class="ap-switch-hint">{{translate('Allow return & refund requests')}}</div>
                                    </div>
                                    <label class="aiz-switch aiz-switch-success mb-0">
                                        <input type="checkbox" name="refundable" checked>
                                        <span></span>
                                    </label>
                                </div>
                            @endif

                            <div class="ap-switch-row">
                                <div>
                                    <div class="ap-switch-title">{{translate('Eco Certified')}}</div>
                                    <div class="ap-switch-hint">{{translate('Show eco badge on product')}}</div>
                                </div>
                                <label class="aiz-switch aiz-switch-success mb-0">
                                    <input type="checkbox" name="is_eco_certified" value="1">
                                    <span></span>
                                </label>
                            </div>

                            <div class="ap-switch-row mb-3">
                                <div>
                                    <div class="ap-switch-title">{{translate('New Arrival')}}</div>
                                    <div class="ap-switch-hint">{{translate('Highlight as new season drop')}}</div>
                                </div>
                                <label class="aiz-switch aiz-switch-success mb-0">
                                    <input type="checkbox" name="is_new_arrival" value="1">
                                    <span></span>
                                </label>
                            </div>

                            <div>
                                <label class="ap-label">{{translate('Collections')}}</label>
                                <input type="hidden" name="collections_field_present" value="1">
                                <select class="form-control aiz-selectpicker" name="collection_ids[]" multiple data-live-search="true">
                                    @foreach (\App\Collection::where('is_active', 1)->get() as $col)
                                        <option value="{{ $col->id }}">{{ $col->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Product Shipping Cost -->
                    @if (\App\BusinessSetting::where('type', 'shipping_type')->first()->value == 'product_wise_shipping')
                        <div class="ap-card">
                            <div class="ap-card-header">
                                <span class="ap-card-icon"><i class="las la-shipping-fast"></i></span>
                                <div>
                                    <h5 class="ap-card-title">{{translate('Product Shipping Cost')}}</h5>
                                    <p class="ap-card-desc">{{translate('Delivery rate configuration')}}</p>
                                </div>
                            </div>
                            <div class="ap-card-body">
                                <div class="ap-switch-row">
                                    <span class="ap-switch-title">{{translate('Free Shipping')}}</span>
                                    <label class="aiz-switch aiz-switch-success mb-0">
                                        <input type="radio" name="shipping_type" value="free" checked>
                                        <span></span>
                                    </label>
                                </div>
                                <div class="ap-switch-row mb-3">
                                    <span class="ap-switch-title">{{translate('Flat Rate')}}</span>
                                    <label class="aiz-switch aiz-switch-success mb-0">
                                        <input type="radio" name="shipping_type" value="flat_rate" checked>
                                        <span></span>
                                    </label>
                                </div>
                                <div>
                                    <label class="ap-label">{{translate('Shipping cost')}}</label>
                                    <input type="number" min="0" value="0" step="0.01" placeholder="{{ translate('Shipping cost') }}" name="flat_shipping_cost" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Sidebar Save CTA -->
                    <div class="ap-card">
                        <div class="ap-card-body">
                            <button type="submit" name="button" class="btn ap-save-btn btn-block py-3">
                                <i class="las la-check-circle mr-1"></i> {{ translate('Save Product') }}
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('script')

<script type="text/javascript">
    function add_more_customer_choice_option(i, name){
        $('#customer_choice_options').append('<div class="form-group row"><div class="col-md-3"><input type="hidden" name="choice_no[]" value="'+i+'"><input type="text" class="form-control" name="choice[]" value="'+name+'" placeholder="{{ translate('Choice Title') }}" readonly></div><div class="col-md-8"><input type="text" class="form-control aiz-tag-input" name="choice_options_'+i+'[]" placeholder="{{ translate('Enter choice values') }}" data-on-change="update_sku"></div></div>');

    	AIZ.plugins.tagify();
    }

	$('input[name="colors_active"]').on('change', function() {
	    if(!$('input[name="colors_active"]').is(':checked')){
			$('#colors').prop('disabled', true);
		}
		else{
			$('#colors').prop('disabled', false);
		}
		update_sku();
	});

	$('#colors').on('change', function() {
	    update_sku();
	});

	$('input[name="unit_price"]').on('keyup', function() {
	    update_sku();
	});

	$('input[name="name"]').on('keyup', function() {
	    update_sku();
	});

	function delete_row(em){
		$(em).closest('.form-group row').remove();
		update_sku();
	}

    function delete_variant(em){
		$(em).closest('.variant').remove();
	}

	function update_sku(){
		$.ajax({
		   type:"POST",
		   url:'{{ route('products.sku_combination') }}',
		   data:$('#choice_form').serialize(),
		   success: function(data){
			   $('#sku_combination').html(data);
			   if (typeof AIZ !== 'undefined' && AIZ.uploader && typeof AIZ.uploader.previewGenerate === 'function') {
				   AIZ.uploader.previewGenerate();
			   }
			   if (data.length > 1) {
				   $('#quantity').hide();
			   }
			   else {
					$('#quantity').show();
			   }
		   }
	   });
	}

	$('#choice_attributes').on('change', function() {
		$('#customer_choice_options').html(null);
		$.each($("#choice_attributes option:selected"), function(){
            add_more_customer_choice_option($(this).val(), $(this).text());
        });
		update_sku();
	});


</script>

@endsection
