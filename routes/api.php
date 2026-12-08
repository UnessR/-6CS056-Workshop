<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    Route::name('api.')->group(function () {
        Route::apiResource('students', StudentController::class);
        Route::apiResource('courses', CourseController::class);
    });

    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
