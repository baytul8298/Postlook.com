@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Craft Manifest Pillars') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('craft_pillars.create') }}" class="btn btn-primary">
                <span>{{ translate('Add New Pillar') }}</span>
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table aiz-table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Icon') }}</th>
                    <th>{{ translate('Title') }}</th>
                    <th>{{ translate('Description') }}</th>
                    <th>{{ translate('Order') }}</th>
                    <th>{{ translate('Status') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pillars as $key => $pillar)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><i class="{{ $pillar->icon }} fs-20"></i></td>
                        <td class="fw-600">{{ $pillar->title }}</td>
                        <td>{{ Str::limit($pillar->description, 60) }}</td>
                        <td>{{ $pillar->sort_order }}</td>
                        <td><span class="badge badge-inline {{ $pillar->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $pillar->is_active ? translate('Active') : translate('Inactive') }}</span></td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('craft_pillars.edit', $pillar->id) }}"><i class="las la-edit"></i></a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('craft_pillars.destroy', $pillar->id) }}"><i class="las la-trash"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">{{ $pillars->links() }}</div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
