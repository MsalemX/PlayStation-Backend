<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\RoomController;
use App\Http\Controllers\API\BookingController;
use App\Http\Controllers\API\OfferController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\AdminRoomController;
use App\Http\Controllers\API\AdminOfferController;
use App\Http\Controllers\API\AdminEventController;

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

Route::get('rooms', [RoomController::class, 'index']);
Route::get('rooms/{id}', [RoomController::class, 'show']);

Route::get('offers', [OfferController::class, 'index']);
Route::get('events', [EventController::class, 'index']);
Route::get('events/{id}', [EventController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function(){
    Route::post('auth/logout', [AuthController::class, 'logout']);

    Route::get('booking/my', [BookingController::class, 'myBookings']);
    Route::post('booking', [BookingController::class, 'store']);
    Route::get('booking/{id}', [BookingController::class, 'show']);

    // Admin routes
    Route::middleware('admin')->prefix('admin')->group(function(){
        // Rooms
        Route::get('rooms', [AdminRoomController::class, 'index']);
        Route::post('rooms', [AdminRoomController::class, 'store']);
        Route::put('rooms/{id}', [AdminRoomController::class, 'update']);
        Route::delete('rooms/{id}', [AdminRoomController::class, 'destroy']);

        // Offers & Events controllers to create similarly (AdminOfferController, AdminEventController)
        // Offers (admin) - create / update / delete
        Route::get('offers', [\App\Http\Controllers\API\OfferController::class, 'index']);
        Route::get('offers/{id}', [\App\Http\Controllers\API\OfferController::class, 'show']);
        Route::post('offers', [\App\Http\Controllers\API\OfferController::class, 'store']);
        Route::put('offers/{id}', [\App\Http\Controllers\API\OfferController::class, 'update']);
        Route::delete('offers/{id}', [\App\Http\Controllers\API\OfferController::class, 'destroy']);

        // Events (admin) - create / update / delete
        Route::get('events', [\App\Http\Controllers\API\EventController::class, 'index']);
        Route::get('events/{id}', [\App\Http\Controllers\API\EventController::class, 'show']);
        Route::post('events', [\App\Http\Controllers\API\EventController::class, 'store']);
        Route::put('events/{id}', [\App\Http\Controllers\API\EventController::class, 'update']);
        Route::delete('events/{id}', [\App\Http\Controllers\API\EventController::class, 'destroy']);
        
        // Users (admin) - manage users
        Route::get('users', [\App\Http\Controllers\API\AdminUserController::class, 'index']);
        Route::get('users/{id}', [\App\Http\Controllers\API\AdminUserController::class, 'show']);
        Route::put('users/{id}', [\App\Http\Controllers\API\AdminUserController::class, 'update']);
        Route::delete('users/{id}', [\App\Http\Controllers\API\AdminUserController::class, 'destroy']);
    });
});
