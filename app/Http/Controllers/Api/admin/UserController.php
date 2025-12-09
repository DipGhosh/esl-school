<?php

namespace App\Http\Controllers\Api\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseSchedule;
use App\Models\User;
class UserController extends Controller
{
    public function index()
    {
        

        $courses = User::where('user_role','user')->orderBy('id','desc')->paginate(15);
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

    public function adminUsers()
    {
        

        $courses = User::where('user_role','admin')->orderBy('id','desc')->paginate(15);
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
