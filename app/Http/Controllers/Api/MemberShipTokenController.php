<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserCreditToken;
use App\Services\ZoomService;
class MemberShipTokenController extends Controller
{
    
    public function getTokenMemberShip(){

        $courses = UserCreditToken::get();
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

     public function getSingleTokenMemberShip(Request $request,$id){

        $courses = UserCreditToken::find($id);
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

    public function testMeeting(){
        $zoom = new ZoomService();
        $meeting = $zoom->createMeeting("Team Sync Demo");

        return response()->json($meeting);
    }

}
