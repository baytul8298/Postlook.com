@extends('backend.layouts.app')

@section('content')
@php
    $columnsText = is_array($size_guide->columns_json) ? implode(', ', $size_guide->columns_json) : '';
    $rowsText = '';
    if (is_array($size_guide->rows_json)) {
        $rowsText = implode("\n", array_map(fn($r) => implode(', ', $r), $size_guide->rows_json));
    }
@endphp
<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Edit Size & Fit Guide') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('size_guides.update', $size_guide->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Guide Name') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="text" name="name" value="{{ $size_guide->name }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Measurement Unit') }}</label>
                    <div class="col-md-9">
                        <select name="unit" class="form-control aiz-selectpicker">
                            <option value="in" @if($size_guide->unit == 'in') selected @endif>Inches (in)</option>
                            <option value="cm" @if($size_guide->unit == 'cm') selected @endif>Centimeters (cm)</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Columns (Comma Separated)') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="text" name="columns_text" value="{{ $columnsText }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Rows (One Row Per Line)') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <textarea name="rows_text" rows="5" class="form-control" required>{{ $rowsText }}</textarea>
                        <small class="text-muted">{{ translate('Separate each cell with a comma, and each size row on a new line.') }}</small>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Fit Note') }}</label>
                    <div class="col-md-9">
                        <textarea name="fit_note" rows="2" class="form-control">{{ $size_guide->fit_note }}</textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Active') }}</label>
                    <div class="col-md-9">
                        <label class="aiz-switch aiz-switch-success mb-0 mt-2">
                            <input type="checkbox" name="status" value="1" @if($size_guide->status) checked @endif>
                            <span></span>
                        </label>
                    </div>
                </div>
                <div class="form-group mb-0 text-right">
                    <button type="submit" class="btn btn-primary">{{ translate('Update') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
