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
                                    {{ translate('Login to your account.')}}
                                </h1>
                            </div>

                            <div class="px-4 py-3 py-lg-4">
                                <div class="">
                                    {{-- Step 1: Login Credentials --}}
                                    <div id="login-step-1">
                                        <div id="login-general-error" class="alert alert-danger d-none" role="alert"></div>

                                        <form id="login-form" class="form-default" role="form" action="{{ route('login') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                @if (\App\Addon::where('unique_identifier', 'otp_system')->first() != null && \App\Addon::where('unique_identifier', 'otp_system')->first()->activated)
                                                    <input type="text" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" value="{{ old('email') }}" placeholder="{{ translate('Email Or Phone')}}" name="email" id="email" required>
                                                @else
                                                    <input type="email" class="form-control {{ $errors->has('email') ? ' is-invalid' : '' }}" value="{{ old('email') }}" placeholder="{{  translate('Email') }}" name="email" id="email" required>
                                                @endif
                                                @if (\App\Addon::where('unique_identifier', 'otp_system')->first() != null && \App\Addon::where('unique_identifier', 'otp_system')->first()->activated)
                                                    <span class="opacity-60">{{  translate('Use country code before number') }}</span>
                                                @endif
                                            </div>

                                            <div class="form-group">
                                                <input type="password" class="form-control {{ $errors->has('password') ? ' is-invalid' : '' }}" placeholder="{{ translate('Password')}}" name="password" id="password" required>
                                            </div>

                                            <div class="row mb-2">
                                                <div class="col-6">
                                                    <label class="aiz-checkbox">
                                                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                                        <span class=opacity-60>{{  translate('Remember Me') }}</span>
                                                        <span class="aiz-square-check"></span>
                                                    </label>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <a href="{{ route('password.request') }}" class="text-reset opacity-60 fs-14">{{ translate('Forgot password?')}}</a>
                                                </div>
                                            </div>

                                            <div class="mb-5">
                                                <button type="submit" id="login-submit-btn" class="btn btn-primary btn-block fw-600">{{  translate('Login') }}</button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Step 2: Login OTP Verification --}}
                                    <div id="login-step-2" class="d-none">
                                        <div class="alert alert-info mb-3">
                                            {{ translate('We have sent a 6-digit OTP to your email and mobile number.') }}
                                            <div class="small mt-1 fw-600" id="login-otp-target-summary"></div>
                                        </div>

                                        <div id="login-otp-error" class="alert alert-danger d-none" role="alert"></div>
                                        <div id="login-otp-success" class="alert alert-success d-none" role="alert"></div>

                                        <form id="login-otp-form" class="form-default" role="form" action="{{ route('login.verify_otp') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <label for="login-otp-input" class="fs-13 fw-600">{{ translate('Enter OTP Code') }}</label>
                                                <input type="text" id="login-otp-input" name="otp" class="form-control text-center fs-18 fw-600" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="------" required>
                                            </div>

                                            <div class="mb-3">
                                                <button type="submit" id="login-verify-otp-btn" class="btn btn-primary btn-block fw-600">{{ translate('Verify OTP & Login') }}</button>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-between align-items-center mb-4 fs-13">
                                            <button type="button" id="login-back-to-step-1" class="btn btn-link p-0 text-muted">{{ translate('Back to Login') }}</button>
                                            <button type="button" id="login-resend-otp-btn" class="btn btn-link p-0 fw-600">{{ translate('Resend OTP') }}</button>
                                        </div>
                                    </div>
                                    @if(\App\BusinessSetting::where('type', 'google_login')->first()->value == 1 || \App\BusinessSetting::where('type', 'facebook_login')->first()->value == 1 || \App\BusinessSetting::where('type', 'twitter_login')->first()->value == 1)
                                        <div class="separator mb-3">
                                            <span class="bg-white px-3 opacity-60">{{ translate('Or Login With')}}</span>
                                        </div>
                                        <ul class="list-inline social colored text-center mb-5">
                                            @if (\App\BusinessSetting::where('type', 'facebook_login')->first()->value == 1)
                                                <li class="list-inline-item">
                                                    <a href="{{ route('social.login', ['provider' => 'facebook']) }}" class="facebook">
                                                        <i class="lab la-facebook-f"></i>
                                                    </a>
                                                </li>
                                            @endif
                                            @if(\App\BusinessSetting::where('type', 'google_login')->first()->value == 1)
                                                <li class="list-inline-item">
                                                    <a href="{{ route('social.login', ['provider' => 'google']) }}" class="google">
                                                        <i class="lab la-google"></i>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (\App\BusinessSetting::where('type', 'twitter_login')->first()->value == 1)
                                                <li class="list-inline-item">
                                                    <a href="{{ route('social.login', ['provider' => 'twitter']) }}" class="twitter">
                                                        <i class="lab la-twitter"></i>
                                                    </a>
                                                </li>
                                            @endif
                                        </ul>
                                    @endif
                                </div>
                                <div class="text-center">
                                    <p class="text-muted mb-0">{{ translate('Dont have an account?')}}</p>
                                    <a href="{{ route('user.registration') }}">{{ translate('Register Now')}}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (env("DEMO_MODE") == "On")
                        <div class="bg-white p-4 mx-auto mt-4">
                            <div class="">
                                <table class="table table-responsive table-bordered mb-0">
                                    <tbody>
                                        <tr>
                                            <td>{{ translate('Seller Account')}}</td>
                                            <td><button class="btn btn-info" onclick="autoFillSeller()">{{ translate('Copy credentials') }}</button></td>
                                        </tr>
                                        <tr>
                                            <td>{{ translate('Customer Account')}}</td>
                                            <td><button class="btn btn-info" onclick="autoFillCustomer()">{{ translate('Copy credentials') }}</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script type="text/javascript">
        function autoFillSeller(){
            $('#email').val('seller@example.com');
            $('#password').val('123456');
        }
        function autoFillCustomer(){
            $('#email').val('customer@example.com');
            $('#password').val('123456');
        }

        $(document).ready(function () {
            var loginResendTimer = null;

            function startLoginResendCooldown(seconds) {
                var $btn = $('#login-resend-otp-btn');
                if (loginResendTimer) {
                    clearInterval(loginResendTimer);
                }
                var remaining = seconds;
                $btn.prop('disabled', true).text('{{ translate('Resend OTP') }} (' + remaining + 's)');
                loginResendTimer = setInterval(function () {
                    remaining--;
                    if (remaining <= 0) {
                        clearInterval(loginResendTimer);
                        $btn.prop('disabled', false).text('{{ translate('Resend OTP') }}');
                    } else {
                        $btn.text('{{ translate('Resend OTP') }} (' + remaining + 's)');
                    }
                }, 1000);
            }

            $('#login-form').on('submit', function (evt) {
                evt.preventDefault();
                $('#login-general-error').addClass('d-none').text('');

                var $btn = $('#login-submit-btn');
                var originalText = $btn.text();
                $btn.prop('disabled', true).text('{{ translate('Sending OTP...') }}');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            $('#login-otp-target-summary').text(res.target || '');
                            $('#login-otp-error').addClass('d-none').text('');
                            $('#login-otp-success').addClass('d-none').text('');
                            $('#login-otp-input').val('');
                            $('#login-step-1').addClass('d-none');
                            $('#login-step-2').removeClass('d-none');
                            $('#login-otp-input').focus();
                            startLoginResendCooldown(60);
                        }
                    },
                    error: function (xhr) {
                        var msg = '{{ translate('Invalid email or password') }}';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors) {
                                var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                                if (firstKey && xhr.responseJSON.errors[firstKey][0]) {
                                    msg = xhr.responseJSON.errors[firstKey][0];
                                }
                            } else if (xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                        }
                        $('#login-general-error').removeClass('d-none').text(msg);
                    },
                    complete: function () {
                        $btn.prop('disabled', false).text(originalText);
                    }
                });
            });

            $('#login-otp-form').on('submit', function (evt) {
                evt.preventDefault();
                $('#login-otp-error').addClass('d-none').text('');
                $('#login-otp-success').addClass('d-none').text('');

                var $btn = $('#login-verify-otp-btn');
                var originalText = $btn.text();
                $btn.prop('disabled', true).text('{{ translate('Verifying...') }}');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            $('#login-otp-success').removeClass('d-none').text(res.message || '{{ translate('Login successful.') }}');
                            window.location.href = res.redirect || '{{ route('home') }}';
                        }
                    },
                    error: function (xhr) {
                        var msg = '{{ translate('Invalid OTP. Please try again.') }}';
                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.errors && xhr.responseJSON.errors.otp) {
                                msg = xhr.responseJSON.errors.otp[0];
                            } else if (xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            if (xhr.responseJSON.expired) {
                                setTimeout(function () {
                                    $('#login-step-2').addClass('d-none');
                                    $('#login-step-1').removeClass('d-none');
                                }, 1500);
                            }
                        }
                        $('#login-otp-error').removeClass('d-none').text(msg);
                    },
                    complete: function () {
                        $btn.prop('disabled', false).text(originalText);
                    }
                });
            });

            $('#login-resend-otp-btn').on('click', function () {
                $('#login-otp-error').addClass('d-none').text('');
                $('#login-otp-success').addClass('d-none').text('');

                $.ajax({
                    url: '{{ route('login.resend_otp') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            $('#login-otp-success').removeClass('d-none').text(res.message);
                            startLoginResendCooldown(60);
                        }
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '{{ translate('Unable to resend OTP. Please try again.') }}';
                        $('#login-otp-error').removeClass('d-none').text(msg);
                    }
                });
            });

            $('#login-back-to-step-1').on('click', function () {
                $('#login-step-2').addClass('d-none');
                $('#login-step-1').removeClass('d-none');
            });

            if (typeof window.openOtpLoginModal === 'function') {
                window.openOtpLoginModal();
            }
        });
    </script>
@endsection
