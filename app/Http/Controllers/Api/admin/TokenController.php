<?php

namespace App\Http\Controllers\Api\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserCreditToken;

class TokenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = UserCreditToken::paginate(15);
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $courses = UserCreditToken::find($id);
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

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $courses = UserCreditToken::find($id);
        if(!$courses){
            return response()->json([
                'errorMessage' => "No data found.",
                'data' => null,
                'errors' => null
            ], 404);

        }
        $courses->token_credit = $request->token_credit;
        $courses->token_expiry = $request->token_expiry;
        $courses->token_title = $request->token_title;
        if($courses->save()){
            return response()->json([
                'errorMessage' => null,
                'data' => $courses,
                'errors' => null
            ], 200);
        }

         return response()->json([
                'errorMessage' => "There is an error.Please try again.",
                'data' => null,
                'errors' => null
            ], 404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
