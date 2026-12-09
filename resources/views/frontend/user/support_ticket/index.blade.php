@extends('frontend.layouts.app')

@section('customer_panel', true)

@section('css')
<style>
    .st-card {
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.04);
        overflow: hidden;
    }
    .st-stat-card {
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 12px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.03);
    }
    .st-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .st-create-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #141414;
        color: #ffffff !important;
        border: 1px solid #141414;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        margin: 0 !important;
        transition: background 0.15s ease, transform 0.15s ease;
    }
    .st-create-btn:hover {
        background: #2b2b2b;
        transform: translateY(-1px);
    }
    .st-table thead th {
        background: #f9fafb;
        color: #475467;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-top: none !important;
        border-bottom: 1px solid #eaecf0 !important;
        padding: 12px 16px;
    }
    .st-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-top: 1px solid #f2f4f7;
        font-size: 13px;
        color: #101828;
    }
    .st-table tbody tr:hover {
        background: #fcfcfd;
    }
    .st-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
    .st-status-pending {
        background: #fef3f2;
        color: #b42318;
    }
    .st-status-open {
        background: #eff8ff;
        color: #175cd3;
    }
    .st-status-solved {
        background: #ecfdf3;
        color: #027a48;
    }
    .st-empty-state {
        padding: 56px 20px;
        text-align: center;
    }
    .st-empty-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #f2f4f7;
        color: #667085;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 14px;
    }
</style>
@endsection

@section('content')
@php
    $totalTickets = \App\Ticket::where('user_id', Auth::id())->count();
    $activeTickets = \App\Ticket::where('user_id', Auth::id())->whereIn('status', ['pending', 'open'])->count();
    $solvedTickets = \App\Ticket::where('user_id', Auth::id())->where('status', 'solved')->count();
@endphp

<section class="cp-page-section py-4 py-md-5">
    <div class="container">
        <div class="d-flex align-items-start">
            @if(Auth::user()->user_type != 'customer') @include('frontend.inc.user_side_nav') @endif
            <div class="aiz-user-panel w-100">
                <!-- Page Header -->
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-4" style="gap: 12px;">
                    <div>
                        <h1 class="cp-page-title mb-1">{{ translate('Support Ticket') }}</h1>
                        <p class="cp-page-subtitle mb-0">{{ translate('Create a support ticket or track your existing inquiries') }}</p>
                    </div>
                    <button type="button" class="st-create-btn" data-toggle="modal" data-target="#ticket_modal">
                        <i class="las la-plus fs-16"></i>
                        <span>{{ translate('Create a Ticket') }}</span>
                    </button>
                </div>

                <!-- Summary Stats -->
                <div class="row gutters-10 mb-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="st-stat-card">
                            <div class="st-stat-icon" style="background: #f2f4f7; color: #344054;">
                                <i class="las la-ticket-alt"></i>
                            </div>
                            <div>
                                <div class="fs-12 text-muted fw-500">{{ translate('Total Tickets') }}</div>
                                <div class="fs-20 fw-700 text-dark">{{ $totalTickets }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="st-stat-card">
                            <div class="st-stat-icon" style="background: #eff8ff; color: #175cd3;">
                                <i class="las la-clock"></i>
                            </div>
                            <div>
                                <div class="fs-12 text-muted fw-500">{{ translate('Open / Pending') }}</div>
                                <div class="fs-20 fw-700 text-dark">{{ $activeTickets }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="st-stat-card">
                            <div class="st-stat-icon" style="background: #ecfdf3; color: #027a48;">
                                <i class="las la-check-circle"></i>
                            </div>
                            <div>
                                <div class="fs-12 text-muted fw-500">{{ translate('Solved') }}</div>
                                <div class="fs-20 fw-700 text-dark">{{ $solvedTickets }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tickets Table Card -->
                <div class="st-card">
                    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="border-color: #eaecf0 !important;">
                        <h5 class="mb-0 fs-16 fw-600 text-dark">{{ translate('Tickets') }}</h5>
                        <span class="fs-12 text-muted">{{ $tickets->total() }} {{ translate('total') }}</span>
                    </div>

                    @if($tickets->count() > 0)
                        <div class="table-responsive">
                            <table class="table st-table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ translate('Ticket ID') }}</th>
                                        <th>{{ translate('Sending Date') }}</th>
                                        <th>{{ translate('Subject') }}</th>
                                        <th>{{ translate('Status') }}</th>
                                        <th class="text-right">{{ translate('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tickets as $key => $ticket)
                                        <tr>
                                            <td class="fw-600">#{{ $ticket->code }}</td>
                                            <td class="text-muted">{{ $ticket->created_at }}</td>
                                            <td class="fw-500">{{ $ticket->subject }}</td>
                                            <td>
                                                @if ($ticket->status == 'pending')
                                                    <span class="st-status-pill st-status-pending">{{ translate('Pending') }}</span>
                                                @elseif ($ticket->status == 'open')
                                                    <span class="st-status-pill st-status-open">{{ translate('Open') }}</span>
                                                @else
                                                    <span class="st-status-pill st-status-solved">{{ translate('Solved') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('support_ticket.show', encrypt($ticket->id)) }}" class="btn btn-sm btn-light border fs-12 fw-600 px-3">
                                                    {{ translate('View Details') }}
                                                    <i class="la la-angle-right ml-1"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($tickets->hasPages())
                            <div class="aiz-pagination px-4 py-3 border-top" style="border-color: #eaecf0 !important;">
                                {{ $tickets->links() }}
                            </div>
                        @endif
                    @else
                        <div class="st-empty-state">
                            <div class="st-empty-icon">
                                <i class="las la-headset"></i>
                            </div>
                            <h6 class="fs-15 fw-600 text-dark mb-1">{{ translate('No support tickets yet') }}</h6>
                            <p class="fs-13 text-muted mb-3">{{ translate('Have a question or issue? Open a ticket and our team will get back to you.') }}</p>
                            <button type="button" class="st-create-btn" data-toggle="modal" data-target="#ticket_modal">
                                <i class="las la-plus fs-16"></i>
                                <span>{{ translate('Create a Ticket') }}</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('modal')
<div class="modal fade" id="ticket_modal" tabindex="-1" role="dialog" aria-labelledby="ticketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header px-4 py-3 border-bottom" style="border-color: #eaecf0 !important;">
                <h5 class="modal-title fs-16 fw-700 text-dark mb-0" id="ticketModalLabel">{{ translate('Create a Ticket') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"></span>
                </button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('support_ticket.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="fs-13 fw-600 text-dark mb-1">{{ translate('Subject') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="{{ translate('Enter ticket subject') }}" name="subject" required style="margin: 0;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="fs-13 fw-600 text-dark mb-1">{{ translate('Provide a detailed description') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="4" name="details" placeholder="{{ translate('Describe your issue in detail...') }}" required style="margin: 0;"></textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label class="fs-13 fw-600 text-dark mb-1">{{ translate('Photo') }}</label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                            </div>
                            <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                            <input type="hidden" name="attachments" class="selected-files">
                        </div>
                        <div class="file-preview box sm"></div>
                    </div>

                    <div class="d-flex justify-content-end" style="gap: 10px;">
                        <button type="button" class="btn btn-light border px-4 fw-600" data-dismiss="modal" style="margin: 0;">{{ translate('Cancel') }}</button>
                        <button type="submit" class="btn btn-dark px-4 fw-600" style="margin: 0;">{{ translate('Send Ticket') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
