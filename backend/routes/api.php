<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\PremiumController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/facebook', [AuthController::class, 'loginFacebook']);
Route::post('/login/google', [AuthController::class, 'loginGoogle']);
Route::post('/login/phone', [AuthController::class, 'loginPhone']);

// Guest Routes
Route::post('/guest/create', [App\Http\Controllers\GuestController::class, 'createGuest']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // User Preferences
    Route::post('/user/gender', [UserController::class, 'setGender']);
    Route::post('/user/mode', [UserController::class, 'setMode']);
    Route::post('/user/country', [UserController::class, 'setCountry']);
    Route::post('/user/interests', [UserController::class, 'setInterests']);
    Route::get('/user/profile', [UserController::class, 'getProfile']);
    
    // Matching
    Route::post('/match/find', [MatchController::class, 'findMatch']);
    Route::get('/match/status', [MatchController::class, 'getMatchStatus']);
    Route::post('/match/disconnect', [MatchController::class, 'disconnect']);
    Route::post('/match/usage', [MatchController::class, 'updateDailyUsage']);
    
    // Premium
    Route::get('/premium/plans', [PremiumController::class, 'getPlans']);
    Route::post('/premium/subscribe', [PremiumController::class, 'subscribe']);
    Route::get('/premium/status', [PremiumController::class, 'getStatus']);
    
    // Reports
    Route::post('/report', [App\Http\Controllers\ReportController::class, 'create']);
});

