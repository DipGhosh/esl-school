<?php

namespace App\Http\Controllers\Api\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::paginate(15);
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
        $courses = new Course;
        
        $courses->course_title = $request->course_title;
        $courses->status = $request->status;
        $courses->course_color = $request->color;
        $courses->number_token = $request->token;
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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $courses = Course::find($id);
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
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $courses = Course::find($id);
        if(!$courses){
            return response()->json([
                'errorMessage' => "No data found.",
                'data' => null,
                'errors' => null
            ], 404);

        }
        $courses->course_title = $request->course_title;
        $courses->status = $request->status;
        $courses->course_color = $request->course_color;
        $courses->number_token = $request->number_token;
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

    public function allList(){
        $courses = Course::orderBy('course_title','ASC')->get();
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
