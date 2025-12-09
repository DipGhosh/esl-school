<?php

namespace App\Http\Controllers\API\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class ProfileController extends Controller
{
    //

    public function getUser(){
       $userId = auth()->id(); 

      $courses = User::find($userId);
        if(!$courses){
            return response()->json([
                'errorMessage' => "No data found.",
                'data' => null,
                'errors' => null
            ], 404);

        }

        return response()->json([
                'errorMessage' => null,
                'data' => $courses,
                'errors' => null
            ], 200);

    }

    public function getUserSave(Request $request){
        
        $userId = auth()->id(); 
        $courses = User::find($userId);
        if($request->password != ''){
          $courses->password =  Hash::make($request->password);
        }
        $courses->name = $request->name;
        if(!$courses->save()){
            return response()->json([
                'errorMessage' => "No data found.",
                'data' => null,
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
