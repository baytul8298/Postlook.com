<?php

namespace App\Http\Controllers;

use App\CustomerPackage;
use App\Http\Controllers\CustomerPackageController;
use App\Order;
use App\SellerPackage;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PaystackController extends Controller
{
    private function secret(): string
    {
        return (string) config('paystack.secretKey', env('PAYSTACK_SECRET_KEY'));
    }

    private function initialize(string $email, int $amount): RedirectResponse
    {
        $reference = (string) Str::uuid();
        Session::put('paystack_reference', $reference);

        try {
            $response = Http::withToken($this->secret())
                ->acceptJson()
                ->post('https://api.paystack.co/transaction/initialize', [
                    'email' => $email,
                    'amount' => $amount,
                    'reference' => $reference,
                    'callback_url' => route('paystack.callback'),
                ])->throw()->json();
        } catch (RequestException $exception) {
            report($exception);
            return redirect()->route('home')->withErrors(['payment' => 'Unable to initialize Paystack payment.']);
        }

        return redirect()->away($response['data']['authorization_url']);
    }

    public function redirectToGateway(Request $request): RedirectResponse
    {
        return match (Session::get('payment_type')) {
            'cart_payment' => $this->initialize(
                (string) data_get(Session::get('shipping_info'), 'email'),
                (int) round(Order::findOrFail(Session::get('order_id'))->grand_total * 100)
            ),
            'wallet_payment' => $this->initialize(
                (string) optional(auth()->user())->email,
                (int) round(Session::get('payment_data.amount') * 100)
            ),
            'customer_package_payment' => $this->initialize(
                (string) optional(auth()->user())->email,
                (int) round(CustomerPackage::findOrFail(Session::get('payment_data.customer_package_id'))->amount * 100)
            ),
            'seller_package_payment' => $this->initialize(
                (string) optional(auth()->user())->email,
                (int) round(SellerPackage::findOrFail(Session::get('payment_data.seller_package_id'))->amount * 100)
            ),
            default => redirect()->route('home')->withErrors(['payment' => 'Invalid payment session.']),
        };
    }

    public function handleGatewayCallback(Request $request)
    {
        $reference = $request->string('reference')->toString();
        $payment = Http::withToken($this->secret())
            ->acceptJson()
            ->get('https://api.paystack.co/transaction/verify/'.urlencode($reference))
            ->json();

        if (data_get($payment, 'data.status') !== 'success') {
            Session::forget(['payment_data', 'order_id', 'paystack_reference']);
            return redirect()->route('home')->withErrors(['payment' => 'Payment was not completed.']);
        }

        $details = json_encode($payment);
        return match (Session::get('payment_type')) {
            'cart_payment' => (new CheckoutController)->checkout_done(Session::get('order_id'), $details),
            'wallet_payment' => (new WalletController)->wallet_payment_done(Session::get('payment_data'), $details),
            'customer_package_payment' => (new CustomerPackageController)->purchase_payment_done(Session::get('payment_data'), $payment),
            'seller_package_payment' => (new SellerPackageController)->purchase_payment_done(Session::get('payment_data'), $payment),
            default => redirect()->route('home'),
        };
    }
}
