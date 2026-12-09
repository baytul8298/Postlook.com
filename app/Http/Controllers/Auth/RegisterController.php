<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Customer;
use App\MobileOtp;
use App\BusinessSetting;
use App\Mail\EmailManager;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Cookie;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation, OTP verification, and creation.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('frontend.user_registration');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ];

        $recaptcha = BusinessSetting::where('type', 'google_recaptcha')->first();
        if ($recaptcha && $recaptcha->value == 1) {
            $rules['g-recaptcha-response'] = 'required';
        }

        return Validator::make($data, $rules, [
            'phone.unique' => translate('This mobile number is already registered.'),
            'email.unique' => translate('This email address is already registered.'),
            'g-recaptcha-response.required' => translate('Please complete the reCAPTCHA verification.'),
        ]);
    }

    /**
     * Create a new mobile_otp record and invalidate previous unused registration OTPs for the phone.
     */
    protected function createMobileOtp(string $phone, string $otp): MobileOtp
    {
        MobileOtp::where('phone', $phone)
            ->where('type', 'registration')
            ->where('is_used', false)
            ->update(['is_used' => true]);

        return MobileOtp::create([
            'user_id' => null,
            'phone' => $phone,
            'otp_code' => (int) $otp,
            'type' => 'registration',
            'is_used' => false,
            'expires_at' => now()->addMinutes(10),
        ]);
    }

    /**
     * Step 1: Validate registration fields, generate OTP in mobile_otp, store pending user data in session, and send OTP.
     */
    public function sendOtp(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->name),
            'phone' => trim((string) $request->phone),
            'email' => trim((string) $request->email),
        ]);

        $this->validator($request->all())->validate();

        $otp = (string) random_int(100000, 999999);
        $mobileOtp = $this->createMobileOtp($request->phone, $otp);

        $request->session()->put('pending_registration', [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'otp_id' => $mobileOtp->id,
            'attempts' => 0,
        ]);

        $delivery = $this->dispatchRegistrationOtp($request->email, $request->phone, $otp);

        return response()->json([
            'success' => true,
            'message' => translate('An OTP has been sent to your email and mobile number.'),
            'email' => $request->email,
            'phone' => $request->phone,
            'delivery' => $delivery,
        ]);
    }

    /**
     * Resend OTP for an active pending registration session.
     */
    public function resendOtp(Request $request)
    {
        $pending = $request->session()->get('pending_registration');

        if (!$pending) {
            return response()->json([
                'success' => false,
                'message' => translate('Registration session expired. Please enter your details again.'),
            ], 422);
        }

        $otp = (string) random_int(100000, 999999);
        $mobileOtp = $this->createMobileOtp($pending['phone'], $otp);

        $pending['otp_id'] = $mobileOtp->id;
        $pending['attempts'] = 0;

        $request->session()->put('pending_registration', $pending);

        $delivery = $this->dispatchRegistrationOtp($pending['email'], $pending['phone'], $otp);

        return response()->json([
            'success' => true,
            'message' => translate('A new OTP has been sent to your email and mobile number.'),
            'delivery' => $delivery,
        ]);
    }

    /**
     * Step 2: Verify OTP against mobile_otp and create the user only if the OTP matches.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|min:4|max:10',
        ], [
            'otp.required' => translate('Please enter the OTP code.'),
        ]);

        $pending = $request->session()->get('pending_registration');

        if (!$pending || empty($pending['otp_id'])) {
            return response()->json([
                'success' => false,
                'message' => translate('Registration session expired. Please enter your details again.'),
            ], 422);
        }

        $mobileOtp = MobileOtp::where('id', $pending['otp_id'])
            ->where('phone', $pending['phone'])
            ->where('type', 'registration')
            ->where('is_used', false)
            ->first();

        if (!$mobileOtp || ($mobileOtp->expires_at && now()->greaterThan($mobileOtp->expires_at))) {
            if ($mobileOtp) {
                $mobileOtp->is_used = true;
                $mobileOtp->save();
            }
            $request->session()->forget('pending_registration');
            return response()->json([
                'success' => false,
                'message' => translate('OTP has expired. Please register again.'),
            ], 422);
        }

        if (($pending['attempts'] ?? 0) >= 5) {
            $mobileOtp->is_used = true;
            $mobileOtp->save();
            $request->session()->forget('pending_registration');
            return response()->json([
                'success' => false,
                'message' => translate('Too many invalid OTP attempts. Please register again.'),
            ], 422);
        }

        if (!hash_equals((string) $mobileOtp->otp_code, trim((string) $request->otp))) {
            $pending['attempts'] = ($pending['attempts'] ?? 0) + 1;
            $request->session()->put('pending_registration', $pending);

            return response()->json([
                'success' => false,
                'message' => translate('Invalid OTP. Please try again.'),
            ], 422);
        }

        if (User::where('email', $pending['email'])->exists()) {
            $request->session()->forget('pending_registration');
            return response()->json([
                'success' => false,
                'message' => translate('This email address is already registered.'),
            ], 422);
        }

        if (User::where('phone', $pending['phone'])->exists()) {
            $request->session()->forget('pending_registration');
            return response()->json([
                'success' => false,
                'message' => translate('This mobile number is already registered.'),
            ], 422);
        }

        $user = DB::transaction(function () use ($pending, $mobileOtp) {
            $user = User::create([
                'name' => $pending['name'],
                'email' => $pending['email'],
                'phone' => $pending['phone'],
                'password' => $pending['password'],
                'email_verified_at' => now(),
            ]);

            $customer = new Customer;
            $customer->user_id = $user->id;
            $customer->save();

            if (Cookie::has('referral_code')) {
                $referral_code = Cookie::get('referral_code');
                $referred_by_user = User::where('referral_code', $referral_code)->first();
                if ($referred_by_user != null) {
                    $user->referred_by = $referred_by_user->id;
                    $user->save();
                }
            }

            $mobileOtp->is_used = true;
            $mobileOtp->user_id = $user->id;
            $mobileOtp->save();

            return $user;
        });

        $request->session()->forget('pending_registration');
        $this->guard()->login($user);

        flash(translate('Registration successful.'))->success();

        return response()->json([
            'success' => true,
            'message' => translate('Registration successful.'),
            'redirect' => route('home'),
        ]);
    }

    /**
     * Prevent direct POST /register from creating users without OTP verification.
     */
    public function register(Request $request)
    {
        if ($request->expectsJson()) {
            return $this->sendOtp($request);
        }

        flash(translate('Please verify your OTP to complete registration.'))->warning();
        return redirect()->route('user.registration');
    }

    /**
     * Send the registration OTP to both email and mobile number (when SMS gateway is configured).
     */
    protected function dispatchRegistrationOtp(string $email, string $phone, string $otp): array
    {
        $emailSent = false;
        $smsSent = false;

        try {
            $array = [
                'view' => 'emails.verification',
                'from' => env('MAIL_FROM_ADDRESS', 'support@postlooks.com'),
                'subject' => translate('Registration OTP Verification'),
                'content' => translate('Your registration OTP code is: ') . $otp . '. ' . translate('This code will expire in 10 minutes.'),
            ];
            Mail::to($email)->send(new EmailManager($array));
            $emailSent = true;
        } catch (\Throwable $e) {
            Log::warning('Registration OTP email failed: ' . $e->getMessage(), ['email' => $email]);
        }

        try {
            if (class_exists(\App\OtpConfiguration::class) && function_exists('sendSMS')) {
                $smsText = 'Your ' . config('app.name', 'Post Looks') . ' registration OTP is: ' . $otp;
                sendSMS($phone, env('APP_NAME', 'Post Looks'), $smsText);
                $smsSent = true;
            }
        } catch (\Throwable $e) {
            Log::warning('Registration OTP SMS failed: ' . $e->getMessage(), ['phone' => $phone]);
        }

        if (config('app.debug')) {
            Log::info('Registration OTP generated', [
                'email' => $email,
                'phone' => $phone,
                'otp' => $otp,
                'email_sent' => $emailSent,
                'sms_sent' => $smsSent,
            ]);
        }

        return [
            'email' => $emailSent,
            'sms' => $smsSent,
        ];
    }
}
