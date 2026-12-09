<style>
    .otp-auth-modal .modal-dialog {
        max-width: 480px;
    }
    .otp-auth-modal .modal-content {
        border: 0;
        border-radius: 10px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.16);
    }
    .otp-auth-modal .otp-modal-body {
        padding: 36px 40px 42px;
        position: relative;
    }
    @media (max-width: 575.98px) {
        .otp-auth-modal .otp-modal-body {
            padding: 30px 22px 32px;
        }
    }
    .otp-auth-close {
        position: absolute;
        top: 14px;
        right: 16px;
        background: transparent;
        border: 0;
        font-size: 24px;
        line-height: 1;
        color: #8c8c8c;
        cursor: pointer;
        padding: 4px 6px;
        transition: color 0.15s ease;
    }
    .otp-auth-close:hover {
        color: #111;
    }
    .otp-auth-title {
        font-size: 16px;
        line-height: 1.55;
        font-weight: 500;
        color: #555;
        text-align: center;
        margin-bottom: 26px;
        padding: 0 10px;
    }
    .otp-auth-tabs {
        display: flex;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 22px;
    }
    .otp-auth-tab {
        flex: 1 1 50%;
        text-align: center;
        padding: 10px 8px;
        font-size: 14px;
        font-weight: 500;
        color: #777;
        background: transparent;
        border: 0;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        cursor: pointer;
        transition: color 0.15s ease, border-color 0.15s ease;
    }
    .otp-auth-tab.active {
        color: #222;
        border-bottom-color: #222;
        font-weight: 600;
    }
    .otp-phone-group {
        display: flex;
        align-items: stretch;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        overflow: hidden;
        background: #fff;
        transition: border-color 0.15s ease;
    }
    .otp-phone-group:focus-within {
        border-color: #333;
    }
    .otp-phone-prefix {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 14px;
        background: #d1d5db;
        color: #4b5563;
        font-size: 14px;
        font-weight: 500;
        user-select: none;
    }
    .otp-phone-input,
    .otp-email-input {
        width: 100%;
        height: 44px;
        border: 0;
        outline: none;
        padding: 10px 14px;
        font-size: 14px;
        color: #222;
        background: #fff;
    }
    .otp-email-input {
        border: 1px solid #d1d5db;
        border-radius: 5px;
        transition: border-color 0.15s ease;
    }
    .otp-email-input:focus {
        border-color: #333;
    }
    .otp-submit-btn {
        width: 100%;
        height: 44px;
        border: 0;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 600;
        background: #e5e7eb;
        color: #fff;
        cursor: not-allowed;
        transition: background-color 0.18s ease, opacity 0.18s ease;
        margin-top: 18px;
    }
    .otp-submit-btn.is-ready {
        background: #1f2937;
        color: #fff;
        cursor: pointer;
    }
    .otp-submit-btn.is-ready:hover {
        background: #111827;
    }
    .otp-code-input {
        width: 100%;
        height: 48px;
        border: 1px solid #d1d5db;
        border-radius: 5px;
        text-align: center;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 8px;
        color: #111;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .otp-code-input:focus {
        border-color: #222;
    }
</style>

{{-- Step 1: Mobile / Email Login & Sign Up Modal --}}
<div class="modal fade otp-auth-modal" id="otpLoginModal" tabindex="-1" role="dialog" aria-labelledby="otpLoginModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="otp-modal-body">
                <button type="button" class="otp-auth-close" data-dismiss="modal" aria-label="{{ translate('Close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>

                <h5 class="otp-auth-title" id="otpLoginModalTitle">
                    {{ translate('আপনার মোবাইল নাম্বার অথবা ইমেইল দিয়ে সাইন ইন অথবা সাইন আপ করুন') }}
                </h5>

                <div class="otp-auth-tabs" role="tablist">
                    <button type="button" class="otp-auth-tab active" data-otp-tab="phone" role="tab" aria-selected="true">
                        {{ translate('মোবাইল নাম্বার') }}
                    </button>
                    <button type="button" class="otp-auth-tab" data-otp-tab="email" role="tab" aria-selected="false">
                        {{ translate('ইমেইল') }}
                    </button>
                </div>

                <div id="otp-login-error" class="alert alert-danger py-2 px-3 fs-13 d-none" role="alert"></div>

                <form id="otp-login-send-form" novalidate>
                    @csrf
                    <input type="hidden" name="channel" id="otp-login-channel" value="phone">

                    <div id="otp-phone-field-wrap">
                        <div class="otp-phone-group">
                            <span class="otp-phone-prefix">+88</span>
                            <input type="tel"
                                   id="otp-login-phone"
                                   name="phone"
                                   class="otp-phone-input"
                                   placeholder="01*********"
                                   inputmode="numeric"
                                   maxlength="11"
                                   autocomplete="tel-national">
                        </div>
                    </div>

                    <div id="otp-email-field-wrap" class="d-none">
                        <input type="email"
                               id="otp-login-email"
                               name="email"
                               class="otp-email-input"
                               placeholder="example@email.com"
                               autocomplete="email">
                    </div>

                    <button type="submit" id="otp-login-submit-btn" class="otp-submit-btn" disabled>
                        {{ translate('সাইন আপ / সাইন ইন') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Step 2: OTP Verification Modal --}}
<div class="modal fade otp-auth-modal" id="otpVerifyModal" tabindex="-1" role="dialog" aria-labelledby="otpVerifyModalTitle" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="otp-modal-body">
                <button type="button" class="otp-auth-close" data-dismiss="modal" aria-label="{{ translate('Close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>

                <h5 class="otp-auth-title mb-2" id="otpVerifyModalTitle">
                    {{ translate('OTP যাচাই করুন') }}
                </h5>
                <p class="text-center text-muted fs-13 mb-3">
                    {{ translate('আপনার ইনবক্সে পাঠানো ৬ ডিজিটের OTP কোডটি লিখুন (মেয়াদ ২ মিনিট)') }}
                    <span class="d-block fw-600 text-dark mt-1" id="otp-verify-target"></span>
                </p>

                <div id="otp-verify-error" class="alert alert-danger py-2 px-3 fs-13 d-none" role="alert"></div>
                <div id="otp-verify-success" class="alert alert-success py-2 px-3 fs-13 d-none" role="alert"></div>

                <form id="otp-login-verify-form" novalidate>
                    @csrf
                    <div class="mb-2">
                        <input type="text"
                               id="otp-verify-code"
                               name="otp"
                               class="otp-code-input"
                               placeholder="------"
                               maxlength="6"
                               inputmode="numeric"
                               autocomplete="one-time-code"
                               required>
                    </div>

                    <button type="submit" id="otp-verify-submit-btn" class="otp-submit-btn">
                        {{ translate('যাচাই করে লগইন করুন') }}
                    </button>
                </form>

                <div class="d-flex justify-content-between align-items-center mt-3 fs-13">
                    <button type="button" id="otp-change-target-btn" class="btn btn-link p-0 text-muted fs-13">
                        {{ translate('তথ্য পরিবর্তন করুন') }}
                    </button>
                    <button type="button" id="otp-resend-btn" class="btn btn-link p-0 fw-600 fs-13">
                        {{ translate('পুনরায় OTP পাঠান') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var resendInterval = null;

        function setLoginChannel(channel) {
            $('#otp-login-channel').val(channel);
            $('.otp-auth-tab').removeClass('active').attr('aria-selected', 'false');
            $('.otp-auth-tab[data-otp-tab="' + channel + '"]').addClass('active').attr('aria-selected', 'true');
            $('#otp-login-error').addClass('d-none').text('');

            if (channel === 'phone') {
                $('#otp-email-field-wrap').addClass('d-none');
                $('#otp-phone-field-wrap').removeClass('d-none');
            } else {
                $('#otp-phone-field-wrap').addClass('d-none');
                $('#otp-email-field-wrap').removeClass('d-none');
            }
            updateSendButtonState();
        }

        function isInputReady() {
            var channel = $('#otp-login-channel').val();
            if (channel === 'phone') {
                var digits = ($('#otp-login-phone').val() || '').replace(/\D+/g, '');
                return digits.length >= 10;
            }
            var email = $.trim($('#otp-login-email').val() || '');
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function updateSendButtonState() {
            var $btn = $('#otp-login-submit-btn');
            if (isInputReady()) {
                $btn.prop('disabled', false).addClass('is-ready');
            } else {
                $btn.prop('disabled', true).removeClass('is-ready');
            }
        }

        function updateVerifyButtonState() {
            var code = $.trim($('#otp-verify-code').val() || '');
            var $btn = $('#otp-verify-submit-btn');
            if (code.length >= 4) {
                $btn.prop('disabled', false).addClass('is-ready');
            } else {
                $btn.prop('disabled', true).removeClass('is-ready');
            }
        }

        function startResendCooldown(seconds) {
            var $btn = $('#otp-resend-btn');
            if (resendInterval) {
                clearInterval(resendInterval);
            }
            var remaining = seconds;
            $btn.prop('disabled', true).text('{{ translate('পুনরায় OTP পাঠান') }} (' + remaining + 's)');
            resendInterval = setInterval(function () {
                remaining--;
                if (remaining <= 0) {
                    clearInterval(resendInterval);
                    $btn.prop('disabled', false).text('{{ translate('পুনরায় OTP পাঠান') }}');
                } else {
                    $btn.text('{{ translate('পুনরায় OTP পাঠান') }} (' + remaining + 's)');
                }
            }, 1000);
        }

        window.openOtpLoginModal = function (defaultTab) {
            setLoginChannel(defaultTab === 'email' ? 'email' : 'phone');
            $('#otp-login-error').addClass('d-none').text('');
            $('#otpLoginModal').modal('show');
        };

        document.addEventListener('DOMContentLoaded', function () {
            if (typeof jQuery === 'undefined') {
                return;
            }

            $(document).on('click', '.otp-auth-tab', function () {
                var tab = $(this).data('otp-tab');
                setLoginChannel(tab);
                if (tab === 'phone') {
                    $('#otp-login-phone').trigger('focus');
                } else {
                    $('#otp-login-email').trigger('focus');
                }
            });

            $(document).on('input', '#otp-login-phone', function () {
                var cleaned = $(this).val().replace(/\D+/g, '');
                if ($(this).val() !== cleaned) {
                    $(this).val(cleaned);
                }
                $('#otp-login-error').addClass('d-none').text('');
                updateSendButtonState();
            });

            $(document).on('input', '#otp-login-email', function () {
                $('#otp-login-error').addClass('d-none').text('');
                updateSendButtonState();
            });

            $(document).on('input', '#otp-verify-code', function () {
                var cleaned = $(this).val().replace(/\D+/g, '');
                if ($(this).val() !== cleaned) {
                    $(this).val(cleaned);
                }
                $('#otp-verify-error').addClass('d-none').text('');
                updateVerifyButtonState();
            });

            $('#otpLoginModal').on('shown.bs.modal', function () {
                var channel = $('#otp-login-channel').val();
                if (channel === 'phone') {
                    $('#otp-login-phone').trigger('focus');
                } else {
                    $('#otp-login-email').trigger('focus');
                }
            });

            $('#otpVerifyModal').on('shown.bs.modal', function () {
                $('#otp-verify-code').trigger('focus');
            });

            $(document).on('submit', '#otp-login-send-form', function (e) {
                e.preventDefault();
                if (!isInputReady()) {
                    return;
                }

                var $btn = $('#otp-login-submit-btn');
                var originalText = $btn.text();
                $('#otp-login-error').addClass('d-none').text('');
                $btn.prop('disabled', true).text('{{ translate('OTP পাঠানো হচ্ছে...') }}');

                $.ajax({
                    url: '{{ route('login.otp.send') }}',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        channel: $('#otp-login-channel').val(),
                        phone: $('#otp-login-phone').val(),
                        email: $('#otp-login-email').val()
                    },
                    success: function (res) {
                        $('#otp-verify-target').text(res.target || '');
                        $('#otp-verify-code').val('');
                        $('#otp-verify-error').addClass('d-none').text('');
                        $('#otp-verify-success').removeClass('d-none').text(res.message || '');
                        updateVerifyButtonState();
                        startResendCooldown(60);

                        $('#otpLoginModal').one('hidden.bs.modal', function () {
                            $('#otpVerifyModal').modal('show');
                        });
                        $('#otpLoginModal').modal('hide');
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : '{{ translate('OTP পাঠানো যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।') }}';
                        $('#otp-login-error').removeClass('d-none').text(msg);
                    },
                    complete: function () {
                        $btn.text(originalText);
                        updateSendButtonState();
                    }
                });
            });

            $(document).on('submit', '#otp-login-verify-form', function (e) {
                e.preventDefault();
                var code = $.trim($('#otp-verify-code').val() || '');
                if (code.length < 4) {
                    return;
                }

                var $btn = $('#otp-verify-submit-btn');
                var originalText = $btn.text();
                $('#otp-verify-error').addClass('d-none').text('');
                $('#otp-verify-success').addClass('d-none').text('');
                $btn.prop('disabled', true).text('{{ translate('যাচাই করা হচ্ছে...') }}');

                $.ajax({
                    url: '{{ route('login.otp.verify') }}',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}',
                        otp: code
                    },
                    success: function (res) {
                        if (window.AIZ && AIZ.plugins && AIZ.plugins.notify) {
                            AIZ.plugins.notify('success', res.message || '{{ translate('সফলভাবে লগইন সম্পন্ন হয়েছে।') }}');
                        }
                        window.location.href = res.redirect || window.location.href;
                    },
                    error: function (xhr) {
                        var json = xhr.responseJSON || {};
                        var msg = json.message || '{{ translate('OTP যাচাই করা যায়নি।') }}';
                        $('#otp-verify-error').removeClass('d-none').text(msg);
                        if (json.expired) {
                            setTimeout(function () {
                                $('#otpVerifyModal').one('hidden.bs.modal', function () {
                                    $('#otpLoginModal').modal('show');
                                });
                                $('#otpVerifyModal').modal('hide');
                            }, 1200);
                        }
                    },
                    complete: function () {
                        $btn.text(originalText);
                        updateVerifyButtonState();
                    }
                });
            });

            $(document).on('click', '#otp-change-target-btn', function () {
                $('#otpVerifyModal').one('hidden.bs.modal', function () {
                    $('#otpLoginModal').modal('show');
                });
                $('#otpVerifyModal').modal('hide');
            });

            $(document).on('click', '#otp-resend-btn', function () {
                var $btn = $(this);
                $('#otp-verify-error').addClass('d-none').text('');
                $('#otp-verify-success').addClass('d-none').text('');
                $btn.prop('disabled', true).text('{{ translate('পাঠানো হচ্ছে...') }}');

                $.ajax({
                    url: '{{ route('login.otp.resend') }}',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        $('#otp-verify-success').removeClass('d-none').text(res.message || '{{ translate('নতুন OTP পাঠানো হয়েছে।') }}');
                        startResendCooldown(60);
                    },
                    error: function (xhr) {
                        var json = xhr.responseJSON || {};
                        var msg = json.message || '{{ translate('OTP পুনরায় পাঠানো যায়নি।') }}';
                        $('#otp-verify-error').removeClass('d-none').text(msg);
                        if (json.expired) {
                            $('#otpVerifyModal').one('hidden.bs.modal', function () {
                                $('#otpLoginModal').modal('show');
                            });
                            $('#otpVerifyModal').modal('hide');
                        } else {
                            $btn.prop('disabled', false).text('{{ translate('পুনরায় OTP পাঠান') }}');
                        }
                    }
                });
            });
        });
    })();
</script>
