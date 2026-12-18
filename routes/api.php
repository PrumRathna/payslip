<?php

use App\Http\Controllers\Auth\TokenController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::post('/token', [TokenController::class, 'store'])
    ->middleware('throttle:6,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('employees', EmployeeController::class);
    Route::get('/employee', [EmployeeController::class, 'index']);
});
