@extends('backend.layouts.app')

@section('content')
<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header"><h5 class="mb-0 h6">{{ translate('Add New Supplier / Mill') }}</h5></div>
        <div class="card-body">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Name') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9"><input type="text" name="name" class="form-control" placeholder="Biella Merino Mill" required></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Type') }}</label>
                    <div class="col-md-9">
                        <select name="type" class="form-control aiz-selectpicker">
                            <option value="mill">Mill</option>
                            <option value="farm">Farm</option>
                            <option value="tannery">Tannery</option>
                            <option value="atelier">Atelier</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Country Code & Region') }}</label>
                    <div class="col-md-3"><input type="text" name="country_code" maxlength="2" class="form-control" placeholder="IT"></div>
                    <div class="col-md-6"><input type="text" name="region" class="form-control" placeholder="Piedmont"></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Certification') }}</label>
                    <div class="col-md-9"><input type="text" name="certification" class="form-control" placeholder="GOTS / RWS / OEKO-TEX"></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Website') }}</label>
                    <div class="col-md-9"><input type="url" name="website" class="form-control"></div>
                </div>
                <div class="text-right"><button type="submit" class="btn btn-primary">{{ translate('Save') }}</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
