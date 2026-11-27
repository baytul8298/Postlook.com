@extends('backend.layouts.app')

@section('content')
<div class="col-lg-6 mx-auto">
    <div class="card">
        <div class="card-header"><h5 class="mb-0 h6">{{ translate('Edit Color') }}</h5></div>
        <div class="card-body">
            <form action="{{ route('colors.update', $color->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Name') }}</label>
                    <div class="col-md-9"><input type="text" name="name" value="{{ $color->name }}" class="form-control" required></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Color Code') }}</label>
                    <div class="col-md-9"><input type="text" name="code" value="{{ $color->code }}" class="form-control" required></div>
                </div>
                <div class="text-right"><button type="submit" class="btn btn-primary">{{ translate('Update') }}</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
