@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6"><h1 class="h3">{{ translate('Suppliers & Mills (Traceability)') }}</h1></div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary"><span>{{ translate('Add New Supplier') }}</span></a>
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
                    <th>{{ translate('Type') }}</th>
                    <th>{{ translate('Origin') }}</th>
                    <th>{{ translate('Certification') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $key => $sup)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="fw-600">{{ $sup->name }}</td>
                        <td><span class="badge badge-inline badge-secondary text-uppercase">{{ $sup->type ?? '—' }}</span></td>
                        <td>{{ implode(', ', array_filter([$sup->region, $sup->country_code])) ?: '—' }}</td>
                        <td>{{ $sup->certification ?? '—' }}</td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('suppliers.edit', $sup->id) }}"><i class="las la-edit"></i></a>
                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('suppliers.destroy', $sup->id) }}"><i class="las la-trash"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="aiz-pagination">{{ $suppliers->links() }}</div>
    </div>
</div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
