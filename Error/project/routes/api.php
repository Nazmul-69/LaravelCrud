<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataAuthController;
use App\Http\Controllers\EmployeeController;

// Public routes
Route::post('user/register', [DataAuthController::class, 'register']);
Route::post('user/login', [DataAuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user/profile', [DataAuthController::class, 'profile']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('user/logout', [DataAuthController::class, 'logout']);
    Route::get('users', [DataAuthController::class, 'getAllUsers']);

    // Employee Routes
    Route::get('employees', [EmployeeController::class, 'index']);
    Route::post('employees', [EmployeeController::class, 'store']);
    Route::get('employees/{id}', [EmployeeController::class, 'show']);
    Route::put('employees/{id}', [EmployeeController::class, 'update']);
    Route::delete('employees/{id}', [EmployeeController::class, 'destroy']);
});



