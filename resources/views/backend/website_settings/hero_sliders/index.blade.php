@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Hero Sliders') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('sliders.create') }}" class="btn btn-primary">
                <span>{{ translate('Add New Hero Slide') }}</span>
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('All Hero Slides') }}</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Photo') }}</th>
                    <th>{{ translate('Headline & Eyebrow') }}</th>
                    <th>{{ translate('Featured Product') }}</th>
                    <th>{{ translate('Order') }}</th>
                    <th>{{ translate('Published') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sliders as $key => $slider)
                    <tr>
                        <td>{{ ($key + 1) + ($sliders->currentPage() - 1) * $sliders->perPage() }}</td>
                        <td>
                            <img src="{{ is_numeric($slider->photo) ? uploaded_asset($slider->photo) : my_asset($slider->photo) }}" alt="{{ $slider->title }}" class="h-50px rounded">
                        </td>
                        <td>
                            <div class="fs-11 text-uppercase text-muted">{{ $slider->eyebrow_text }}</div>
                            <div class="fw-600">{{ $slider->title }}</div>
                        </td>
                        <td>{{ optional($slider->featuredProduct)->name ?? '—' }}</td>
                        <td>{{ $slider->sort_order }}</td>
                        <td>
                            <span class="badge badge-inline {{ $slider->published ? 'badge-success' : 'badge-secondary' }}">
                                {{ $slider->published ? translate('Published') : translate('Draft') }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('sliders.edit', $slider->id) }}" title="{{ translate('Edit') }}">
                                <i class="las la-edit"></i>
                            </a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('sliders.destroy', $slider->id) }}" title="{{ translate('Delete') }}">
                                <i class="las la-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $sliders->links() }}
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
