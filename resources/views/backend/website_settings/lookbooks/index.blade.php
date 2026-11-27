@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Lookbooks (Shop The Look)') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('lookbooks.create') }}" class="btn btn-primary">
                <span>{{ translate('Add New Lookbook') }}</span>
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('All Lookbooks') }}</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Image') }}</th>
                    <th>{{ translate('Title') }}</th>
                    <th>{{ translate('Hotspots') }}</th>
                    <th>{{ translate('Status') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lookbooks as $key => $lookbook)
                    <tr>
                        <td>{{ ($key + 1) + ($lookbooks->currentPage() - 1) * $lookbooks->perPage() }}</td>
                        <td><img src="{{ uploaded_asset($lookbook->image) }}" alt="{{ $lookbook->title }}" class="h-50px rounded"></td>
                        <td>
                            <div class="fs-11 text-uppercase text-muted">{{ $lookbook->eyebrow_text }}</div>
                            <div class="fw-600">{{ $lookbook->title }}</div>
                        </td>
                        <td><span class="badge badge-inline badge-info">{{ $lookbook->hotspots_count }} {{ translate('Pins') }}</span></td>
                        <td>
                            <span class="badge badge-inline {{ $lookbook->is_active ? 'badge-success' : 'badge-secondary' }}">
                                {{ $lookbook->is_active ? translate('Active') : translate('Draft') }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('lookbooks.edit', $lookbook->id) }}" title="{{ translate('Edit') }}">
                                <i class="las la-edit"></i>
                            </a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('lookbooks.destroy', $lookbook->id) }}" title="{{ translate('Delete') }}">
                                <i class="las la-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">{{ $lookbooks->links() }}</div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
