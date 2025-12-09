<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\admin\CourseController;
use App\Http\Controllers\Api\admin\ClassScheduleController;
use App\Http\Controllers\Api\admin\UserController;
use App\Http\Controllers\Api\admin\TokenController;
use App\Http\Controllers\Api\admin\ProfileController;
use App\Http\Controllers\Api\admin\PaymentListController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Api\MemberShipTokenController;
use App\Http\Controllers\Api\PaymentSaveController;
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/admin-login', [AuthController::class, 'adminLogin']);
Route::get('/get-membership-token', [MemberShipTokenController::class, 'getTokenMemberShip']);
Route::get('/get-single-membership-token/{id}', [MemberShipTokenController::class, 'getSingleTokenMemberShip']);
Route::get('/test-meeting', [MemberShipTokenController::class, 'testMeeting']);

//Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

 Route::get('/admin-course-schedule-by-date', [ClassScheduleController::class, 'getByDate']);
// After Login routes
Route::middleware('auth:sanctum')->group(function () {

     Route::resource('admin-courses', CourseController::class);

     Route::resource('admin-user-token', TokenController::class);

     Route::resource('admin-course-schedule', ClassScheduleController::class);
    

     Route::get('/admin-courses-list', [CourseController::class, 'allList']);
     Route::get('/admin-user-list', [UserController::class, 'index']);
     Route::get('/admin-adminuser-list', [UserController::class, 'adminUsers']);
     Route::post('/logout', [AuthController::class, 'logout']);
     // Settings
     Route::get('/user-details', [ProfileController::class, 'getUser']);
     Route::post('/user-details-save', [ProfileController::class, 'getUserSave']);
     // One-time payments
    Route::post('/payment/intent', [PaymentController::class, 'createPaymentIntent']);

    // Subscriptions
    Route::get('/subscription/intent', [SubscriptionController::class, 'createIntent']);
    Route::post('/subscription', [SubscriptionController::class, 'subscribe']);
    Route::post('/book-class', [BookingController::class, 'store']);
    Route::post('/one-time-payment', action: [PaymentSaveController::class, 'oneTimePayment']);
    Route::post('/subscription-payment', action: [PaymentSaveController::class, 'subscriptionPayment']);
    Route::get('/get-payment-list', [PaymentListController::class, 'index']);
    Route::get('/user-course-schedule', [BookingController::class, 'index']);
    Route::get('/get-user-token', action: [PaymentSaveController::class, 'getUserToken']);
    Route::get('/get-user-payment-list', [PaymentListController::class, 'userPaymentList']);
     
});