<?php

use App\Http\Middleware\CheckoutMiddleware;
use App\Http\Middleware\HttpsProtocol;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsSeller;
use App\Http\Middleware\IsUnbanned;
use App\Http\Middleware\IsUser;
use App\Http\Middleware\Language;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\TrustProxies;
use Illuminate\Routing\Middleware\SubstituteBindings as Bindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\ValidatePostSize;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Auth\Middleware\AuthenticateWithBasicAuth;
use Illuminate\Auth\Middleware\Authorize;
use Illuminate\Routing\Middleware\ValidateSignature;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function (): void {
            Route::get('/up', static fn () => response()->json(['status' => 'ok']))->name('health');

            $controllerNamespace = 'App\\Http\\Controllers';

            $webRoutes = [
                'routes/admin.php', 'routes/affiliate.php',
                'routes/refund_request.php', 'routes/club_points.php', 'routes/otp.php',
                'routes/offline_payment.php', 'routes/african_pg.php', 'routes/paytm.php',
                'routes/pos.php', 'routes/seller_package.php', 'routes/web.php',
            ];

            foreach ($webRoutes as $routeFile) {
                Route::middleware('web')
                    ->namespace($controllerNamespace)
                    ->group(base_path($routeFile));
            }

            Route::prefix('api')
                ->middleware('api')
                ->namespace($controllerNamespace)
                ->group(base_path('routes/api.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->use([
            ValidatePostSize::class,
            TrimStrings::class,
            ConvertEmptyStringsToNull::class,
            TrustProxies::class,
        ]);

        $middleware->web(append: [
            Language::class,
            HttpsProtocol::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'sslcommerz/success',
            'sslcommerz/cancel',
            'sslcommerz/fail',
            'sslcommerz/ipn',
            'config_content',
            'paytm*',
            'payhere*',
            'stripe*',
            'iyzico*',
            'payfast/checkout/notify',
            'payfast/wallet/notify',
            'payfast/customer_package_payment/notify',
        ]);

        $middleware->api(append: [
            ThrottleRequests::class.':100,1',
        ]);

        $middleware->alias([
            'admin' => IsAdmin::class,
            'seller' => IsSeller::class,
            'user' => IsUser::class,
            'unbanned' => IsUnbanned::class,
            'checkout' => CheckoutMiddleware::class,
            'user.middleware' => UserMiddleware::class,
            'auth.basic' => AuthenticateWithBasicAuth::class,
            'bindings' => Bindings::class,
            'can' => Authorize::class,
            'signed' => ValidateSignature::class,
            'verified' => EnsureEmailIsVerified::class,
            'precognitive' => HandlePrecognitiveRequests::class,
        ]);

        $middleware->priority([
            StartSession::class,
            ShareErrorsFromSession::class,
            Bindings::class,
            Authorize::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Application exception behaviour remains in App\Exceptions\Handler.
    })
    ->create();
