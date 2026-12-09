@extends('frontend.layouts.app')

@section('customer_panel', true)

@section('content')
<section class="@if(Auth::user()->user_type == 'customer') cp-page-section @else py-5 @endif">
    <div class="container">
        @if(Auth::user()->user_type == 'customer')
            <div class="mb-4">
                <h1 class="cp-page-title">{{ translate('My Orders') }}</h1>
                <p class="cp-page-subtitle mb-1">{{ translate('View and track all your orders') }}</p>
                <p class="fs-13 text-muted mb-0">
                    {{ translate('Placed an order without logging in?') }}
                    <a href="{{ route('orders.track') }}" class="fw-700 text-dark">{{ translate('Track it by reference.') }}</a>
                </p>
            </div>

            <div class="card">
                @if (count($orders) > 0)
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table aiz-table mb-0">
                                <thead>
                                    <tr>
                                        <th class="pl-4">{{ translate('Code')}}</th>
                                        <th>{{ translate('Date')}}</th>
                                        <th>{{ translate('Amount')}}</th>
                                        <th>{{ translate('Delivery Status')}}</th>
                                        <th>{{ translate('Payment Status')}}</th>
                                        <th class="text-right pr-4">{{ translate('Options')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $key => $order)
                                        @if (count($order->orderDetails) > 0)
                                            <tr>
                                                <td class="pl-4">
                                                    <a href="#{{ $order->code }}" class="fw-600 text-dark" onclick="show_purchase_history_details({{ $order->id }})">{{ $order->code }}</a>
                                                </td>
                                                <td>{{ date('d-m-Y', $order->date) }}</td>
                                                <td>
                                                    {{ single_price($order->grand_total) }}
                                                </td>
                                                <td>
                                                    {{ translate(ucfirst(str_replace('_', ' ', $order->orderDetails->first()->delivery_status))) }}
                                                    @if($order->delivery_viewed == 0)
                                                        <span class="ml-2" style="color:green"><strong>*</strong></span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($order->payment_status == 'paid')
                                                        <span class="badge badge-inline badge-success">{{translate('Paid')}}</span>
                                                    @else
                                                        <span class="badge badge-inline badge-danger">{{translate('Unpaid')}}</span>
                                                    @endif
                                                    @if($order->payment_status_viewed == 0)
                                                        <span class="ml-2" style="color:green"><strong>*</strong></span>
                                                    @endif
                                                </td>
                                                <td class="text-right pr-4">
                                                    @if ($order->orderDetails->first()->delivery_status == 'pending' && $order->payment_status == 'unpaid')
                                                        <a href="javascript:void(0)" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('orders.destroy', $order->id)}}" title="{{ translate('Cancel') }}">
                                                           <i class="las la-trash"></i>
                                                       </a>
                                                    @endif
                                                    <a href="javascript:void(0)" class="btn btn-soft-info btn-icon btn-circle btn-sm" onclick="show_purchase_history_details({{ $order->id }})" title="{{ translate('Order Details') }}">
                                                        <i class="las la-eye"></i>
                                                    </a>
                                                    <a class="btn btn-soft-warning btn-icon btn-circle btn-sm" href="{{ route('customer.invoice.download', $order->id) }}" title="{{ translate('Download Invoice') }}">
                                                        <i class="las la-download"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="aiz-pagination px-4 py-3">
                            {{ $orders->links() }}
                        </div>
                    </div>
                @else
                    <div class="card-body text-center py-5">
                        <i class="las la-shopping-cart text-muted mb-3" style="font-size: 52px; color: #d0d5dd !important;"></i>
                        <h5 class="fw-700 mb-1" style="color: #101828;">{{ translate('No Orders Found') }}</h5>
                        <p class="text-muted fs-13 mb-4">{{ translate("You haven't placed any orders yet") }}</p>
                        <a href="{{ route('home') }}" class="cp-btn-dark">
                            {{ translate('Start Shopping') }}
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="d-flex align-items-start">
                @include('frontend.inc.user_side_nav')
                <div class="aiz-user-panel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6">{{ translate('Purchase History') }}</h5>
                        </div>
                        @if (count($orders) > 0)
                            <div class="card-body">
                                <table class="table aiz-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>{{ translate('Code')}}</th>
                                            <th>{{ translate('Date')}}</th>
                                            <th>{{ translate('Amount')}}</th>
                                            <th>{{ translate('Delivery Status')}}</th>
                                            <th>{{ translate('Payment Status')}}</th>
                                            <th class="text-right">{{ translate('Options')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $key => $order)
                                            @if (count($order->orderDetails) > 0)
                                                <tr>
                                                    <td>
                                                        <a href="#{{ $order->code }}" onclick="show_purchase_history_details({{ $order->id }})">{{ $order->code }}</a>
                                                    </td>
                                                    <td>{{ date('d-m-Y', $order->date) }}</td>
                                                    <td>
                                                        {{ single_price($order->grand_total) }}
                                                    </td>
                                                    <td>
                                                        {{ translate(ucfirst(str_replace('_', ' ', $order->orderDetails->first()->delivery_status))) }}
                                                        @if($order->delivery_viewed == 0)
                                                            <span class="ml-2" style="color:green"><strong>*</strong></span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($order->payment_status == 'paid')
                                                            <span class="badge badge-inline badge-success">{{translate('Paid')}}</span>
                                                        @else
                                                            <span class="badge badge-inline badge-danger">{{translate('Unpaid')}}</span>
                                                        @endif
                                                        @if($order->payment_status_viewed == 0)
                                                            <span class="ml-2" style="color:green"><strong>*</strong></span>
                                                        @endif
                                                    </td>
                                                    <td class="text-right">
                                                        @if ($order->orderDetails->first()->delivery_status == 'pending' && $order->payment_status == 'unpaid')
                                                            <a href="javascript:void(0)" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('orders.destroy', $order->id)}}" title="{{ translate('Cancel') }}">
                                                               <i class="las la-trash"></i>
                                                           </a>
                                                        @endif
                                                        <a href="javascript:void(0)" class="btn btn-soft-info btn-icon btn-circle btn-sm" onclick="show_purchase_history_details({{ $order->id }})" title="{{ translate('Order Details') }}">
                                                            <i class="las la-eye"></i>
                                                        </a>
                                                        <a class="btn btn-soft-warning btn-icon btn-circle btn-sm" href="{{ route('customer.invoice.download', $order->id) }}" title="{{ translate('Download Invoice') }}">
                                                            <i class="las la-download"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="aiz-pagination">
                                    {{ $orders->links() }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@section('modal')
    @include('modals.delete_modal')

    <div class="modal fade" id="order_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div id="order-details-modal-body">

                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="payment_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div id="payment_modal_body">

                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        $('#order_details').on('hidden.bs.modal', function () {
            location.reload();
        })
    </script>

@endsection
