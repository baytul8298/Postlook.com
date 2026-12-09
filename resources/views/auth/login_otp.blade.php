@extends('backend.layouts.blank')

@section('content')
<div class="h-100 bg-cover bg-center py-5 d-flex align-items-center" style="background-image: url({{ uploaded_asset(get_setting('admin_login_background')) }})">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-xl-4 mx-auto">
                <div class="card text-left">
                    <div class="card-body">
                        <div class="mb-4 text-center">
                            <img src="{{ uploaded_asset(get_setting('system_logo_black')) }}" class="mw-100 mb-3" height="40">
                            <h1 class="h4 text-primary mb-1">{{ translate('Verify Login OTP') }}</h1>
                            <p class="text-muted fs-13 mb-0">{{ translate('Enter the 6-digit OTP sent to your email and mobile number.') }}</p>
                            @if(!empty($targetSummary))
                                <div class="small mt-1 fw-600 text-dark">{{ $targetSummary }}</div>
                            @endif
                        </div>

                        @if ($errors->has('otp'))
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first('otp') }}
                            </div>
                        @endif

                        <form class="pad-hor" method="POST" role="form" action="{{ route('login.verify_otp') }}">
                            @csrf
                            <div class="form-group">
                                <input id="otp" type="text" class="form-control text-center fs-18 fw-600{{ $errors->has('otp') ? ' is-invalid' : '' }}" name="otp" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="------" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg btn-block mb-3">
                                {{ translate('Verify OTP & Login') }}
                            </button>
                        </form>

                        <div class="d-flex justify-content-between align-items-center fs-13">
                            <form action="{{ route('login.cancel_otp') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 text-muted">{{ translate('Back to Login') }}</button>
                            </form>

                            <form action="{{ route('login.resend_otp') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 fw-600">{{ translate('Resend OTP') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
