<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\NiubizWebhookController;
use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\ServiceTypeController;
use App\Http\Controllers\Api\Admin\TimeSlotController;

// Public
Route::get('time-slots', [BookingController::class,'availableTimeSlots']);
Route::post('bookings', [BookingController::class,'store']);
Route::get('bookings/{id}', [BookingController::class,'show']);
Route::post('webhooks/niubiz', [NiubizWebhookController::class,'handle']); // Public webhook endpoint

// Admin auth
Route::prefix('admin')->group(function(){
    Route::post('login', [AuthController::class,'login']);
    Route::middleware(['auth:sanctum','is_admin'])->group(function(){
        Route::post('logout',[AuthController::class,'logout']);
        Route::apiResource('service-types', ServiceTypeController::class);
        Route::apiResource('time-slots', TimeSlotController::class);
    });
});
