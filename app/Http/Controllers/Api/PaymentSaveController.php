<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
class PaymentSaveController extends Controller
{
    public function oneTimePayment(Request $request){

        $request->validate([
            'user_credit_token_id' => 'required', // at least $1.00
            'amount' => 'required',
            'payment_id' => 'required',
            'number_token' => 'required',
        ]);

        $userId = auth()->id(); 

        $payment = new Payment;
        $payment->user_id = $userId;
        $payment->user_credit_token_id = $request->user_credit_token_id;
        $payment->number_token = $request->number_token;
        $payment->amount = $request->amount;
        $payment->membership = 0;
        $payment->payment_id = $request->payment_id;
        $payment->status = 1;

        if($payment->save()){
            return response()->json([
                'errorMessage' => null,
                'data' => $payment,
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

        //print_r($request->all());
    }

    public function getUserToken(){
        
        $userId = auth()->id(); 
        $userPayment =  Payment::where('user_id',$userId)->where('status',"1")->sum('number_token');
        $bookingPayment =  Booking::where('user_id',$userId)->sum('number_token');
        $otalBooking = $userPayment - $bookingPayment;

        if ($otalBooking > 0) {
            return response()->json([
                'errorMessage' => null,
                'data' => $otalBooking,
                'errors' => null
            ], 200);
        } else {
            return response()->json([
                'errorMessage' => null,
                'data' => 0,
                'errors' => null
            ], 200);
        }

        
    }
}
