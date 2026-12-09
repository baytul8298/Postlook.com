<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Socialite;
use App\User;
use App\Customer;
use App\MobileOtp;
use App\Mail\EmailManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    /*protected $redirectTo = '/';*/


    /**
      * Redirect the user to the Google authentication page.
      *
      * @return \Illuminate\Http\Response
      */
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback(Request $request, $provider)
    {
        try {
            if($provider == 'twitter'){
                $user = Socialite::driver('twitter')->user();
            }
            else{
                $user = Socialite::driver($provider)->stateless()->user();
            }
        } catch (\Exception $e) {
            flash("Something Went wrong. Please try again.")->error();
            return redirect()->route('user.login');
        }

        // check if they're an existing user
        $existingUser = User::where('provider_id', $user->id)->orWhere('email', $user->email)->first();

        if($existingUser){
            // log them in
            auth()->login($existingUser, true);
        } else {
            // create a new user
            $newUser                  = new User;
            $newUser->name            = $user->name;
            $newUser->email           = $user->email;
            $newUser->email_verified_at = date('Y-m-d H:m:s');
            $newUser->provider_id     = $user->id;

            // $extension = pathinfo($user->avatar_original, PATHINFO_EXTENSION);
            // $filename = 'uploads/users/'.Str::random(5).'-'.$user->id.'.'.$extension;
            // $fullpath = 'public/'.$filename;
            // $file = file_get_contents($user->avatar_original);
            // file_put_contents($fullpath, $file);
            //
            // $newUser->avatar_original = $filename;
            $newUser->save();

            $customer = new Customer;
            $customer->user_id = $newUser->id;
            $customer->save();

            auth()->login($newUser, true);
        }
        if(session('link') != null){
            return redirect(session('link'));
        }
        else{
            return redirect()->route('home');
        }
    }

    /**
        * Get the needed authorization credentials from the request.
        *
        * @param  \Illuminate\Http\Request  $request
        * @return array
        */
       protected function credentials(Request $request)
       {
           if(filter_var($request->get('email'), FILTER_VALIDATE_EMAIL)){
               return $request->only($this->username(), 'password');
           }
           return ['phone'=>$request->get('email'),'password'=>$request->get('password')];
       }

    /**
     * Check user's role and redirect user based on their role
     * @return
     */
    public function authenticated()
    {
        if(auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff')
        {
            return redirect()->route('admin.dashboard');
        } else {

            if(session('link') != null){
                return redirect(session('link'));
            }
            else{
                return redirect()->route('home');
            }
        }
    }

    /**
     * Handle a login request to the application by validating credentials and sending an OTP.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $credentials = $this->credentials($request);
        $user = $this->guard()->getProvider()->retrieveByCredentials($credentials);

        if (!$user || !$this->guard()->getProvider()->validateCredentials($user, $credentials)) {
            $this->incrementLoginAttempts($request);

            return $this->sendFailedLoginResponse($request);
        }

        $delivery = $this->startOtpLogin($request, $user, $request->filled('remember'));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => translate('An OTP has been sent to your email and mobile number.'),
                'target' => $this->formatOtpTargetSummary($user),
                'delivery' => $delivery,
            ]);
        }

        return redirect()->route('login.otp');
    }

    /**
     * Issue a login OTP, store pending login state in session, and dispatch the OTP.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @param  bool  $remember
     * @param  string|null  $redirectTo
     * @return array
     */
    public function startOtpLogin(Request $request, User $user, bool $remember = false, ?string $redirectTo = null): array
    {
        $otp = (string) random_int(100000, 999999);
        $mobileOtp = $this->createLoginMobileOtp($user, $otp);

        $request->session()->put('pending_login', [
            'user_id' => $user->id,
            'remember' => $remember,
            'otp_id' => $mobileOtp->id,
            'attempts' => 0,
            'redirect_to' => $redirectTo,
        ]);

        return $this->dispatchLoginOtp($user, $otp);
    }

    /**
     * Show the login OTP verification form.
     */
    public function showOtpForm(Request $request)
    {
        $pending = $request->session()->get('pending_login');

        if (!$pending || empty($pending['user_id'])) {
            return redirect()->route('user.login');
        }

        $user = User::find($pending['user_id']);
        if (!$user) {
            $request->session()->forget('pending_login');
            return redirect()->route('user.login');
        }

        $targetSummary = $this->formatOtpTargetSummary($user);
        $view = in_array($user->user_type, ['admin', 'staff'], true)
            ? 'auth.login_otp'
            : 'frontend.login_otp';

        return view($view, compact('targetSummary'));
    }

    /**
     * Verify the login OTP and complete authentication.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|min:4|max:10',
        ], [
            'otp.required' => translate('Please enter the OTP code.'),
        ]);

        $pending = $request->session()->get('pending_login');

        if (!$pending || empty($pending['otp_id']) || empty($pending['user_id'])) {
            return $this->otpErrorResponse($request, translate('Login session expired. Please login again.'), true);
        }

        $mobileOtp = MobileOtp::where('id', $pending['otp_id'])
            ->where('user_id', $pending['user_id'])
            ->where('type', 'login')
            ->where('is_used', false)
            ->first();

        if (!$mobileOtp || ($mobileOtp->expires_at && now()->greaterThan($mobileOtp->expires_at))) {
            if ($mobileOtp) {
                $mobileOtp->is_used = true;
                $mobileOtp->save();
            }
            $request->session()->forget('pending_login');
            return $this->otpErrorResponse($request, translate('OTP has expired. Please login again.'), true);
        }

        if (($pending['attempts'] ?? 0) >= 5) {
            $mobileOtp->is_used = true;
            $mobileOtp->save();
            $request->session()->forget('pending_login');
            return $this->otpErrorResponse($request, translate('Too many invalid OTP attempts. Please login again.'), true);
        }

        if (!hash_equals((string) $mobileOtp->otp_code, trim((string) $request->otp))) {
            $pending['attempts'] = ($pending['attempts'] ?? 0) + 1;
            $request->session()->put('pending_login', $pending);

            return $this->otpErrorResponse($request, translate('Invalid OTP. Please try again.'));
        }

        $user = User::find($pending['user_id']);
        if (!$user) {
            $request->session()->forget('pending_login');
            return $this->otpErrorResponse($request, translate('Account not found. Please login again.'), true);
        }

        $mobileOtp->is_used = true;
        $mobileOtp->save();

        $remember = !empty($pending['remember']);
        $redirectTo = $pending['redirect_to'] ?? null;

        $request->session()->forget('pending_login');
        $this->guard()->login($user, $remember);
        $request->session()->regenerate();
        $this->clearLoginAttempts($request);

        $redirectUrl = $this->resolveLoginRedirect($user, $redirectTo);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => translate('Login successful.'),
                'redirect' => $redirectUrl,
            ]);
        }

        return redirect()->intended($redirectUrl);
    }

    /**
     * Resend a fresh login OTP for the active pending login session.
     */
    public function resendOtp(Request $request)
    {
        $pending = $request->session()->get('pending_login');

        if (!$pending || empty($pending['user_id'])) {
            return $this->otpErrorResponse($request, translate('Login session expired. Please login again.'), true);
        }

        $user = User::find($pending['user_id']);
        if (!$user) {
            $request->session()->forget('pending_login');
            return $this->otpErrorResponse($request, translate('Account not found. Please login again.'), true);
        }

        $otp = (string) random_int(100000, 999999);
        $mobileOtp = $this->createLoginMobileOtp($user, $otp);

        $pending['otp_id'] = $mobileOtp->id;
        $pending['attempts'] = 0;
        $request->session()->put('pending_login', $pending);

        $delivery = $this->dispatchLoginOtp($user, $otp);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => translate('A new OTP has been sent to your email and mobile number.'),
                'delivery' => $delivery,
            ]);
        }

        flash(translate('A new OTP has been sent to your email and mobile number.'))->success();
        return back();
    }

    /**
     * Cancel the pending OTP verification and return to the login page.
     */
    public function cancelOtp(Request $request)
    {
        $pending = $request->session()->pull('pending_login');
        $user = (!empty($pending['user_id'])) ? User::find($pending['user_id']) : null;

        if ($user && in_array($user->user_type, ['admin', 'staff'], true)) {
            return redirect()->route('login');
        }

        return redirect()->route('user.login');
    }

    /**
     * Send an OTP directly to the submitted mobile number or email for passwordless Sign In / Sign Up.
     */
    public function sendDirectOtp(Request $request)
    {
        $channel = $request->input('channel', 'phone');
        if (!in_array($channel, ['phone', 'email'], true)) {
            return response()->json([
                'success' => false,
                'message' => translate('Invalid login channel.'),
            ], 422);
        }

        $user = null;
        $identifier = '';

        if ($channel === 'phone') {
            $normalized = $this->normalizeBdPhone((string) $request->input('phone', ''));
            if ($normalized === null) {
                return response()->json([
                    'success' => false,
                    'message' => translate('অনুগ্রহ করে সঠিক মোবাইল নাম্বার দিন (যেমন: 017XXXXXXXX)।'),
                ], 422);
            }
            $identifier = $normalized;
            $user = $this->findUserByPhoneVariants($normalized);
        } else {
            $email = strtolower(trim((string) $request->input('email', '')));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'success' => false,
                    'message' => translate('অনুগ্রহ করে সঠিক ইমেইল ঠিকানা দিন।'),
                ], 422);
            }
            $identifier = $email;
            $user = User::where('email', $email)->first();
        }

        if ($user && $user->banned) {
            return response()->json([
                'success' => false,
                'message' => translate('Your account has been banned. Please contact support.'),
            ], 422);
        }

        $otp = (string) random_int(100000, 999999);
        $mobileOtp = $this->createDirectMobileOtp($user ? $user->id : null, $identifier, $otp);

        $request->session()->put('pending_direct_login', [
            'channel' => $channel,
            'identifier' => $identifier,
            'user_id' => $user ? $user->id : null,
            'otp_id' => $mobileOtp->id,
            'attempts' => 0,
        ]);

        $delivery = $this->dispatchDirectOtp($channel, $identifier, $otp);

        $displayTarget = $channel === 'phone' ? '+88 ' . $identifier : $identifier;

        return response()->json([
            'success' => true,
            'message' => $channel === 'phone'
                ? translate('আপনার মোবাইল নাম্বারে একটি OTP পাঠানো হয়েছে।')
                : translate('আপনার ইমেইলে একটি OTP পাঠানো হয়েছে।'),
            'target' => $displayTarget,
            'channel' => $channel,
            'delivery' => $delivery,
        ]);
    }

    /**
     * Verify the direct OTP and log in (or auto-register) the user.
     */
    public function verifyDirectOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|min:4|max:10',
        ], [
            'otp.required' => translate('অনুগ্রহ করে OTP কোডটি লিখুন।'),
        ]);

        $pending = $request->session()->get('pending_direct_login');
        if (!$pending || empty($pending['otp_id']) || empty($pending['identifier'])) {
            return response()->json([
                'success' => false,
                'expired' => true,
                'message' => translate('সেশন মেয়াদ শেষ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।'),
            ], 422);
        }

        $mobileOtp = MobileOtp::where('id', $pending['otp_id'])
            ->where('type', 'login')
            ->where('is_used', false)
            ->first();

        if (!$mobileOtp || ($mobileOtp->expires_at && now()->greaterThan($mobileOtp->expires_at))) {
            if ($mobileOtp) {
                $mobileOtp->is_used = true;
                $mobileOtp->save();
            }
            $request->session()->forget('pending_direct_login');
            return response()->json([
                'success' => false,
                'expired' => true,
                'message' => translate('OTP এর মেয়াদ শেষ হয়ে গেছে। অনুগ্রহ করে আবার চেষ্টা করুন।'),
            ], 422);
        }

        if (($pending['attempts'] ?? 0) >= 5) {
            $mobileOtp->is_used = true;
            $mobileOtp->save();
            $request->session()->forget('pending_direct_login');
            return response()->json([
                'success' => false,
                'expired' => true,
                'message' => translate('অনেকবার ভুল OTP দেওয়া হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।'),
            ], 422);
        }

        if (!hash_equals((string) $mobileOtp->otp_code, trim((string) $request->otp))) {
            $pending['attempts'] = ($pending['attempts'] ?? 0) + 1;
            $request->session()->put('pending_direct_login', $pending);

            return response()->json([
                'success' => false,
                'message' => translate('OTP কোডটি সঠিক নয়। আবার চেষ্টা করুন।'),
            ], 422);
        }

        $channel = $pending['channel'];
        $identifier = $pending['identifier'];

        $user = !empty($pending['user_id']) ? User::find($pending['user_id']) : null;
        if (!$user) {
            $user = $channel === 'phone'
                ? $this->findUserByPhoneVariants($identifier)
                : User::where('email', $identifier)->first();
        }

        if (!$user) {
            $user = $this->createCustomerFromOtp($channel, $identifier);
        }

        if ($user->banned) {
            $request->session()->forget('pending_direct_login');
            return response()->json([
                'success' => false,
                'expired' => true,
                'message' => translate('Your account has been banned. Please contact support.'),
            ], 422);
        }

        $mobileOtp->is_used = true;
        $mobileOtp->user_id = $user->id;
        $mobileOtp->save();

        $request->session()->forget('pending_direct_login');
        $this->guard()->login($user, true);
        $request->session()->regenerate();
        $this->clearLoginAttempts($request);

        return response()->json([
            'success' => true,
            'message' => translate('সফলভাবে লগইন সম্পন্ন হয়েছে।'),
            'redirect' => $this->resolveLoginRedirect($user),
        ]);
    }

    /**
     * Resend a fresh OTP for the active direct OTP login session.
     */
    public function resendDirectOtp(Request $request)
    {
        $pending = $request->session()->get('pending_direct_login');
        if (!$pending || empty($pending['identifier']) || empty($pending['channel'])) {
            return response()->json([
                'success' => false,
                'expired' => true,
                'message' => translate('সেশন মেয়াদ শেষ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।'),
            ], 422);
        }

        $otp = (string) random_int(100000, 999999);
        $mobileOtp = $this->createDirectMobileOtp(
            $pending['user_id'] ?? null,
            $pending['identifier'],
            $otp
        );

        $pending['otp_id'] = $mobileOtp->id;
        $pending['attempts'] = 0;
        $request->session()->put('pending_direct_login', $pending);

        $delivery = $this->dispatchDirectOtp($pending['channel'], $pending['identifier'], $otp);

        return response()->json([
            'success' => true,
            'message' => translate('নতুন OTP পাঠানো হয়েছে।'),
            'delivery' => $delivery,
        ]);
    }

    /**
     * Normalize a Bangladesh phone number to 01XXXXXXXXX format, or return null if invalid.
     */
    protected function normalizeBdPhone(string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', $raw);
        if (Str::startsWith($digits, '880')) {
            $digits = substr($digits, 2);
        } elseif (Str::startsWith($digits, '88') && strlen($digits) > 11) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === 10 && Str::startsWith($digits, '1')) {
            $digits = '0' . $digits;
        }

        if (!preg_match('/^01[3-9]\d{8}$/', $digits)) {
            return null;
        }

        return $digits;
    }

    /**
     * Find an existing user matching common Bangladesh phone formatting variants.
     */
    protected function findUserByPhoneVariants(string $normalizedPhone): ?User
    {
        $variants = array_unique([
            $normalizedPhone,
            '+88' . $normalizedPhone,
            '88' . $normalizedPhone,
            ltrim($normalizedPhone, '0'),
        ]);

        return User::whereIn('phone', $variants)->first();
    }

    /**
     * Create a new mobile_otp record for direct OTP login and invalidate previous unused ones.
     */
    protected function createDirectMobileOtp(?int $userId, string $identifier, string $otp): MobileOtp
    {
        $storedPhone = Str::limit($identifier, 20, '');

        MobileOtp::where('type', 'login')
            ->where('is_used', false)
            ->where(function ($query) use ($userId, $storedPhone) {
                if ($userId) {
                    $query->where('user_id', $userId)->orWhere('phone', $storedPhone);
                } else {
                    $query->where('phone', $storedPhone);
                }
            })
            ->update(['is_used' => true]);

        return MobileOtp::create([
            'user_id' => $userId,
            'phone' => $storedPhone,
            'otp_code' => (int) $otp,
            'type' => 'login',
            'is_used' => false,
            'expires_at' => now()->addMinutes(2),
        ]);
    }

    /**
     * Dispatch the direct login OTP to the chosen channel (SMS or email).
     */
    protected function dispatchDirectOtp(string $channel, string $identifier, string $otp): array
    {
        $emailSent = false;
        $smsSent = false;

        if ($channel === 'email') {
            try {
                $array = [
                    'view' => 'emails.verification',
                    'from' => env('MAIL_FROM_ADDRESS', 'support@postlooks.com'),
                    'subject' => translate('Login OTP Verification'),
                    'content' => translate('Your login OTP code is: ') . $otp . '. ' . translate('This code will expire in 2 minutes.'),
                ];
                Mail::to($identifier)->send(new EmailManager($array));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::warning('Direct Login OTP email failed: ' . $e->getMessage(), ['email' => $identifier]);
            }
        } else {
            try {
                if (class_exists(\App\OtpConfiguration::class) && function_exists('sendSMS')) {
                    $smsText = 'Your ' . config('app.name', 'Post Looks') . ' login OTP is: ' . $otp;
                    sendSMS($identifier, env('APP_NAME', 'Post Looks'), $smsText);
                    $smsSent = true;
                }
            } catch (\Throwable $e) {
                Log::warning('Direct Login OTP SMS failed: ' . $e->getMessage(), ['phone' => $identifier]);
            }
        }

        if (config('app.debug')) {
            Log::info('Direct Login OTP generated', [
                'channel' => $channel,
                'identifier' => $identifier,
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

    /**
     * Create a new customer user when signing up via passwordless OTP.
     */
    protected function createCustomerFromOtp(string $channel, string $identifier): User
    {
        return DB::transaction(function () use ($channel, $identifier) {
            $name = $channel === 'email'
                ? (Str::before($identifier, '@') ?: 'Customer')
                : ('User ' . substr($identifier, -4));

            $user = User::create([
                'name' => Str::limit($name, 191, ''),
                'email' => $channel === 'email' ? $identifier : null,
                'phone' => $channel === 'phone' ? $identifier : null,
                'password' => null,
                'email_verified_at' => $channel === 'email' ? now() : null,
            ]);

            $customer = new Customer;
            $customer->user_id = $user->id;
            $customer->save();

            return $user;
        });
    }

    /**
     * Create a new mobile_otp record for login and invalidate previous unused login OTPs.
     */
    protected function createLoginMobileOtp(User $user, string $otp): MobileOtp
    {
        MobileOtp::where('user_id', $user->id)
            ->where('type', 'login')
            ->where('is_used', false)
            ->update(['is_used' => true]);

        return MobileOtp::create([
            'user_id' => $user->id,
            'phone' => Str::limit((string) ($user->phone ?: $user->email ?: 'user-' . $user->id), 20, ''),
            'otp_code' => (int) $otp,
            'type' => 'login',
            'is_used' => false,
            'expires_at' => now()->addMinutes(10),
        ]);
    }

    /**
     * Send the login OTP to the user's email and mobile number (when available).
     */
    protected function dispatchLoginOtp(User $user, string $otp): array
    {
        $emailSent = false;
        $smsSent = false;

        if (!empty($user->email)) {
            try {
                $array = [
                    'view' => 'emails.verification',
                    'from' => env('MAIL_FROM_ADDRESS', 'support@postlooks.com'),
                    'subject' => translate('Login OTP Verification'),
                    'content' => translate('Your login OTP code is: ') . $otp . '. ' . translate('This code will expire in 10 minutes.'),
                ];
                Mail::to($user->email)->send(new EmailManager($array));
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::warning('Login OTP email failed: ' . $e->getMessage(), ['email' => $user->email]);
            }
        }

        if (!empty($user->phone)) {
            try {
                if (class_exists(\App\OtpConfiguration::class) && function_exists('sendSMS')) {
                    $smsText = 'Your ' . config('app.name', 'Post Looks') . ' login OTP is: ' . $otp;
                    sendSMS($user->phone, env('APP_NAME', 'Post Looks'), $smsText);
                    $smsSent = true;
                }
            } catch (\Throwable $e) {
                Log::warning('Login OTP SMS failed: ' . $e->getMessage(), ['phone' => $user->phone]);
            }
        }

        if (config('app.debug')) {
            Log::info('Login OTP generated', [
                'user_id' => $user->id,
                'email' => $user->email,
                'phone' => $user->phone,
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

    /**
     * Build a masked summary of where the OTP was sent.
     */
    protected function formatOtpTargetSummary(User $user): string
    {
        $parts = [];
        if (!empty($user->email)) {
            $parts[] = $user->email;
        }
        if (!empty($user->phone)) {
            $parts[] = $user->phone;
        }
        return implode(' | ', $parts);
    }

    /**
     * Resolve the post-login redirect URL.
     */
    protected function resolveLoginRedirect(User $user, ?string $redirectTo = null): string
    {
        if (in_array($user->user_type, ['admin', 'staff'], true)) {
            return route('admin.dashboard');
        }

        if (!empty($redirectTo)) {
            return $redirectTo;
        }

        if (session('link') != null) {
            return session('link');
        }

        return route('home');
    }

    /**
     * Return an OTP error response for JSON or standard form requests.
     */
    protected function otpErrorResponse(Request $request, string $message, bool $sessionExpired = false)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'expired' => $sessionExpired,
            ], 422);
        }

        flash($message)->error();
        if ($sessionExpired) {
            return redirect()->route('user.login');
        }

        return back()->withErrors(['otp' => $message]);
    }

    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => translate('Invalid email or password'),
            ], 422);
        }

        flash(translate('Invalid email or password'))->error();
        return back();
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        if(auth()->user() != null && (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff')){
            $redirect_route = 'login';
        }
        else{
            $redirect_route = 'home';
        }

        $this->guard()->logout();

        $request->session()->invalidate();

        return $this->loggedOut($request) ?: redirect()->route($redirect_route);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
