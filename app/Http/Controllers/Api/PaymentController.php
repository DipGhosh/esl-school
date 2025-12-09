<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\StripeClient;
class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:100', // at least $1.00
            'product' => 'nullable|string',
        ]);

        $stripe = new StripeClient(config('cashier.secret'));

        $paymentIntent = $stripe->paymentIntents->create([
            'amount' => $request->amount, // in cents
            'currency' => 'usd',
            'payment_method_types' => ['card'],
            'metadata' => [
                'user_id' => $request->user()->id,
                'product' => $request->product ?? 'one-time',
            ],
        ]);

        return response()->json([
            'clientSecret' => $paymentIntent->client_secret,
        ]);
    }
}
