@extends('backend.layouts.app')

@section('content')
<div class="col-lg-8 mx-auto">
    <div class="card">
        <div class="card-header"><h5 class="mb-0 h6">{{ translate('Edit Press Mention') }}</h5></div>
        <div class="card-body">
            <form action="{{ route('press_mentions.update', $mention->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Publication Name') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9"><input type="text" name="publication_name" value="{{ $mention->publication_name }}" class="form-control" required></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Quote (Optional)') }}</label>
                    <div class="col-md-9"><textarea name="quote" rows="2" class="form-control">{{ $mention->quote }}</textarea></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Article URL') }}</label>
                    <div class="col-md-9"><input type="text" name="article_url" value="{{ $mention->article_url }}" class="form-control"></div>
                </div>
                <div class="form-group row">
                    <label class="col-md-3 col-form-label">{{ translate('Sort Order') }}</label>
                    <div class="col-md-4"><input type="number" name="sort_order" value="{{ $mention->sort_order }}" class="form-control"></div>
                    <label class="col-md-2 col-form-label text-md-right">{{ translate('Active') }}</label>
                    <div class="col-md-3"><label class="aiz-switch aiz-switch-success mb-0 mt-2"><input type="checkbox" name="is_active" value="1" @if($mention->is_active) checked @endif><span></span></label></div>
                </div>
                <div class="text-right"><button type="submit" class="btn btn-primary">{{ translate('Update') }}</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
