@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <h1 class="mb-0 h6">{{ translate('Edit Product') }}</h5>
</div>
<div class="col-lg-8 mx-auto">
	<form class="form form-horizontal mar-top" action="{{route('products.update', $product->id)}}" method="POST" enctype="multipart/form-data" id="choice_form">
		<input name="_method" type="hidden" value="POST">
		<input type="hidden" name="id" value="{{ $product->id }}">
        <input type="hidden" name="lang" value="{{ $lang }}">
		@csrf
		<div class="card">
            <ul class="nav nav-tabs nav-fill border-light">
                @foreach (\App\Language::all() as $key => $language)
                    <li class="nav-item">
                        <a class="nav-link text-reset @if ($language->code == $lang) active @else bg-soft-dark border-light border-left-0 @endif py-3" href="{{ route('products.admin.edit', ['id'=>$product->id, 'lang'=> $language->code] ) }}">
                            <img src="{{ static_asset('assets/img/flags/'.$language->code.'.png') }}" height="11" class="mr-1">
                            <span>{{$language->name}}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
			<div class="card-body">
				<div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Product Name')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
                    <div class="col-lg-8">
                        <input type="text" class="form-control" name="name" placeholder="{{translate('Product Name')}}" value="{{ $product->getTranslation('name', $lang) }}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Fabric / Material Subtitle')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
                    <div class="col-lg-8">
                        <input type="text" class="form-control" name="subtitle" placeholder="{{translate('e.g. Extra-Fine 19.5 Micron Australian Wool')}}" value="{{ $product->getTranslation('subtitle', $lang) }}">
                    </div>
                </div>
                
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">Serial Number</label>
                    <div class="col-md-8">
                        <input type="hidden" placeholder="{{translate('Serial Number')}}"  value="{{$product->product_sl}}" id="product_sl_number" name="product_sl_number" class="form-control" >
                        <input type="text" placeholder="{{translate('Serial Number')}}"  value="{{ $product->product_sl }}" id="product_sl" name="product_sl" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group row" id="category">
                    <label class="col-lg-3 col-from-label">{{translate('Category')}}</label>
                    <div class="col-lg-8">
                        <select class="form-control aiz-selectpicker" name="category_id" id="category_id" required>
                        	<option>{{ translate('Select an option') }}</option>
                        	@foreach($categories as $category)
                        	    <option value="{{$category->id}}" <?php if($product->category_id == $category->id) echo "selected"; ?> >{{ $category->getTranslation('name') }}</option>
                        	@endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group row" id="brand">
                    <label class="col-lg-3 col-from-label">{{translate('Brand')}}</label>
                    <div class="col-lg-8">
                        <select class="form-control aiz-selectpicker" name="brand_id" id="brand_id">
							<option value="">{{ ('Select Brand') }}</option>
							@foreach (\App\Brand::all() as $brand)
								<option value="{{ $brand->id }}" @if($product->brand_id == $brand->id) selected @endif>{{ $brand->getTranslation('name') }}</option>
							@endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Unit')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i> </label>
                    <div class="col-lg-8">
                        <input type="text" class="form-control" name="unit" placeholder="{{ translate('Unit (e.g. KG, Pc etc)') }}" value="{{$product->getTranslation('unit', $lang)}}" required>
                    </div>
                </div>
                <div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Minimum Qty')}}</label>
					<div class="col-lg-8">
						<input type="number" class="form-control" name="min_qty" value="@if($product->min_qty <= 1){{1}}@else{{$product->min_qty}}@endif" min="1" required>
					</div>
				</div>
                <div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Tags')}}</label>
                    <div class="col-lg-8">
                        <input type="text" class="form-control aiz-tag-input" name="tags[]" id="tags" value="{{ $product->tags }}" placeholder="{{ translate('Type to add a tag') }}" data-role="tagsinput" required>
                    </div>
                </div>
				@php
				    $pos_addon = \App\Addon::where('unique_identifier', 'pos_system')->first();
				@endphp
				@if ($pos_addon != null && $pos_addon->activated == 1)
					<div class="form-group row">
						<label class="col-lg-3 col-from-label">{{translate('Barcode')}}</label>
						<div class="col-lg-8">
							<input type="text" class="form-control" name="barcode" placeholder="{{ translate('Barcode') }}" value="{{ $product->barcode }}">
						</div>
					</div>
				@endif

				@php
				    $refund_request_addon = \App\Addon::where('unique_identifier', 'refund_request')->first();
				@endphp
				@if ($refund_request_addon != null && $refund_request_addon->activated == 1)
					<div class="form-group row">
						<label class="col-lg-3 col-from-label">{{translate('Refundable')}}</label>
						<div class="col-lg-8">
							<label class="aiz-switch aiz-switch-success mb-0" style="margin-top:5px;">
								<input type="checkbox" name="refundable" @if ($product->refundable == 1) checked @endif>
	                            <span class="slider round"></span></label>
							</label>
						</div>
					</div>
				@endif
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('Product Images')}}</h5>
			</div>
			<div class="card-body">

                <div class="form-group row">
                    <label class="col-md-3 col-form-label" for="signinSrEmail">{{translate('Gallery Images')}}</label>
                    <div class="col-md-8">
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="photos" value="{{ $product->photos }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label" for="signinSrEmail">{{translate('Thumbnail Image')}} <small>(290x300)</small></label>
                    <div class="col-md-8">
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="thumbnail_img" value="{{ $product->thumbnail_img }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                    </div>
                </div>
				{{-- <div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Gallery Images')}}</label>
					<div class="col-lg-8">
						<div id="photos">
							@if(is_array(json_decode($product->photos)))
								@foreach (json_decode($product->photos) as $key => $photo)
									<div class="col-md-4 col-sm-4 col-xs-6">
										<div class="img-upload-preview">
											<img loading="lazy"  src="{{ uploaded_asset($photo) }}" alt="" class="img-responsive">
											<input type="hidden" name="previous_photos[]" value="{{ $photo }}">
											<button type="button" class="btn btn-danger close-btn remove-files"><i class="fa fa-times"></i></button>
										</div>
									</div>
								@endforeach
							@endif
						</div>
					</div>
				</div> --}}
				{{-- <div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Thumbnail Image')}} <small>(290x300)</small></label>
					<div class="col-lg-8">
						<div id="thumbnail_img">
							@if ($product->thumbnail_img != null)
								<div class="col-md-4 col-sm-4 col-xs-6">
									<div class="img-upload-preview">
										<img loading="lazy"  src="{{ uploaded_asset($product->thumbnail_img) }}" alt="" class="img-responsive">
										<input type="hidden" name="previous_thumbnail_img" value="{{ $product->thumbnail_img }}">
										<button type="button" class="btn btn-danger close-btn remove-files"><i class="fa fa-times"></i></button>
									</div>
								</div>
							@endif
						</div>
					</div>
				</div> --}}
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('Product Videos')}}</h5>
			</div>
			<div class="card-body">
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Video Provider')}}</label>
					<div class="col-lg-8">
						<select class="form-control aiz-selectpicker" name="video_provider" id="video_provider">
							<option value="youtube" <?php if($product->video_provider == 'youtube') echo "selected";?> >{{translate('Youtube')}}</option>
							<option value="dailymotion" <?php if($product->video_provider == 'dailymotion') echo "selected";?> >{{translate('Dailymotion')}}</option>
							<option value="vimeo" <?php if($product->video_provider == 'vimeo') echo "selected";?> >{{translate('Vimeo')}}</option>
						</select>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Video Link')}}</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" name="video_link" value="{{ $product->video_link }}" placeholder="{{ translate('Video Link') }}">
					</div>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('Product Variation')}}</h5>
			</div>
			<div class="card-body">
				<div class="form-group row">
					<div class="col-lg-3">
						<input type="text" class="form-control" value="{{translate('Colors')}}" disabled>
					</div>
					<div class="col-lg-8">
						<select class="form-control aiz-selectpicker" data-live-search="true" data-selected-text-format="count" name="colors[]" id="colors" multiple>
							@foreach (\App\Color::orderBy('name', 'asc')->get() as $key => $color)
								<option
									value="{{ $color->code }}"
									data-content="<span><span class='size-15px d-inline-block mr-2 rounded border' style='background:{{ $color->code }}'></span><span>{{ $color->name }}</span></span>"
									<?php if(in_array($color->code, json_decode($product->colors))) echo 'selected'?>
								></option>
							@endforeach
						</select>
					</div>
					<div class="col-lg-1">
                        <label class="aiz-switch aiz-switch-success mb-0">
                            <input value="1" type="checkbox" name="colors_active" <?php if(count(json_decode($product->colors)) > 0) echo "checked";?> >
                            <span></span>
                        </label>
					</div>
				</div>

				<div class="form-group row">
					<div class="col-lg-3">
						<input type="text" class="form-control" value="{{translate('Attributes')}}" disabled>
					</div>
                    <div class="col-lg-8">
                        <select name="choice_attributes[]" id="choice_attributes" data-selected-text-format="count" data-live-search="true" class="form-control aiz-selectpicker" multiple data-placeholder="{{ translate('Choose Attributes') }}">
							@foreach (\App\Attribute::all() as $key => $attribute)
								<option value="{{ $attribute->id }}" @if($product->attributes != null && in_array($attribute->id, json_decode($product->attributes, true))) selected @endif>{{ $attribute->getTranslation('name') }}</option>
							@endforeach
                        </select>
                    </div>
                </div>

				<div class="">
					<p>{{ translate('Choose the attributes of this product and then input values of each attribute') }}</p>
					<br>
				</div>

				<div class="customer_choice_options" id="customer_choice_options">
					@foreach (json_decode($product->choice_options) as $key => $choice_option)
						<div class="form-group row">
							<div class="col-lg-3">
								<input type="hidden" name="choice_no[]" value="{{ $choice_option->attribute_id }}">
								<input type="text" class="form-control" name="choice[]" value="{{ \App\Attribute::find($choice_option->attribute_id)->getTranslation('name') }}" placeholder="{{ translate('Choice Title') }}" disabled>
							</div>
							<div class="col-lg-8">
								<input type="text" class="form-control aiz-tag-input" name="choice_options_{{ $choice_option->attribute_id }}[]" placeholder="{{ translate('Enter choice values') }}" value="{{ implode(',', $choice_option->values) }}" data-on-change="update_sku">
							</div>
						</div>
					@endforeach
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('Product price + stock')}}</h5>
			</div>
			<div class="card-body">
				<div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Unit price')}}</label>
                    <div class="col-lg-6">
                        <input type="text" placeholder="{{translate('Unit price')}}" name="unit_price" class="form-control" value="{{$product->unit_price}}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Purchase price')}}</label>
                    <div class="col-lg-6">
                        <input type="number" min="0" step="0.01" placeholder="{{translate('Purchase price')}}" name="purchase_price" class="form-control" value="{{$product->purchase_price}}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Tax')}}</label>
                    <div class="col-lg-6">
                        <input type="number" min="0" step="0.01" placeholder="{{translate('tax')}}" name="tax" class="form-control" value="{{$product->tax}}" required>
                    </div>
                    <div class="col-lg-3">
                        <select class="form-control aiz-selectpicker" name="tax_type" required>
                        	<option value="amount" <?php if($product->tax_type == 'amount') echo "selected";?> >{{translate('Flat')}}</option>
                        	<option value="percent" <?php if($product->tax_type == 'percent') echo "selected";?> >{{translate('Percent')}}</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Discount')}}</label>
                    <div class="col-lg-6">
                        <input type="number" min="0" step="0.01" placeholder="{{translate('Discount')}}" name="discount" class="form-control" value="{{ $product->discount }}" required>
                    </div>
                    <div class="col-lg-3">
                        <select class="form-control aiz-selectpicker" name="discount_type" required>
                        	<option value="amount" <?php if($product->discount_type == 'amount') echo "selected";?> >{{translate('Flat')}}</option>
                        	<option value="percent" <?php if($product->discount_type == 'percent') echo "selected";?> >{{translate('Percent')}}</option>
                        </select>
                    </div>
                </div>
				<div class="form-group row" id="quantity">
					<label class="col-lg-3 col-from-label">{{translate('Quantity')}}</label>
					<div class="col-lg-6">
						<input type="number" value="{{ $product->current_stock }}" step="1" placeholder="{{translate('Quantity')}}" name="current_stock" class="form-control" required>
					</div>
				</div>
				<br>
				<div class="sku_combination" id="sku_combination">

				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('Product Description')}}</h5>
			</div>
			<div class="card-body">
				<div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Short Description')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
                    <div class="col-lg-9">
                        <textarea class="form-control" name="short_description" rows="3">{{ $product->getTranslation('short_description', $lang) }}</textarea>
                    </div>
                </div>
				<div class="form-group row">
                    <label class="col-lg-3 col-from-label">{{translate('Description')}} <i class="las la-language text-danger" title="{{translate('Translatable')}}"></i></label>
                    <div class="col-lg-9">
                        <textarea class="aiz-text-editor" name="description">{{ $product->getTranslation('description', $lang) }}</textarea>
                    </div>
                </div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('Clothing & Fit Details')}}</h5>
			</div>
			<div class="card-body">
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Badge Text')}}</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" name="badge_text" value="{{ $product->badge_text }}" placeholder="{{ translate('e.g. BEST SELLER, ECO CERTIFIED, NEW ARRIVAL, LIMITED') }}">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Eco Certified')}}</label>
					<div class="col-lg-8">
						<label class="aiz-switch aiz-switch-success mb-0 mt-2">
							<input type="checkbox" name="is_eco_certified" value="1" @if($product->is_eco_certified) checked @endif>
							<span></span>
						</label>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('New Arrival')}}</label>
					<div class="col-lg-8">
						<label class="aiz-switch aiz-switch-success mb-0 mt-2">
							<input type="checkbox" name="is_new_arrival" value="1" @if($product->is_new_arrival) checked @endif>
							<span></span>
						</label>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Fabric Composition')}}</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" name="fabric_composition" value="{{ $product->fabric_composition }}" placeholder="{{ translate('e.g. 100% Organic Cotton / 100% Merino Wool') }}">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Fit Type')}}</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" name="fit_type" value="{{ $product->fit_type }}" placeholder="{{ translate('e.g. Boxy Fit, Tailored Fit, Relaxed Fit') }}">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Model Info')}}</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" name="model_info" value="{{ $product->model_info }}" placeholder="{{ translate('e.g. Model is 6ft 1in and wears size M') }}">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Size & Fit Guide')}}</label>
					<div class="col-lg-8">
						<select class="form-control aiz-selectpicker" name="size_guide_id" data-live-search="true">
							<option value="">{{ translate('None') }}</option>
							@foreach (\App\SizeGuide::where('status', 1)->get() as $sg)
								<option value="{{ $sg->id }}" @if($product->size_guide_id == $sg->id) selected @endif>{{ $sg->name }}</option>
							@endforeach
						</select>
					</div>
				</div>
				@include('backend.product.products.size_measurements_form', ['product' => $product])
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Care Instructions')}}</label>
					<div class="col-lg-8">
						<textarea class="form-control" name="care_instructions" rows="2">{{ $product->care_instructions }}</textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Collections')}}</label>
					<div class="col-lg-8">
						<input type="hidden" name="collections_field_present" value="1">
						@php $selectedCols = $product->collections->pluck('id')->toArray(); @endphp
						<select class="form-control aiz-selectpicker" name="collection_ids[]" multiple data-live-search="true">
							@foreach (\App\Collection::where('is_active', 1)->get() as $col)
								<option value="{{ $col->id }}" @if(in_array($col->id, $selectedCols)) selected @endif>{{ $col->name }}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Trust Badges (Quick View)')}}</label>
					<div class="col-lg-8">
						@php $tBadges = $product->trust_badges ?? []; @endphp
						<div class="row gutters-5 mb-2">
							<div class="col-4"><input type="text" class="form-control" name="trust_badge_icon[]" value="{{ $tBadges[0]['icon'] ?? 'las la-leaf' }}" placeholder="Icon class"></div>
							<div class="col-8"><input type="text" class="form-control" name="trust_badge_text[]" value="{{ $tBadges[0]['text'] ?? '' }}" placeholder="{{ translate('e.g. Sustainably milled & traceable') }}"></div>
						</div>
						<div class="row gutters-5">
							<div class="col-4"><input type="text" class="form-control" name="trust_badge_icon[]" value="{{ $tBadges[1]['icon'] ?? 'las la-sync-alt' }}" placeholder="Icon class"></div>
							<div class="col-8"><input type="text" class="form-control" name="trust_badge_text[]" value="{{ $tBadges[1]['text'] ?? '' }}" placeholder="{{ translate('e.g. 30-Day complimentary exchanges') }}"></div>
						</div>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Traceability (Supplier / Mill)')}}</label>
					<div class="col-lg-8">
						<input type="hidden" name="traceability_field_present" value="1">
						@php $firstTrace = $product->traceability->first(); @endphp
						<div class="row gutters-5">
							<div class="col-4">
								<select name="trace_supplier_id[]" class="form-control aiz-selectpicker" data-live-search="true">
									<option value="">{{ translate('Select Supplier') }}</option>
									@foreach (\App\Supplier::all() as $sup)
										<option value="{{ $sup->id }}" @if(optional($firstTrace)->supplier_id == $sup->id) selected @endif>{{ $sup->name }} ({{ $sup->country_code }})</option>
									@endforeach
								</select>
							</div>
							<div class="col-3">
								<select name="trace_stage[]" class="form-control">
									<option value="">{{ translate('Stage') }}</option>
									@foreach(['raw_fibre' => 'Raw Fibre', 'spinning' => 'Spinning', 'weaving' => 'Weaving', 'tanning' => 'Tanning', 'assembly' => 'Assembly'] as $stVal => $stLbl)
										<option value="{{ $stVal }}" @if(optional($firstTrace)->stage == $stVal) selected @endif>{{ $stLbl }}</option>
									@endforeach
								</select>
							</div>
							<div class="col-3"><input type="text" class="form-control" name="trace_batch[]" value="{{ optional($firstTrace)->batch_code }}" placeholder="Batch Code"></div>
							<div class="col-2"><input type="number" step="0.01" class="form-control" name="trace_carbon[]" value="{{ optional($firstTrace)->carbon_kg }}" placeholder="CO2 kg"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
		@if (\App\BusinessSetting::where('type', 'shipping_type')->first()->value == 'product_wise_shipping')
            <div class="card">
				<div class="card-header">
					<h5 class="mb-0 h6">{{translate('Product Shipping Cost')}}</h5>
				</div>
				<div class="card-body">
                    <div class="form-group row">
						<div class="col-lg-3">
							<div class="card-heading">
								<h5 class="mb-0 h6">{{translate('Free Shipping')}}</h5>
							</div>
						</div>
						<div class="col-lg-9">
							<div class="form-group row">
								<label class="col-lg-3 col-from-label">{{translate('Status')}}</label>
								<div class="col-lg-8">
									<label class="aiz-switch aiz-switch-success mb-0">
										<input type="radio" name="shipping_type" value="free" @if($product->shipping_type == 'free') checked @endif>
										<span></span>
									</label>
								</div>
							</div>
						</div>
					</div>

                    <div class="form-group row">
						<div class="col-lg-3">
							<div class="card-heading">
								<h5 class="mb-0 h6">{{translate('Flat Rate')}}</h5>
							</div>
						</div>
						<div class="col-lg-9">
							<div class="form-group row">
								<label class="col-lg-3 col-from-label">{{translate('Status')}}</label>
								<div class="col-lg-8">
									<label class="aiz-switch aiz-switch-success mb-0">
										<input type="radio" name="shipping_type" value="flat_rate" @if($product->shipping_type == 'flat_rate') checked @endif>
										<span></span>
									</label>
								</div>
							</div>
							<div class="form-group row">
								<label class="col-lg-3 col-from-label">{{translate('Shipping cost')}}</label>
								<div class="col-lg-8">
									<input type="number" min="0" value="{{ $product->shipping_cost }}" step="0.01" placeholder="{{ translate('Shipping cost') }}" name="flat_shipping_cost" class="form-control" required>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
        @endif
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('PDF Specification')}}</h5>
			</div>
			<div class="card-body">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label" for="signinSrEmail">{{translate('PDF Specification')}}</label>
                    <div class="col-md-8">
                        <div class="input-group" data-toggle="aizuploader">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="pdf" value="{{ $product->pdf }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                    </div>
                </div>
			</div>
		</div>
		<div class="card">
			<div class="card-header">
				<h5 class="mb-0 h6">{{translate('SEO Meta Tags')}}</h5>
			</div>
			<div class="card-body">
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Meta Title')}}</label>
					<div class="col-lg-8">
						<input type="text" class="form-control" name="meta_title" value="{{ $product->meta_title }}" placeholder="{{translate('Meta Title')}}">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-lg-3 col-from-label">{{translate('Description')}}</label>
					<div class="col-lg-8">
						<textarea name="meta_description" rows="8" class="form-control">{{ $product->meta_description }}</textarea>
					</div>
				</div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label" for="signinSrEmail">{{translate('Meta Images')}}</label>
                    <div class="col-md-8">
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="meta_img" value="{{ $product->meta_img }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm">
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{translate('Slug')}}</label>
                    <div class="col-md-8">
                        <input type="text" placeholder="{{translate('Slug')}}" id="slug" name="slug" value="{{ $product->slug }}" class="form-control">
                    </div>
                </div>
			</div>
		</div>
		<div class="mb-3 text-right">
			<button type="submit" name="button" class="btn btn-info">{{ translate('Update Product') }}</button>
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

	function delete_row(em){
		$(em).closest('.form-group').remove();
		update_sku();
	}

    function delete_variant(em){
		$(em).closest('.variant').remove();
	}

	function update_sku(){
		$.ajax({
		   type:"POST",
		   url:'{{ route('products.sku_combination_edit') }}',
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

    AIZ.plugins.tagify();

	$(document).ready(function(){
		update_sku();

		$('.remove-files').on('click', function(){
            $(this).parents(".col-md-4").remove();
        });
	});

	$('#choice_attributes').on('change', function() {
		$.each($("#choice_attributes option:selected"), function(j, attribute){
			flag = false;
			$('input[name="choice_no[]"]').each(function(i, choice_no) {
				if($(attribute).val() == $(choice_no).val()){
					flag = true;
				}
			});
            if(!flag){
				add_more_customer_choice_option($(attribute).val(), $(attribute).text());
			}
        });

		var str = @php echo $product->attributes @endphp;

		$.each(str, function(index, value){
			flag = false;
			$.each($("#choice_attributes option:selected"), function(j, attribute){
				if(value == $(attribute).val()){
					flag = true;
				}
			});
            if(!flag){
				$('input[name="choice_no[]"][value="'+value+'"]').parent().parent().remove();
			}
		});

		update_sku();
	});

</script>

@endsection
