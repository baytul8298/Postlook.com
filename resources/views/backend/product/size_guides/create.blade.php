@extends('backend.layouts.app')

@section('content')
<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Add New Size & Fit Guide') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('size_guides.store') }}" method="POST">
                @csrf
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Guide Name') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="text" name="name" class="form-control" placeholder="{{ translate('e.g. Tops & Knitwear') }}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Measurement Unit') }}</label>
                    <div class="col-md-9">
                        <select name="unit" class="form-control aiz-selectpicker">
                            <option value="in">Inches (in)</option>
                            <option value="cm">Centimeters (cm)</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Columns (Comma Separated)') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="text" name="columns_text" class="form-control" value="Size, Chest, Shoulder, Length" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Rows (One Row Per Line)') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <textarea name="rows_text" rows="5" class="form-control" required>S, 38, 17.0, 26.5
M, 40, 18.0, 27.5
L, 42, 19.0, 28.5
XL, 44, 20.0, 29.5</textarea>
                        <small class="text-muted">{{ translate('Separate each cell with a comma, and each size row on a new line.') }}</small>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Fit Note') }}</label>
                    <div class="col-md-9">
                        <textarea name="fit_note" rows="2" class="form-control" placeholder="{{ translate('e.g. Fits true to size. Take your normal size.') }}"></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Active') }}</label>
                    <div class="col-md-9">
                        <label class="aiz-switch aiz-switch-success mb-0 mt-2">
                            <input type="checkbox" name="status" value="1" checked>
                            <span></span>
                        </label>
                    </div>
                </div>
                <div class="form-group mb-0 text-right">
                    <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
