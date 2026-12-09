@extends('frontend.layouts.app')

@section('content')
    <section class="gry-bg py-4">
        <div class="profile">
            <div class="container">
                <div class="row">
                    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8 mx-auto">
                        <div class="card">
                            <div class="text-center pt-4">
                                <h1 class="h4 fw-600">
                                    {{ translate('Create an account.')}}
                                </h1>
                            </div>
                            <div class="px-4 py-3 py-lg-4">
                                <div class="">
                                    {{-- Step 1: Registration Details --}}
                                    <div id="reg-step-1">
                                        <div id="reg-general-error" class="alert alert-danger d-none" role="alert"></div>

                                        <form id="reg-form" class="form-default" role="form" action="{{ route('register.send_otp') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <input type="text" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" value="{{ old('name') }}" placeholder="{{ translate('Full Name') }}" name="name" required>
                                                <span class="invalid-feedback" role="alert" id="error-name">
                                                    @if ($errors->has('name'))
                                                        <strong>{{ $errors->first('name') }}</strong>
                                                    @endif
                                                </span>
                                            </div>

                                            <div class="form-group">
                                                <input type="tel" class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}" value="{{ old('phone') }}" placeholder="{{ translate('Mobile Number (e.g. 01xxxxxxxxx)') }}" name="phone" autocomplete="tel" required>
                                                <span class="invalid-feedback" role="alert" id="error-phone">
                                                    @if ($errors->has('phone'))
                                                        <strong>{{ $errors->first('phone') }}</strong>
                                                    @endif
                                                </span>
                                            </div>

                                            <div class="form-group">
                                                <input type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" value="{{ old('email') }}" placeholder="{{ translate('Email') }}" name="email" autocomplete="email" required>
                                                <span class="invalid-feedback" role="alert" id="error-email">
                                                    @if ($errors->has('email'))
                                                        <strong>{{ $errors->first('email') }}</strong>
                                                    @endif
                                                </span>
                                            </div>

                                            <div class="form-group">
                                                <input type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" placeholder="{{ translate('Password') }}" name="password" required>
                                                <span class="invalid-feedback" role="alert" id="error-password">
                                                    @if ($errors->has('password'))
                                                        <strong>{{ $errors->first('password') }}</strong>
                                                    @endif
                                                </span>
                                            </div>

                                            <div class="form-group">
                                                <input type="password" class="form-control" placeholder="{{ translate('Confirm Password') }}" name="password_confirmation" required>
                                            </div>

                                            @if(optional(\App\BusinessSetting::where('type', 'google_recaptcha')->first())->value == 1)
                                                <div class="form-group">
                                                    <div class="g-recaptcha" data-sitekey="{{ env('CAPTCHA_KEY') }}"></div>
                                                </div>
                                            @endif

                                            <div class="mb-3">
                                                <label class="aiz-checkbox">
                                                    <input type="checkbox" name="checkbox_example_1" required>
                                                    <span class="opacity-60">{{ translate('By signing up you agree to our terms and conditions.')}}</span>
                                                    <span class="aiz-square-check"></span>
                                                </label>
                                            </div>

                                            <div class="mb-5">
                                                <button type="submit" id="send-otp-btn" class="btn btn-primary btn-block fw-600">{{ translate('Create Account') }}</button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Step 2: OTP Verification Box --}}
                                    <div id="reg-step-2" class="d-none">
                                        <div class="alert alert-info mb-3" id="otp-sent-info">
                                            {{ translate('We have sent a 6-digit OTP to your email and mobile number.') }}
                                            <div class="small mt-1 fw-600" id="otp-target-summary"></div>
                                        </div>

                                        <div id="otp-error" class="alert alert-danger d-none" role="alert"></div>
                                        <div id="otp-success" class="alert alert-success d-none" role="alert"></div>

                                        <form id="otp-form" class="form-default" role="form" action="{{ route('register.verify_otp') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <label for="otp-input" class="fs-13 fw-600">{{ translate('Enter OTP Code') }}</label>
                                                <input type="text" id="otp-input" name="otp" class="form-control text-center fs-18 fw-600" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="------" required>
                                            </div>

                                            <div class="mb-3">
                                                <button type="submit" id="verify-otp-btn" class="btn btn-primary btn-block fw-600">{{ translate('Verify OTP & Register') }}</button>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-between align-items-center mb-4 fs-13">
                                            <button type="button" id="back-to-step-1" class="btn btn-link p-0 text-muted">{{ translate('Edit Details') }}</button>
                                            <button type="button" id="resend-otp-btn" class="btn btn-link p-0 fw-600">{{ translate('Resend OTP') }}</button>
                                        </div>
                                    </div>

                                    @if(optional(\App\BusinessSetting::where('type', 'google_login')->first())->value == 1 || optional(\App\BusinessSetting::where('type', 'facebook_login')->first())->value == 1 || optional(\App\BusinessSetting::where('type', 'twitter_login')->first())->value == 1)
                                        <div class="separator mb-3">
                                            <span class="bg-white px-3 opacity-60">{{ translate('Or Join With')}}</span>
                                        </div>
                                        <ul class="list-inline social colored text-center mb-5">
                                            @if (optional(\App\BusinessSetting::where('type', 'facebook_login')->first())->value == 1)
                                                <li class="list-inline-item">
                                                    <a href="{{ route('social.login', ['provider' => 'facebook']) }}" class="facebook">
                                                        <i class="lab la-facebook-f"></i>
                                                    </a>
                                                </li>
                                            @endif
                                            @if(optional(\App\BusinessSetting::where('type', 'google_login')->first())->value == 1)
                                                <li class="list-inline-item">
                                                    <a href="{{ route('social.login', ['provider' => 'google']) }}" class="google">
                                                        <i class="lab la-google"></i>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (optional(\App\BusinessSetting::where('type', 'twitter_login')->first())->value == 1)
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
                                    <p class="text-muted mb-0">{{ translate('Already have an account?')}}</p>
                                    <a href="{{ route('user.login') }}">{{ translate('Log In')}}</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection


@section('script')
    @if(optional(\App\BusinessSetting::where('type', 'google_recaptcha')->first())->value == 1)
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif

    <script type="text/javascript">
        $(document).ready(function () {
            var resendTimer = null;

            function clearFormErrors() {
                $('#reg-general-error').addClass('d-none').text('');
                $('#reg-form .form-control').removeClass('is-invalid');
                $('#reg-form .invalid-feedback').html('');
            }

            function startResendCooldown(seconds) {
                var $btn = $('#resend-otp-btn');
                if (resendTimer) {
                    clearInterval(resendTimer);
                }
                var remaining = seconds;
                $btn.prop('disabled', true).text('{{ translate('Resend OTP') }} (' + remaining + 's)');
                resendTimer = setInterval(function () {
                    remaining--;
                    if (remaining <= 0) {
                        clearInterval(resendTimer);
                        $btn.prop('disabled', false).text('{{ translate('Resend OTP') }}');
                    } else {
                        $btn.text('{{ translate('Resend OTP') }} (' + remaining + 's)');
                    }
                }, 1000);
            }

            $('#reg-form').on('submit', function (evt) {
                evt.preventDefault();
                clearFormErrors();

                @if(optional(\App\BusinessSetting::where('type', 'google_recaptcha')->first())->value == 1)
                if (typeof grecaptcha !== 'undefined' && grecaptcha.getResponse().length === 0) {
                    $('#reg-general-error').removeClass('d-none').text('{{ translate('Please complete the reCAPTCHA verification.') }}');
                    return false;
                }
                @endif

                var $btn = $('#send-otp-btn');
                var originalText = $btn.text();
                $btn.prop('disabled', true).text('{{ translate('Sending OTP...') }}');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            $('#otp-target-summary').text(res.email + ' | ' + res.phone);
                            $('#otp-error').addClass('d-none').text('');
                            $('#otp-success').addClass('d-none').text('');
                            $('#otp-input').val('');
                            $('#reg-step-1').addClass('d-none');
                            $('#reg-step-2').removeClass('d-none');
                            $('#otp-input').focus();
                            startResendCooldown(60);
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON) {
                            var errors = xhr.responseJSON.errors || {};
                            var hasFieldError = false;
                            $.each(errors, function (field, messages) {
                                var $input = $('#reg-form [name="' + field + '"]');
                                var $feedback = $('#error-' + field);
                                if ($input.length && $feedback.length) {
                                    $input.addClass('is-invalid');
                                    $feedback.html('<strong>' + messages[0] + '</strong>');
                                    hasFieldError = true;
                                } else {
                                    $('#reg-general-error').removeClass('d-none').text(messages[0]);
                                }
                            });
                            if (!hasFieldError && xhr.responseJSON.message && $('#reg-general-error').hasClass('d-none')) {
                                $('#reg-general-error').removeClass('d-none').text(xhr.responseJSON.message);
                            }
                        } else {
                            $('#reg-general-error').removeClass('d-none').text('{{ translate('Something went wrong. Please try again.') }}');
                        }
                    },
                    complete: function () {
                        $btn.prop('disabled', false).text(originalText);
                    }
                });
            });

            $('#otp-form').on('submit', function (evt) {
                evt.preventDefault();
                $('#otp-error').addClass('d-none').text('');
                $('#otp-success').addClass('d-none').text('');

                var $btn = $('#verify-otp-btn');
                var originalText = $btn.text();
                $btn.prop('disabled', true).text('{{ translate('Verifying...') }}');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            $('#otp-success').removeClass('d-none').text(res.message || '{{ translate('Registration successful.') }}');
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
                        }
                        $('#otp-error').removeClass('d-none').text(msg);
                    },
                    complete: function () {
                        $btn.prop('disabled', false).text(originalText);
                    }
                });
            });

            $('#resend-otp-btn').on('click', function () {
                $('#otp-error').addClass('d-none').text('');
                $('#otp-success').addClass('d-none').text('');

                $.ajax({
                    url: '{{ route('register.resend_otp') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            $('#otp-success').removeClass('d-none').text(res.message);
                            startResendCooldown(60);
                        }
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : '{{ translate('Unable to resend OTP. Please try again.') }}';
                        $('#otp-error').removeClass('d-none').text(msg);
                    }
                });
            });

            $('#back-to-step-1').on('click', function () {
                $('#reg-step-2').addClass('d-none');
                $('#reg-step-1').removeClass('d-none');
            });
        });
    </script>
@endsection
