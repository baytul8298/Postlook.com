@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6"><h1 class="h3">{{ translate('Press Mentions') }}</h1></div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('press_mentions.create') }}" class="btn btn-primary"><span>{{ translate('Add New Press Mention') }}</span></a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Publication') }}</th>
                    <th>{{ translate('Order') }}</th>
                    <th>{{ translate('Status') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mentions as $key => $mention)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="fw-600">{{ $mention->publication_name }}</td>
                        <td>{{ $mention->sort_order }}</td>
                        <td><span class="badge badge-inline {{ $mention->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $mention->is_active ? translate('Active') : translate('Inactive') }}</span></td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('press_mentions.edit', $mention->id) }}"><i class="las la-edit"></i></a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('press_mentions.destroy', $mention->id) }}"><i class="las la-trash"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">{{ $mentions->links() }}</div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
