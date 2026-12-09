@extends('frontend.layouts.app')

@section('customer_panel', true)

@section('css')
<style>
    .cp-address-card {
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .cp-form-label {
        font-size: 13px;
        font-weight: 600;
        color: #344054;
        margin-bottom: 6px;
        display: block;
    }
    .cp-form-control {
        height: 42px;
        border: 1px solid #d0d5dd !important;
        border-radius: 8px !important;
        padding: 8px 14px !important;
        font-size: 14px !important;
        color: #101828;
        margin: 0 !important;
        width: 100%;
    }
</style>
@endsection

@section('content')
<section class="cp-page-section">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap: 12px;">
            <div>
                <h1 class="cp-page-title mb-0">{{ translate('My Addresses') }}</h1>
            </div>
            <button type="button" class="cp-btn-dark" onclick="add_new_address()">
                <i class="las la-plus fs-16"></i>
                <span>{{ translate('Add New Address') }}</span>
            </button>
        </div>

        <div class="row">
            @forelse (Auth::user()->addresses as $address)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="cp-address-card">
                        <div>
                            <div class="d-flex align-items-start justify-content-between mb-2">
                                <h6 class="fw-700 mb-0" style="font-size: 16px; color: #101828;">{{ Auth::user()->name }}</h6>
                                @if ($address->set_default)
                                    <span class="badge badge-inline badge-success">{{ translate('Default') }}</span>
                                @endif
                            </div>
                            <p class="text-muted fs-13 mb-3">
                                <i class="las la-phone mr-1"></i>{{ $address->phone }}
                            </p>
                            <p class="fs-13 mb-4" style="color: #475467; line-height: 1.6;">
                                {{ $address->address }}, {{ $address->city }}@if($address->postal_code), {{ $address->postal_code }}@endif, {{ $address->country }}
                            </p>
                        </div>

                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                            @if (!$address->set_default)
                                <a href="{{ route('addresses.set_default', $address->id) }}" class="cp-btn-light">
                                    <i class="las la-star"></i>
                                    <span>{{ translate('Set Default') }}</span>
                                </a>
                            @else
                                <span class="cp-btn-light" style="opacity: 0.65; cursor: default;">
                                    <i class="las la-star text-warning"></i>
                                    <span>{{ translate('Default') }}</span>
                                </span>
                            @endif

                            <button type="button"
                                    class="cp-btn-light"
                                    onclick="edit_address(this)"
                                    data-id="{{ $address->id }}"
                                    data-address="{{ $address->address }}"
                                    data-country="{{ $address->country }}"
                                    data-city="{{ $address->city }}"
                                    data-postal_code="{{ $address->postal_code }}"
                                    data-phone="{{ $address->phone }}">
                                <i class="las la-edit"></i>
                                <span>{{ translate('Edit') }}</span>
                            </button>

                            <a href="{{ route('addresses.destroy.legacy.1', $address->id) }}"
                               class="cp-btn-light"
                               onclick="return confirm('{{ translate('Are you sure you want to delete this address?') }}')">
                                <i class="las la-trash"></i>
                                <span>{{ translate('Delete') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card p-5 text-center">
                        <i class="las la-map-marker-alt text-muted mb-2" style="font-size: 46px;"></i>
                        <h5 class="fw-700 mb-1">{{ translate('No Addresses Found') }}</h5>
                        <p class="text-muted fs-13 mb-3">{{ translate('Add a shipping address for faster checkout.') }}</p>
                        <div>
                            <button type="button" class="cp-btn-dark" onclick="add_new_address()">
                                <i class="las la-plus"></i>
                                <span>{{ translate('Add New Address') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@section('modal')
<!-- Add New Address Modal -->
<div class="modal fade" id="new-address-modal" tabindex="-1" role="dialog" aria-labelledby="newAddressLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header border-bottom" style="border-color: #eaecf0 !important;">
                <h5 class="modal-title fw-700" id="newAddressLabel">{{ translate('New Address') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('addresses.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('Address') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="2" name="address" placeholder="{{ translate('Your Address') }}" required style="border-radius: 8px; border-color: #d0d5dd;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('Country') }} <span class="text-danger">*</span></label>
                        <select class="form-control aiz-selectpicker" data-live-search="true" data-placeholder="{{ translate('Select your country') }}" name="country" required>
                            @foreach (\App\Country::where('status', 1)->get() as $country)
                                <option value="{{ $country->name }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('City') }} <span class="text-danger">*</span></label>
                        <input type="text" class="cp-form-control" name="city" placeholder="{{ translate('Your City') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('Postal code') }} <span class="text-danger">*</span></label>
                        <input type="text" class="cp-form-control" name="postal_code" placeholder="{{ translate('Your Postal Code') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="cp-form-label">{{ translate('Phone') }} <span class="text-danger">*</span></label>
                        <input type="text" class="cp-form-control" name="phone" placeholder="{{ translate('Your phone number') }}" required>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: #eaecf0 !important;">
                    <button type="button" class="cp-btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                    <button type="submit" class="cp-btn-dark">{{ translate('Save Address') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Address Modal -->
<div class="modal fade" id="edit-address-modal" tabindex="-1" role="dialog" aria-labelledby="editAddressLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header border-bottom" style="border-color: #eaecf0 !important;">
                <h5 class="modal-title fw-700" id="editAddressLabel">{{ translate('Edit Address') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="edit-address-form" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('Address') }} <span class="text-danger">*</span></label>
                        <textarea id="edit_address" class="form-control" rows="2" name="address" placeholder="{{ translate('Your Address') }}" required style="border-radius: 8px; border-color: #d0d5dd;"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('Country') }} <span class="text-danger">*</span></label>
                        <select id="edit_country" class="form-control aiz-selectpicker" data-live-search="true" name="country" required>
                            @foreach (\App\Country::where('status', 1)->get() as $country)
                                <option value="{{ $country->name }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('City') }} <span class="text-danger">*</span></label>
                        <input id="edit_city" type="text" class="cp-form-control" name="city" placeholder="{{ translate('Your City') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('Postal code') }} <span class="text-danger">*</span></label>
                        <input id="edit_postal_code" type="text" class="cp-form-control" name="postal_code" placeholder="{{ translate('Your Postal Code') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="cp-form-label">{{ translate('Phone') }} <span class="text-danger">*</span></label>
                        <input id="edit_phone" type="text" class="cp-form-control" name="phone" placeholder="{{ translate('Your phone number') }}" required>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: #eaecf0 !important;">
                    <button type="button" class="cp-btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                    <button type="submit" class="cp-btn-dark">{{ translate('Update Address') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script type="text/javascript">
    function add_new_address() {
        $('#new-address-modal').modal('show');
    }

    function edit_address(btn) {
        var id = $(btn).data('id');
        var url = "{{ url('addresses') }}/" + id;
        $('#edit-address-form').attr('action', url);
        $('#edit_address').val($(btn).data('address'));
        $('#edit_country').val($(btn).data('country'));
        if ($('#edit_country').hasClass('aiz-selectpicker')) {
            $('#edit_country').selectpicker('refresh');
        }
        $('#edit_city').val($(btn).data('city'));
        $('#edit_postal_code').val($(btn).data('postal_code'));
        $('#edit_phone').val($(btn).data('phone'));
        $('#edit-address-modal').modal('show');
    }
</script>
@endsection
