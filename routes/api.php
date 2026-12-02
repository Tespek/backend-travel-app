<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;


/*
|--------------------------------------------------------------------------
| API Routes (Public - Tidak butuh login)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);


Route::get('/cities', [CityController::class, 'index']);
Route::get('/schedules/search', [ScheduleController::class, 'search']);
Route::get('/schedules/{id}/booked-seats', [BookingController::class, 'bookedSeats']);

/*
|--------------------------------------------------------------------------
| API Routes (Protected - Butuh Login / Bearer Token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    
    // Logout & Get Profile
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);

    // Booking
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    
    // Payment Midtrans
    Route::post('/payment/create', [PaymentController::class, 'createTransaction']);
    Route::post('/payment/status', [PaymentController::class, 'updateStatus']);
    Route::get('/driver/schedule', [BookingController::class, 'driverSchedule']);
    Route::get('/driver/schedule/{scheduleId}/passengers', [BookingController::class, 'driverPassengers']);
    Route::patch('/bookings/{id}/pickup-status', [BookingController::class, 'updatePickupStatus']);

    // Contoh Route Khusus Customer
    Route::get('/driver/schedule/history', [BookingController::class, 'driverScheduleHistory']);

    // Route Khusus Customer
    Route::middleware('role:customer')->prefix('customer')->group(function () {
        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Halo Customer, ini dashboard kamu!']);
        });
    });

    // Contoh Route Khusus Driver
    Route::middleware('role:driver')->prefix('driver')->group(function () {
        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Halo Driver, ini dashboard kamu!']);
        });
    });
    Route::patch('/driver/schedule/{scheduleId}/status', [BookingController::class, 'updateScheduleStatus']);


    // Contoh Route Khusus Admin Travel
    Route::middleware('role:admin_travel')->prefix('admin-travel')->group(function () {
        Route::get('/dashboard', function () {
            return response()->json(['message' => 'Halo Admin Travel, ini dashboard kamu!']);
        });
    });

});