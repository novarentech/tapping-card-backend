<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuardiantController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('me', 'profile');
        Route::post('logout', 'logout');
        Route::post('refresh', 'refresh');
    });
    Route::put('me', [UserController::class, 'profileUpdate']);
    Route::get('students/search', [StudentController::class, 'search']);
    Route::get('guardiants/search', [GuardiantController::class, 'search']);
    Route::apiResource('students', StudentController::class);
    Route::apiResource('guardiants', GuardiantController::class);
    Route::apiResource('users', UserController::class);
});
