<?php

namespace App\Http\Controllers;

use App\BusinessSetting;
use App\CustomerPackage;
use App\Http\Controllers\CustomerPackageController;
use App\Http\Controllers\SellerPackageController;
use App\Order;
use App\SellerPackage;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PaypalController extends Controller
{
    private function endpoint(): string
    {
        $sandbox = (bool) optional(BusinessSetting::where('type', 'paypal_sandbox')->first())->value;
        return $sandbox || config('services.paypal.mode', 'sandbox') === 'sandbox'
            ? 'https://api-m.sandbox.paypal.com'
            : 'https://api-m.paypal.com';
    }

    private function accessToken(): string
    {
        $response = Http::asForm()
            ->withBasicAuth(config('services.paypal.client_id'), config('services.paypal.client_secret'))
            ->post($this->endpoint().'/v1/oauth2/token', ['grant_type' => 'client_credentials'])
            ->throw();

        return (string) $response->json('access_token');
    }

    private function amountAndDescription(): array
    {
        $type = Session::get('payment_type');
        return match ($type) {
            'cart_payment' => [
                number_format((float) convert_to_usd(Order::findOrFail(Session::get('order_id'))->grand_total), 2, '.', ''),
                'Payment for order completion',
            ],
            'wallet_payment' => [
                number_format((float) convert_to_usd(Session::get('payment_data.amount')), 2, '.', ''),
                'Wallet payment',
            ],
            'customer_package_payment' => [
                number_format((float) convert_to_usd(CustomerPackage::findOrFail(Session::get('payment_data.customer_package_id'))->amount), 2, '.', ''),
                'Customer package payment',
            ],
            'seller_package_payment' => [
                number_format((float) convert_to_usd(SellerPackage::findOrFail(Session::get('payment_data.seller_package_id'))->amount), 2, '.', ''),
                'Seller package payment',
            ],
            default => throw new \RuntimeException('Invalid PayPal payment session.'),
        };
    }

    public function getCheckout()
    {
        [$value, $description] = $this->amountAndDescription();

        try {
            $order = Http::withToken($this->accessToken())
                ->acceptJson()
                ->post($this->endpoint().'/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [[
                        'description' => $description,
                        'amount' => ['currency_code' => 'USD', 'value' => $value],
                    ]],
                    'application_context' => [
                        'return_url' => route('payment.done'),
                        'cancel_url' => route('payment.cancel'),
                        'user_action' => 'PAY_NOW',
                    ],
                ])->throw()->json();
        } catch (RequestException $exception) {
            report($exception);
            return redirect()->route('home')->withErrors(['payment' => 'Unable to initialize PayPal payment.']);
        }

        Session::put('paypal_order_id', $order['id']);
        $approval = collect($order['links'] ?? [])->firstWhere('rel', 'approve');
        return $approval ? redirect()->away($approval['href']) : redirect()->route('home')->withErrors(['payment' => 'PayPal approval URL was not returned.']);
    }

    public function getCancel(Request $request)
    {
        $request->session()->forget(['order_id', 'payment_data', 'paypal_order_id']);
        return redirect()->route('home')->withErrors(['payment' => 'Payment cancelled.']);
    }

    public function getDone(Request $request)
    {
        $paypalOrderId = $request->string('token')->toString() ?: Session::get('paypal_order_id');
        if (! $paypalOrderId || ! Session::has('payment_type')) {
            return redirect()->route('home')->withErrors(['payment' => 'Invalid PayPal callback.']);
        }

        try {
            $capture = Http::withToken($this->accessToken())
                ->acceptJson()
                ->post($this->endpoint().'/v2/checkout/orders/'.urlencode($paypalOrderId).'/capture', [])->throw()->json();
        } catch (RequestException $exception) {
            report($exception);
            return redirect()->route('home')->withErrors(['payment' => 'PayPal payment could not be captured.']);
        }

        if (($capture['status'] ?? null) !== 'COMPLETED') {
            return redirect()->route('home')->withErrors(['payment' => 'PayPal payment was not completed.']);
        }

        Session::forget('paypal_order_id');
        $payment = json_encode($capture);
        return match (Session::get('payment_type')) {
            'cart_payment' => (new CheckoutController)->checkout_done(Session::get('order_id'), $payment),
            'wallet_payment' => (new WalletController)->wallet_payment_done(Session::get('payment_data'), $payment),
            'customer_package_payment' => (new CustomerPackageController)->purchase_payment_done(Session::get('payment_data'), $capture),
            'seller_package_payment' => (new SellerPackageController)->purchase_payment_done(Session::get('payment_data'), $capture),
            default => redirect()->route('home'),
        };
    }
}
