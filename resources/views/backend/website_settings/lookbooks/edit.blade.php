@extends('backend.layouts.app')

@section('content')
<div class="col-lg-10 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Edit Lookbook') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('lookbooks.update', $lookbook->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Eyebrow Text') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="eyebrow_text" value="{{ $lookbook->eyebrow_text }}" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Title') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="text" name="title" value="{{ $lookbook->title }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Subtitle') }}</label>
                    <div class="col-md-9">
                        <textarea name="subtitle" rows="2" class="form-control">{{ $lookbook->subtitle }}</textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Editorial Image') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="image" value="{{ $lookbook->image }}" class="selected-files" required>
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Quote Text & Author') }}</label>
                    <div class="col-md-6">
                        <input type="text" name="quote_text" value="{{ $lookbook->quote_text }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="quote_author" value="{{ $lookbook->quote_author }}" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Hint Bar Text') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="hint_text" value="{{ $lookbook->hint_text }}" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Sort Order & Active') }}</label>
                    <div class="col-md-4">
                        <input type="number" name="sort_order" value="{{ $lookbook->sort_order }}" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <label class="aiz-switch aiz-switch-success mb-0 mt-2">
                            <input type="checkbox" name="is_active" value="1" @if($lookbook->is_active) checked @endif>
                            <span></span>
                        </label>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">{{ translate('Interactive Hotspot Pins (1, 2, 3, 4...)') }}</h6>
                    <button type="button" class="btn btn-soft-primary btn-sm" onclick="addHotspotRow()">+ {{ translate('Add Hotspot') }}</button>
                </div>
                <div id="hotspot-rows">
                    @foreach($lookbook->hotspots as $spot)
                        <div class="row gutters-5 mb-2 hotspot-row">
                            <div class="col-md-1"><input type="number" name="hotspot_number[]" value="{{ $spot->hotspot_number }}" class="form-control" placeholder="#"></div>
                            <div class="col-md-4">
                                <select name="hotspot_product_id[]" class="form-control">
                                    <option value="">{{ translate('Select Product') }}</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" @if($spot->product_id == $product->id) selected @endif>{{ $product->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2"><input type="number" step="0.01" min="0" max="100" name="hotspot_x[]" value="{{ $spot->x_percent }}" class="form-control" placeholder="X %"></div>
                            <div class="col-md-2"><input type="number" step="0.01" min="0" max="100" name="hotspot_y[]" value="{{ $spot->y_percent }}" class="form-control" placeholder="Y %"></div>
                            <div class="col-md-2"><input type="text" name="hotspot_label[]" value="{{ $spot->custom_label }}" class="form-control" placeholder="{{ translate('Label') }}"></div>
                            <div class="col-md-1"><button type="button" class="btn btn-soft-danger btn-sm" onclick="$(this).closest('.hotspot-row').remove()"><i class="las la-times"></i></button></div>
                        </div>
                    @endforeach
                </div>

                <div class="form-group mb-0 text-right mt-4">
                    <button type="submit" class="btn btn-primary">{{ translate('Update Lookbook') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function addHotspotRow() {
        var count = $('#hotspot-rows .hotspot-row').length + 1;
        $('#hotspot-rows').append(`<div class="row gutters-5 mb-2 hotspot-row">
            <div class="col-md-1"><input type="number" name="hotspot_number[]" value="${count}" class="form-control" placeholder="#"></div>
            <div class="col-md-4">
                <select name="hotspot_product_id[]" class="form-control">
                    <option value="">{{ translate('Select Product') }}</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="number" step="0.01" min="0" max="100" name="hotspot_x[]" value="50" class="form-control" placeholder="X %"></div>
            <div class="col-md-2"><input type="number" step="0.01" min="0" max="100" name="hotspot_y[]" value="50" class="form-control" placeholder="Y %"></div>
            <div class="col-md-2"><input type="text" name="hotspot_label[]" class="form-control" placeholder="{{ translate('Label') }}"></div>
            <div class="col-md-1"><button type="button" class="btn btn-soft-danger btn-sm" onclick="$(this).closest('.hotspot-row').remove()"><i class="las la-times"></i></button></div>
        </div>`);
    }
</script>
@endsection
