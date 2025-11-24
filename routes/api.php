<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\GuardiantController;
use App\Http\Controllers\PickController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::post('tap-in', [PickController::class, 'tapIn']);
Route::post('card/activate', [CardController::class, 'activate']);
Route::get('export/excel', [PickController::class, 'excel']);
Route::get('export/pdf', [PickController::class, 'pdf']);
Route::middleware('auth')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('me', 'profile');
        Route::post('logout', 'logout');
        Route::post('refresh', 'refresh');
    });
    Route::get('dashboard', [PickController::class, 'dashboard']);
    Route::get('picks', [PickController::class, 'picks']);
    Route::get('students/search', [StudentController::class, 'search']);
    Route::get('guardiants/search', [GuardiantController::class, 'search']);
    Route::post('picks/resend/{pick}', [PickController::class, 'resend']);
    Route::post('card/activate/{guardiant}', [CardController::class, 'reserveCard']);
    Route::post('card/deactivate/{guardiant}', [CardController::class, 'deactivate']);
    Route::put('me', [UserController::class, 'profileUpdate']);
    Route::apiResource('students', StudentController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('guardiants', GuardiantController::class);
});
