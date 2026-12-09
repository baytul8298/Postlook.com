@extends('frontend.layouts.app')

@section('customer_panel', true)

@section('css')
<style>
    .cp-settings-wrap {
        max-width: 720px;
        margin: 0 auto;
    }
    .cp-settings-card-header {
        background: #f4f5f7;
        border-radius: 8px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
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
    .cp-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid #f2f4f7;
        font-size: 14px;
    }
    .cp-info-row:last-of-type {
        border-bottom: none;
    }
    .cp-status-badge {
        background: #ecfdf3;
        color: #027a48;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
    }
    .cp-status-badge.banned {
        background: #fef3f2;
        color: #b42318;
    }
</style>
@endsection

@section('content')
@php $user = Auth::user(); @endphp
<section class="cp-page-section">
    <div class="container">
        <div class="cp-settings-wrap">
            <div class="mb-4">
                <h1 class="cp-page-title">{{ translate('Account Settings') }}</h1>
                <p class="cp-page-subtitle">{{ translate('Manage your account security and preferences') }}</p>
            </div>

            <!-- Change Password Card -->
            <div class="card p-4 mb-4">
                <div class="cp-settings-card-header">
                    <div>
                        <h5 class="fw-700 mb-1" style="font-size: 16px; color: #101828;">{{ translate('Change Password') }}</h5>
                        <p class="text-muted fs-13 mb-0">{{ translate('Update your password to keep your account secure') }}</p>
                    </div>
                    <i class="las la-lock fs-22 text-muted"></i>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger fs-13">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.password.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('Current Password') }} <span class="text-danger">*</span></label>
                        <input type="password" class="cp-form-control" name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label class="cp-form-label">{{ translate('New Password') }} <span class="text-danger">*</span></label>
                        <input type="password" class="cp-form-control" name="new_password" minlength="6" required>
                        <small class="text-muted d-block mt-1">{{ translate('Must be at least 6 characters long') }}</small>
                    </div>

                    <div class="mb-4">
                        <label class="cp-form-label">{{ translate('Confirm New Password') }} <span class="text-danger">*</span></label>
                        <input type="password" class="cp-form-control" name="confirm_password" minlength="6" required>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="cp-btn-dark">
                            <i class="las la-key fs-16"></i>
                            <span>{{ translate('Update Password') }}</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account Information Card -->
            <div class="card p-4">
                <div class="cp-settings-card-header">
                    <div>
                        <h5 class="fw-700 mb-1" style="font-size: 16px; color: #101828;">{{ translate('Account Information') }}</h5>
                        <p class="text-muted fs-13 mb-0">{{ translate('View your account details') }}</p>
                    </div>
                    <i class="las la-info-circle fs-22 text-muted"></i>
                </div>

                <div class="px-1">
                    <div class="cp-info-row">
                        <span class="text-muted">{{ translate('Email Address') }}</span>
                        <span class="fw-600" style="color: #101828;">{{ $user->email }}</span>
                    </div>
                    <div class="cp-info-row">
                        <span class="text-muted">{{ translate('Phone Number') }}</span>
                        <span class="fw-600" style="color: #101828;">{{ $user->phone ?: translate('Not set') }}</span>
                    </div>
                    <div class="cp-info-row">
                        <span class="text-muted">{{ translate('Account Created') }}</span>
                        <span class="fw-600" style="color: #101828;">{{ $user->created_at ? $user->created_at->format('F d, Y') : '' }}</span>
                    </div>
                    <div class="cp-info-row">
                        <span class="text-muted">{{ translate('Account Status') }}</span>
                        @if ($user->banned == 1)
                            <span class="cp-status-badge banned">{{ translate('Banned') }}</span>
                        @else
                            <span class="cp-status-badge">{{ translate('Active') }}</span>
                        @endif
                    </div>
                </div>

                <div class="mt-3 p-3 rounded" style="background: #f4f5f7;">
                    <a href="{{ route('profile') }}" class="cp-btn-light bg-white">
                        <i class="las la-edit"></i>
                        <span>{{ translate('Edit Profile') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
