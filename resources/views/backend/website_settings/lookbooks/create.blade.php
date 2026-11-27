@extends('backend.layouts.app')

@section('content')
<div class="col-lg-10 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Add New Lookbook') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('lookbooks.store') }}" method="POST">
                @csrf
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Eyebrow Text') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="eyebrow_text" class="form-control" placeholder="{{ translate('e.g. THE SEASONAL EDIT') }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Title') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="text" name="title" class="form-control" value="The Modern Uniform" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Subtitle') }}</label>
                    <div class="col-md-9">
                        <textarea name="subtitle" rows="2" class="form-control"></textarea>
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
                            <input type="hidden" name="image" class="selected-files" required>
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Quote Text & Author') }}</label>
                    <div class="col-md-6">
                        <input type="text" name="quote_text" class="form-control" placeholder="{{ translate('Editorial quote below image') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="quote_author" class="form-control" placeholder="{{ translate('Author / Collection') }}">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Hint Bar Text') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="hint_text" class="form-control" value="Hover or click hotspots to inspect individual garments">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Sort Order & Active') }}</label>
                    <div class="col-md-4">
                        <input type="number" name="sort_order" value="0" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <label class="aiz-switch aiz-switch-success mb-0 mt-2">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span></span>
                        </label>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">{{ translate('Interactive Hotspot Pins (1, 2, 3, 4...)') }}</h6>
                    <button type="button" class="btn btn-soft-primary btn-sm" onclick="addHotspotRow()">+ {{ translate('Add Hotspot') }}</button>
                </div>
                <div id="hotspot-rows"></div>

                <div class="form-group mb-0 text-right mt-4">
                    <button type="submit" class="btn btn-primary">{{ translate('Save Lookbook') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function hotspotTemplate(num) {
        return `<div class="row gutters-5 mb-2 hotspot-row">
            <div class="col-md-1"><input type="number" name="hotspot_number[]" value="${num}" class="form-control" placeholder="#"></div>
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
        </div>`;
    }
    function addHotspotRow() {
        var count = $('#hotspot-rows .hotspot-row').length + 1;
        $('#hotspot-rows').append(hotspotTemplate(count));
    }
    $(document).ready(function(){ addHotspotRow(); });
</script>
@endsection
