@extends('frontend.layouts.app')

@section('customer_panel', true)

@section('css')
<style>
    .cp-profile-avatar-lg {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        background: #0d1117;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 700;
        margin: 0 auto 16px;
        overflow: hidden;
    }
    .cp-profile-avatar-lg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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
    .cp-form-control:focus {
        border-color: #1f242d !important;
        box-shadow: 0 0 0 3px rgba(31, 36, 45, 0.08) !important;
    }
    .cp-phone-box {
        border: 1px solid #eaecf0;
        border-radius: 10px;
        padding: 14px 16px;
        background: #ffffff;
    }
</style>
@endsection

@section('content')
@php
    $user = Auth::user();
    $words = preg_split('/\s+/', trim($user->name));
    $initials = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $initials .= strtoupper(substr($w, 0, 1));
    }
    if (strlen($initials) < 2 && strlen($user->name) >= 2) {
        $initials = strtoupper(substr($user->name, 0, 2));
    }
@endphp

<section class="cp-page-section">
    <div class="container">
        <div class="mb-4">
            <h1 class="cp-page-title">{{ translate('My Profile') }}</h1>
            <p class="cp-page-subtitle">{{ translate('Manage your personal information') }}</p>
        </div>

        <div class="row">
            <!-- Left Summary Card -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="card p-4 text-center">
                    <div class="cp-profile-avatar-lg">
                        @if ($user->avatar_original != null)
                            <img src="{{ uploaded_asset($user->avatar_original) }}" alt="{{ $user->name }}">
                        @else
                            {{ $initials }}
                        @endif
                    </div>
                    <h4 class="fw-700 mb-1" style="font-size: 18px; color: #101828;">{{ $user->name }}</h4>
                    <p class="text-muted fs-13 mb-1">{{ $user->email }}</p>
                    @if($user->phone)
                        <p class="text-muted fs-13 mb-0">
                            <i class="las la-phone mr-1"></i>{{ $user->phone }}
                        </p>
                    @endif
                    <hr class="my-4" style="border-color: #eaecf0;">
                    <div class="text-muted fs-12">
                        {{ translate('Member since') }} {{ $user->created_at ? $user->created_at->format('F Y') : '' }}
                    </div>
                </div>
            </div>

            <!-- Right Personal Information & Phone Card -->
            <div class="col-lg-8">
                <div class="card p-4">
                    <h5 class="fw-700 pb-3 mb-4 border-bottom" style="font-size: 16px; color: #101828; border-color: #eaecf0 !important;">
                        {{ translate('Personal Information') }}
                    </h5>

                    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="cp-form-label">{{ translate('Full Name') }} <span class="text-danger">*</span></label>
                            <input type="text" class="cp-form-control" name="name" value="{{ $user->name }}" placeholder="{{ translate('Full Name') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="cp-form-label">{{ translate('Email Address') }} <span class="text-danger">*</span></label>
                            <input type="email" class="cp-form-control" name="email" value="{{ $user->email }}" placeholder="{{ translate('Email Address') }}" required>
                        </div>

                        <div class="border-top pt-3 mb-4 text-right" style="border-color: #eaecf0 !important;">
                            <button type="submit" class="cp-btn-dark">
                                <i class="las la-save fs-16"></i>
                                <span>{{ translate('Save Changes') }}</span>
                            </button>
                        </div>
                    </form>

                    <!-- Phone Number Section -->
                    <h5 class="fw-700 pb-3 mb-3 border-bottom" style="font-size: 16px; color: #101828; border-color: #eaecf0 !important;">
                        {{ translate('Phone Number') }}
                    </h5>
                    <p class="text-muted fs-13 mb-3">
                        {{ translate('Changing your phone number requires OTP verification for security.') }}
                    </p>
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between" style="gap: 12px;">
                        <div class="cp-phone-box flex-grow-1">
                            <div class="text-muted fs-12 mb-1">{{ translate('Current Phone') }}</div>
                            <div class="fw-700 fs-15" style="color: #101828;">{{ $user->phone ?: translate('Not set') }}</div>
                        </div>
                        <button type="button" class="cp-btn-light px-3 py-2" data-toggle="modal" data-target="#change-phone-modal">
                            <i class="las la-edit fs-16"></i>
                            <span>{{ translate('Change Phone') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('modal')
<div class="modal fade" id="change-phone-modal" tabindex="-1" role="dialog" aria-labelledby="changePhoneModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 12px;">
            <div class="modal-header border-bottom" style="border-color: #eaecf0 !important;">
                <h5 class="modal-title fw-700" id="changePhoneModalLabel">{{ translate('Change Phone Number') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('customer.phone.update') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('New Phone Number') }} <span class="text-danger">*</span></label>
                        <input type="text" class="cp-form-control" name="phone" value="{{ Auth::user()->phone }}" placeholder="{{ translate('Enter phone number') }}" required>
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: #eaecf0 !important;">
                    <button type="button" class="cp-btn-light" data-dismiss="modal">{{ translate('Cancel') }}</button>
                    <button type="submit" class="cp-btn-dark">{{ translate('Update Phone') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
