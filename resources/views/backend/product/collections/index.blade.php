@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6"><h1 class="h3">{{ translate('Collections') }}</h1></div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('collections.create') }}" class="btn btn-primary"><span>{{ translate('Add New Collection') }}</span></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Name') }}</th>
                    <th>{{ translate('Season') }}</th>
                    <th>{{ translate('Products') }}</th>
                    <th>{{ translate('Status') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($collections as $key => $col)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="fw-600">{{ $col->name }}</td>
                        <td>{{ $col->season_label ?? '—' }}</td>
                        <td><span class="badge badge-inline badge-info">{{ $col->products_count }}</span></td>
                        <td><span class="badge badge-inline {{ $col->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $col->is_active ? translate('Active') : translate('Inactive') }}</span></td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('collections.edit', $col->id) }}"><i class="las la-edit"></i></a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('collections.destroy', $col->id) }}"><i class="las la-trash"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">{{ $collections->links() }}</div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
