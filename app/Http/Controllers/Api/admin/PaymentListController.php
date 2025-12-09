<?php

namespace App\Http\Controllers\Api\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
class PaymentListController extends Controller
{
    //

    public function index(){
        $courses = Payment::with(['user','tokenPlan'])->orderBy('id','desc')->paginate(15);
        if(!$courses){
            return response()->json([
                'errorMessage' => "No data found.",
                'data' => $courses,
                'errors' => null
            ], 404);

        }

        return response()->json([
                'errorMessage' => null,
                'data' => $courses,
                'errors' => null
            ], 200);
    }

    public function userPaymentList(){
        $userId = auth()->id(); 
        $courses = Payment::with(['user','tokenPlan'])->orderBy('id','desc')
        ->where( 'status',"1")
        ->where('user_id',$userId)
        ->paginate(15);
        if(!$courses){
            return response()->json([
                'errorMessage' => "No data found.",
                'data' => $courses,
                'errors' => null
            ], 404);

        }

        return response()->json([
                'errorMessage' => null,
                'data' => $courses,
                'errors' => null
            ], 200);
    }
}
