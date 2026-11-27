@extends('backend.layouts.app')

@section('content')
<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header"><h5 class="mb-0 h6">{{ translate('Edit Collection') }}</h5></div>
        <div class="card-body">
            <form action="{{ route('collections.update', $collection->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Name') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9"><input type="text" name="name" value="{{ $collection->name }}" class="form-control" required></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Slug') }}</label>
                    <div class="col-md-9"><input type="text" name="slug" value="{{ $collection->slug }}" class="form-control"></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Season Label') }}</label>
                    <div class="col-md-9"><input type="text" name="season_label" value="{{ $collection->season_label }}" class="form-control"></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Description') }}</label>
                    <div class="col-md-9"><textarea name="description" rows="3" class="form-control">{{ $collection->description }}</textarea></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Banner') }}</label>
                    <div class="col-md-9">
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend"><div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div></div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="banner" value="{{ $collection->banner }}" class="selected-files">
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Sort Order & Active') }}</label>
                    <div class="col-md-4"><input type="number" name="sort_order" value="{{ $collection->sort_order }}" class="form-control"></div>
                    <div class="col-md-5"><label class="aiz-switch aiz-switch-success mb-0 mt-2"><input type="checkbox" name="is_active" value="1" @if($collection->is_active) checked @endif><span></span></label></div>
                </div>
                <div class="text-right"><button type="submit" class="btn btn-primary">{{ translate('Update') }}</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
