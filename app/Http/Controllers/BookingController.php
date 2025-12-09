<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CourseSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class BookingController extends Controller
{
    // Store booking
    public function store(Request $request)
    {
        $request->validate([
           // 'user_id'            => 'required|integer|exists:users,id',
            'schedule_id' => 'required|integer|exists:course_schedules,id',
        ]);
        $userId = auth()->id(); 
        // Prevent duplicate booking (same user + same schedule)
        $exists = Booking::where('user_id', $userId)
                        ->where('course_schedules_id', $request->schedule_id)
                        ->exists();
                        
        
        // if ($exists) {
        //     //return response()->json(['message' => 'You already booked this class!'], 409);
        //     return response()->json([
        //         'errorMessage' => "Booking Already exists.",
        //         'data' => null,
        //         'errors' => null
        //     ], 200);
        // }

        $bookingSchedule = CourseSchedule::find($request->schedule_id);
        $bookingSchedule->no_of_users;
        $bookingCount = Booking::where('course_schedules_id', $request->schedule_id)->count();
        if($bookingCount <= $bookingSchedule->no_of_users){

            $booking =  new Booking;
            $booking->user_id = $userId;
            $booking->course_schedules_id = $request->schedule_id;
            $booking->course_id	 = $request->course_id;
            $booking->number_token = $request->credits;
            $booking->save();
            
            return response()->json([
                    'errorMessage' => null,
                    'data' => $booking,
                    'errors' => null
                ], 200);
        }
        else{
            return response()->json([
                'errorMessage' => "Maximum booking limit reached.",
                'data' => null,
                'errors' => null
            ], 200);
        }
        // $booking = Booking::create([
        //     'user_id'            => $userId,
        //     'course_schedules_id' => $request->schedule_id,
        // ]);

        
    }

    // Get all bookings
    public function index()
    {
        //return response()->json(Booking::all(), 200);
        $courses = Booking::with(['course','schedule'])->paginate(15);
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
