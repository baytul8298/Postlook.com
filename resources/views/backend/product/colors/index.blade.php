@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="align-items-center">
        <h1 class="h3">{{ translate('All Colors') }}</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{ translate('Colors') }}</h5>
                <form id="sort_colors" action="" method="GET">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="search" value="{{ $sort_search ?? '' }}" placeholder="{{ translate('Type name or code & Enter') }}">
                    </div>
                </form>
            </div>
            <div class="card-body">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ translate('Name') }}</th>
                            <th>{{ translate('Color') }}</th>
                            <th>{{ translate('Code') }}</th>
                            <th class="text-right">{{ translate('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($colors as $key => $color)
                            <tr>
                                <td>{{ ($key + 1) + ($colors->currentPage() - 1) * $colors->perPage() }}</td>
                                <td>{{ $color->name }}</td>
                                <td><span class="size-25px d-inline-block rounded border" style="background: {{ $color->code }};"></span></td>
                                <td>{{ $color->code }}</td>
                                <td class="text-right">
                                    <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('colors.edit', $color->id) }}"><i class="las la-edit"></i></a>
                                    <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('colors.destroy', $color->id) }}"><i class="las la-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="aiz-pagination">{{ $colors->appends(request()->input())->links() }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header"><h5 class="mb-0 h6">{{ translate('Add New Color') }}</h5></div>
            <div class="card-body">
                <form action="{{ route('colors.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label>{{ translate('Name') }}</label>
                        <input type="text" name="name" class="form-control" placeholder="{{ translate('e.g. Warm Taupe') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>{{ translate('Color Code') }}</label>
                        <input type="text" name="code" class="form-control" placeholder="#8B7E74" required>
                    </div>
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">{{ translate('Save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
