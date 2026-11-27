@extends('backend.layouts.app')

@section('content')
<div class="col-lg-9 mx-auto">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0 h6">{{ translate('Edit Hero Slide') }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('sliders.update', $slider->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Eyebrow Text') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="eyebrow_text" value="{{ $slider->eyebrow_text }}" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Headline Title') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <input type="text" name="title" value="{{ $slider->title }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Subtitle') }}</label>
                    <div class="col-md-9">
                        <textarea name="subtitle" rows="2" class="form-control">{{ $slider->subtitle }}</textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Image Pill Badge') }}</label>
                    <div class="col-md-9">
                        <input type="text" name="badge_text" value="{{ $slider->badge_text }}" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Hero Photo') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="photo" class="selected-files" value="{{ $slider->photo }}" required>
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Primary CTA') }}</label>
                    <div class="col-md-4">
                        <input type="text" name="cta_primary_text" value="{{ $slider->cta_primary_text }}" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="cta_primary_url" value="{{ $slider->cta_primary_url }}" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Secondary CTA') }}</label>
                    <div class="col-md-4">
                        <input type="text" name="cta_secondary_text" value="{{ $slider->cta_secondary_text }}" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="cta_secondary_url" value="{{ $slider->cta_secondary_url }}" class="form-control">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Floating Spotlight Product') }}</label>
                    <div class="col-md-9">
                        <select name="featured_product_id" class="form-control aiz-selectpicker" data-live-search="true">
                            <option value="">{{ translate('None') }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" @if($slider->featured_product_id == $product->id) selected @endif>{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Sort Order') }}</label>
                    <div class="col-md-4">
                        <input type="number" name="sort_order" value="{{ $slider->sort_order }}" class="form-control">
                    </div>
                    <label class="col-md-2 col-form-label text-md-right">{{ translate('Published') }}</label>
                    <div class="col-md-3">
                        <label class="aiz-switch aiz-switch-success mb-0 mt-2">
                            <input type="checkbox" name="published" value="1" @if($slider->published) checked @endif>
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
