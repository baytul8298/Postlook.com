@extends('frontend.layouts.app')

@section('content')
    <section class="gry-bg py-5">
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8 mx-auto">
                        <div class="card">
                            <div class="text-center pt-4">
                                <h1 class="h4 fw-600">
                                    {{ translate('Verify Login OTP') }}
                                </h1>
                            </div>

                            <div class="px-4 py-3 py-lg-4">
                                <div class="alert alert-info mb-3">
                                    {{ translate('We have sent a 6-digit OTP to your email and mobile number.') }}
                                    @if(!empty($targetSummary))
                                        <div class="small mt-1 fw-600">{{ $targetSummary }}</div>
                                    @endif
                                </div>

                                @if ($errors->has('otp'))
                                    <div class="alert alert-danger" role="alert">
                                        {{ $errors->first('otp') }}
                                    </div>
                                @endif

                                <form class="form-default" role="form" action="{{ route('login.verify_otp') }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="otp" class="fs-13 fw-600">{{ translate('Enter OTP Code') }}</label>
                                        <input type="text" id="otp" name="otp" class="form-control text-center fs-18 fw-600" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="------" required autofocus>
                                    </div>

                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary btn-block fw-600">{{ translate('Verify OTP & Login') }}</button>
                                    </div>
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
    </section>
@endsection
