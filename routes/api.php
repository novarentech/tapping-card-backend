<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuardiantController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth')->group(function () {
    Route::get('me', [AuthController::class, 'profile']);
    Route::put('me', [UserController::class, 'update']);
    Route::apiResource('users', UserController::class)->except('update');
    Route::apiResource('students', StudentController::class);
    Route::apiResource('guardiants', GuardiantController::class);
});
