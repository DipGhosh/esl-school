<?php

namespace App\Http\Controllers\Api\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseSchedule;
use App\Services\ZoomService;
class ClassScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        

        $courses = CourseSchedule::with(['course'])->orderBy('id','desc')->paginate(15);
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
        $courses = new CourseSchedule;
        
        $courses->course_id = $request->id;
       // $courses->number_token = $request->token;
        $courses->title = $request->title;
        $courses->schedule_time = date('Y-m-d H:i:s', strtotime($request->date));
        $courses->no_of_users = $request->no_of_users;
        $zoom = new ZoomService();
        $meetingPayload = array('title' => $request->title, 'date' => date('Y-m-d H:i:s', strtotime($request->date)));
        $meeting = json_decode($zoom->createMeeting($meetingPayload));
       // print_r(value: ($meeting->details));
        if($meeting->status == 'Success'){

            $courses->meeting_id = $meeting->details->id;
            $courses->meeting_uuid = $meeting->details->uuid;
            $courses->meeting_link = $meeting->details->join_url;
            $courses->meeting_start = $meeting->details->start_url;
            $courses->meeting_reponse = json_encode($meeting->details);
            

        }
        //print_r($meeting);
       // die();

        //return response()->json($meeting);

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
        $courses = CourseSchedule::find($id);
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
        $courses = CourseSchedule::find($id);
        $courses->course_id = $request->course_id;
       // $courses->number_token = $request->token;
        $courses->title = $request->title;
        $courses->no_of_users = $request->no_of_users;
        $courses->schedule_time = date('Y-m-d H:i:s', strtotime($request->date));

        $zoom = new ZoomService();
        if($courses->meeting_link == null){
            $meetingPayload = array('meeting_id' => $courses->meeting_id,'title' => $request->title, 'date' => date('Y-m-d H:i:s', strtotime($request->date)));
            $meeting = json_decode($zoom->createMeeting($meetingPayload));
        // print_r(value: ($meeting->details));
            if($meeting->status == 'Success'){

                $courses->meeting_id = $meeting->details->id;
                $courses->meeting_uuid = $meeting->details->uuid;
                $courses->meeting_link = $meeting->details->join_url;
                $courses->meeting_start = $meeting->details->start_url;
                $courses->meeting_reponse = json_encode($meeting->details);
                

            }

        }
        else{
            $meetingPayload = array('meeting_id' => $courses->meeting_id,'title' => $request->title, 'date' => date('Y-m-d H:i:s', strtotime($request->date)));
            $meeting = json_decode($zoom->editMeeting($meetingPayload));
            
            if($meeting->status == 'Success'){

                // $courses->meeting_id = $meeting->details->id;
                // $courses->meeting_uuid = $meeting->details->uuid;
                // $courses->meeting_link = $meeting->details->join_url;
                // $courses->meeting_start = $meeting->details->start_url;
                // $courses->meeting_reponse = json_encode($meeting->details);
                

            }

        }
        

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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getByDate(Request $request)
{
    $date = $request->query('date');

    $classes = CourseSchedule::select(
            'course_schedules.*',
            'courses.course_title',
            'courses.course_color'
        )
        ->join('courses', 'course_schedules.course_id', '=', 'courses.id')
        ->whereDate('course_schedules.schedule_time', $date)
        ->orderBy('course_schedules.id', 'desc')
        ->get();

    return response()->json([
        'errorMessage' => null,
        'data' => $classes,
        'errors' => null
    ], 200);
}


}
// In ClassScheduleController or a UserClassScheduleController
/* public function userIndex()
{
    $userId = Auth::id(); // returns the currently logged-in user's ID

    $courses = CourseSchedule::with('course')
                ->where('user_id', $userId) // only this user's courses
                ->orderBy('id', 'desc')
                ->paginate(15);

    if($courses->isEmpty()){
        return response()->json([
            'errorMessage' => "No data found.",
            'data' => [],
            'errors' => null
        ], 404);
    }

    return response()->json([
        'errorMessage' => null,
        'data' => $courses,
        'errors' => null
    ], 200);
} */
