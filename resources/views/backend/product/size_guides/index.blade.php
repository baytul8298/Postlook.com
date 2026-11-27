@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Size & Fit Guides') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('size_guides.create') }}" class="btn btn-primary">
                <span>{{ translate('Add New Size Guide') }}</span>
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0 h6">{{ translate('All Size Guides') }}</h5>
    </div>
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Name') }}</th>
                    <th>{{ translate('Unit') }}</th>
                    <th>{{ translate('Columns') }}</th>
                    <th>{{ translate('Status') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($size_guides as $key => $guide)
                    <tr>
                        <td>{{ ($key + 1) + ($size_guides->currentPage() - 1) * $size_guides->perPage() }}</td>
                        <td>{{ $guide->name }}</td>
                        <td><span class="badge badge-inline badge-secondary">{{ strtoupper($guide->unit) }}</span></td>
                        <td>{{ is_array($guide->columns_json) ? implode(', ', $guide->columns_json) : '' }}</td>
                        <td>
                            @if($guide->status)
                                <span class="badge badge-inline badge-success">{{ translate('Active') }}</span>
                            @else
                                <span class="badge badge-inline badge-danger">{{ translate('Inactive') }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('size_guides.edit', $guide->id) }}" title="{{ translate('Edit') }}">
                                <i class="las la-edit"></i>
                            </a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('size_guides.destroy', $guide->id) }}" title="{{ translate('Delete') }}">
                                <i class="las la-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $size_guides->links() }}
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
