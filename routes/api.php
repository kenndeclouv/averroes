<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\StudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Averroes Digital Islamic School
|--------------------------------------------------------------------------
|
| Base URL: /api/v1/...
| Authentication: Laravel Sanctum (Bearer Token)
|
*/

Route::prefix('v1')->group(function () {
    // ----------------------------------------------------------------------
    // Public Endpoints (Accessible by Landing Page / Public)
    // ----------------------------------------------------------------------
    Route::post('auth/login', [AuthController::class, 'login'])->name('api.v1.auth.login');
    Route::get('students/statistics', [StudentController::class, 'statistics'])->name('api.v1.students.statistics');

    // ----------------------------------------------------------------------
    // Protected Endpoints (Requires X-API-KEY header OR Sanctum Bearer Token)
    // ----------------------------------------------------------------------
    Route::middleware('api.auth')->group(function () {
        // Authenticated User
        Route::get('auth/me', [AuthController::class, 'me'])->name('api.v1.auth.me');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');

        // Student Resource Endpoints
        Route::get('students', [StudentController::class, 'index'])->name('api.v1.students.index');
        Route::get('students/{identifier}', [StudentController::class, 'show'])->name('api.v1.students.show');
    });
});
