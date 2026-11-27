@extends('backend.layouts.app')

@section('content')
<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header"><h5 class="mb-0 h6">{{ translate('Edit Supplier / Mill') }}</h5></div>
        <div class="card-body">
            <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Name') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9"><input type="text" name="name" value="{{ $supplier->name }}" class="form-control" required></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Type') }}</label>
                    <div class="col-md-9">
                        <select name="type" class="form-control aiz-selectpicker">
                            @foreach(['mill' => 'Mill', 'farm' => 'Farm', 'tannery' => 'Tannery', 'atelier' => 'Atelier'] as $val => $lbl)
                                <option value="{{ $val }}" @if($supplier->type == $val) selected @endif>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Country Code & Region') }}</label>
                    <div class="col-md-3"><input type="text" name="country_code" maxlength="2" value="{{ $supplier->country_code }}" class="form-control"></div>
                    <div class="col-md-6"><input type="text" name="region" value="{{ $supplier->region }}" class="form-control"></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Certification') }}</label>
                    <div class="col-md-9"><input type="text" name="certification" value="{{ $supplier->certification }}" class="form-control"></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Website') }}</label>
                    <div class="col-md-9"><input type="url" name="website" value="{{ $supplier->website }}" class="form-control"></div>
                </div>
                <div class="text-right"><button type="submit" class="btn btn-primary">{{ translate('Update') }}</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
