<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Cashier\Exceptions\IncompletePayment;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
class SubscriptionController extends Controller
{
    // SetupIntent → used on frontend if you want to attach payment methods ahead of time
    public function createIntent(Request $request)
    {
        return $request->user()->createSetupIntent();
    }

    // Create subscription
    public function subscribe(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $user = $request->user();

        try {

            \Stripe\Stripe::setApiKey(config('cashier.secret'));

                // Create a product
                $product = \Stripe\Product::create([
                    'name' => 'Monthly Plan',
                ]);

                // Create a price
                $price = \Stripe\Price::create([
                    'unit_amount' => 1000, // $10.00
                    'currency' => 'usd',
                    'recurring' => ['interval' => 'month'],
                    'product' => $product->id,
                ]);

                // Subscribe the user
            $subscription = $user->newSubscription('default', $price->id)
                    ->create($request->payment_method);
                    $stripeSubscription = $subscription->asStripeSubscription();
                   // print_r($stripeSubscription);
            //$user->newSubscription('default', 'price_12345') // Stripe Price ID from Dashboard
                 //->create($request->payment_method);

                 $userId = auth()->id(); 

                $payment = new Payment;
                $payment->user_id = $userId;
                $payment->user_credit_token_id = $request->user_credit_token_id;
                $payment->number_token = $request->number_token;
                $payment->amount = $request->amount;
                $payment->membership = 1;
                $payment->payment_id = $subscription->stripe_id;
                $payment->status = 1;
                $payment->start_date = Carbon::createFromTimestamp($stripeSubscription->current_period_start);
                $payment->end_date   = Carbon::createFromTimestamp($stripeSubscription->current_period_end);

                if($payment->save()){
                    return response()->json([
                        'errorMessage' => null,
                        'data' => $subscription,
                        'status' => 'success',
                        'errors' => null
                    ], 200);
                }
                else{
                    return response()->json([
                        'errorMessage' => "No data found.",
                        'data' => null,
                        'errors' => null
                    ], 404);
                }


            //return response()->json(['status' => 'success','subscription'=>$subscription]);
        } catch (IncompletePayment $exception) {
            return response()->json([
                'status' => 'incomplete',
                'client_secret' => $exception->payment->client_secret,
            ]);
        }
    }
}
