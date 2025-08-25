<?php

use App\Http\Controllers\Api\AuthController;
use GPBMetadata\Google\Api\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'getUser']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/company', [App\Http\Controllers\Api\CompanyController::class, 'show'])->middleware('auth:sanctum');
Route::post('/attendance/checkin', [App\Http\Controllers\Api\AttendanceController::class, 'checkin'])->middleware('auth:sanctum');
Route::post('/attendance/checkout', [App\Http\Controllers\Api\AttendanceController::class, 'checkout'])->middleware('auth:sanctum');
Route::get('/attendance/is-checked-in', [App\Http\Controllers\Api\AttendanceController::class, 'isCheckedIn'])->middleware('auth:sanctum');
Route::post('/update-profile', [AuthController::class, 'updateProfile'])->middleware('auth:sanctum');
Route::apiResource('/api-permissions', App\Http\Controllers\Api\PermissionController::class)->middleware('auth:sanctum');
Route::apiResource('/api-notes', App\Http\Controllers\Api\NoteController::class)->middleware('auth:sanctum');
Route::post('/update-fcm-token', [App\Http\Controllers\Api\AuthController::class, 'updateFcmToken'])->middleware('auth:sanctum');
Route::get('/attendance', [App\Http\Controllers\Api\AttendanceController::class, 'index'])->middleware('auth:sanctum');
Route::get('/notification', [App\Http\Controllers\Api\NotificationController::class, 'getNotification'])->middleware('auth:sanctum');
Route::post('/read-notification/{id}', [App\Http\Controllers\Api\NotificationController::class, 'readNotification'])->middleware('auth:sanctum');

// Tambahkan untuk testing
Route::get('/test-notification/{userId}', function($userId) {
    $permissionController = new App\Http\Controllers\Api\PermissionController();
    $result = $permissionController->sendNotificationToUser($userId, 'Test notification message');
    
    if ($result) {  
        return response()->json(['message' => 'Notification sent successfully']);
    } else {
        return response()->json(['message' => 'Failed to send notification'], 500);
    }
});