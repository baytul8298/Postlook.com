@extends('frontend.layouts.app')

@section('customer_panel', true)

@section('css')
<style>
    .cp-quick-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 10px;
        padding: 15px 16px;
        color: #101828;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        transition: all 0.15s ease;
    }
    .cp-quick-action-btn:hover {
        border-color: #d0d5dd;
        background: #f9fafb;
        color: #101828;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(16, 24, 40, 0.06);
    }
    .cp-quick-action-btn i {
        font-size: 18px;
        color: #1f242d;
    }
    .cp-empty-state {
        padding: 56px 20px;
        text-align: center;
    }
    .cp-empty-state-icon {
        font-size: 52px;
        color: #d0d5dd;
        margin-bottom: 12px;
        display: inline-block;
    }
</style>
@endsection

@section('content')
<section class="cp-page-section">
    <div class="container">
        <!-- Welcome Header -->
        <div class="mb-4">
            <h1 class="cp-page-title">{{ translate('Welcome back') }}, {{ Auth::user()->name }}</h1>
            <p class="cp-page-subtitle">{{ translate('Manage your orders, account, and preferences') }}</p>
        </div>

        <!-- 3 Summary Cards -->
        <div class="row gutters-10 mb-2">
            <div class="col-md-4">
                <div class="bg-grad-1 text-white rounded-lg mb-4 overflow-hidden">
                    <div class="px-3 pt-3">
                        @if(Session::has('cart'))
                            <div class="h3 fw-700">{{ count(Session::get('cart'))}} {{ translate('Product(s)') }}</div>
                        @else
                            <div class="h3 fw-700">0 {{ translate('Product') }}</div>
                        @endif
                        <div class="opacity-50">{{ translate('in your cart') }}</div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                        <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,192L30,208C60,224,120,256,180,245.3C240,235,300,181,360,144C420,107,480,85,540,96C600,107,660,149,720,154.7C780,160,840,128,900,117.3C960,107,1020,117,1080,112C1140,107,1200,85,1260,74.7C1320,64,1380,64,1410,64L1440,64L1440,320L1410,320C1380,320,1320,320,1260,320C1200,320,1140,320,1080,320C1020,320,960,320,900,320C840,320,780,320,720,320C660,320,600,320,540,320C480,320,420,320,360,320C300,320,240,320,180,320C120,320,60,320,30,320L0,320Z"></path>
                    </svg>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-grad-2 text-white rounded-lg mb-4 overflow-hidden">
                    <div class="px-3 pt-3">
                        <div class="h3 fw-700">{{ count(Auth::user()->wishlists)}} {{ translate('Product(s)') }}</div>
                        <div class="opacity-50">{{ translate('in your wishlist') }}</div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                        <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                    </svg>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-grad-3 text-white rounded-lg mb-4 overflow-hidden">
                    <div class="px-3 pt-3">
                        @php
                            $all_orders = \App\Order::where('user_id', Auth::user()->id)->get();
                            $total_ordered_products = 0;
                            foreach ($all_orders as $order) {
                                $total_ordered_products += count($order->orderDetails);
                            }
                        @endphp
                        <div class="h3 fw-700">{{ $total_ordered_products }} {{ translate('Product(s)') }}</div>
                        <div class="opacity-50">{{ translate('you ordered') }}</div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                        <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,192L26.7,192C53.3,192,107,192,160,202.7C213.3,213,267,235,320,218.7C373.3,203,427,149,480,117.3C533.3,85,587,75,640,90.7C693.3,107,747,149,800,149.3C853.3,149,907,107,960,112C1013.3,117,1067,171,1120,202.7C1173.3,235,1227,245,1280,213.3C1333.3,181,1387,107,1413,69.3L1440,32L1440,320L1413.3,320C1386.7,320,1333,320,1280,320C1226.7,320,1173,320,1120,320C1066.7,320,1013,320,960,320C906.7,320,853,320,800,320C746.7,320,693,320,640,320C586.7,320,533,320,480,320C426.7,320,373,320,320,320C266.7,320,213,320,160,320C106.7,320,53,320,27,320L0,320Z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- 4 Action Buttons -->
        <div class="row gutters-10 mb-4">
            <div class="col-6 col-md-3 mb-2 mb-md-0">
                <a href="{{ route('profile') }}" class="cp-quick-action-btn">
                    <i class="las la-user"></i>
                    <span>{{ translate('Edit Profile') }}</span>
                </a>
            </div>
            <div class="col-6 col-md-3 mb-2 mb-md-0">
                <a href="{{ route('addresses.index') }}" class="cp-quick-action-btn">
                    <i class="las la-map-marker"></i>
                    <span>{{ translate('Manage Addresses') }}</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('customer.settings') }}" class="cp-quick-action-btn">
                    <i class="las la-cog"></i>
                    <span>{{ translate('Settings') }}</span>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('purchase_history.index') }}" class="cp-quick-action-btn">
                    <i class="las la-truck"></i>
                    <span>{{ translate('Track Order') }}</span>
                </a>
            </div>
        </div>

        <!-- Recent Orders (Last 15 Days) -->
        @php
            $recent_orders = \App\Order::where('user_id', Auth::user()->id)
                ->where('created_at', '>=', \Carbon\Carbon::now()->subDays(15))
                ->orderBy('code', 'desc')
                ->get();
        @endphp
        <div class="card">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between" style="border-color: #eaecf0 !important;">
                <h5 class="mb-0 fw-700" style="font-size: 17px; color: #101828;">{{ translate('Recent Orders') }}</h5>
                <a href="{{ route('purchase_history.index') }}" class="text-dark fw-600 fs-13 text-decoration-none d-inline-flex align-items-center" style="gap: 4px;">
                    <span>{{ translate('View All') }}</span>
                    <i class="las la-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @if(count($recent_orders) > 0)
                    <div class="table-responsive">
                        <table class="table aiz-table mb-0">
                            <thead>
                                <tr>
                                    <th class="pl-4">{{ translate('Code') }}</th>
                                    <th>{{ translate('Date') }}</th>
                                    <th>{{ translate('Amount') }}</th>
                                    <th>{{ translate('Delivery Status') }}</th>
                                    <th>{{ translate('Payment Status') }}</th>
                                    <th class="text-right pr-4">{{ translate('Options') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_orders as $order)
                                    @if(count($order->orderDetails) > 0)
                                        <tr>
                                            <td class="pl-4">
                                                <a href="javascript:void(0)" onclick="show_purchase_history_details({{ $order->id }})" class="fw-600 text-dark">
                                                    {{ $order->code }}
                                                </a>
                                            </td>
                                            <td>{{ date('d-m-Y', $order->date) }}</td>
                                            <td>{{ single_price($order->grand_total) }}</td>
                                            <td>
                                                {{ translate(ucfirst(str_replace('_', ' ', $order->orderDetails->first()->delivery_status))) }}
                                            </td>
                                            <td>
                                                @if ($order->payment_status == 'paid')
                                                    <span class="badge badge-inline badge-success">{{ translate('Paid') }}</span>
                                                @else
                                                    <span class="badge badge-inline badge-danger">{{ translate('Unpaid') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-right pr-4">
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
                @else
                    <div class="cp-empty-state">
                        <i class="las la-shopping-cart cp-empty-state-icon"></i>
                        <h5 class="fw-700 mb-1" style="color: #101828;">{{ translate('No Orders Yet') }}</h5>
                        <p class="text-muted fs-13 mb-4">{{ translate('Start shopping to see your orders here') }}</p>
                        <a href="{{ route('home') }}" class="cp-btn-dark">
                            {{ translate('Start Shopping') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@section('modal')
    <div class="modal fade" id="order_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div id="order-details-modal-body"></div>
            </div>
        </div>
    </div>
@endsection
