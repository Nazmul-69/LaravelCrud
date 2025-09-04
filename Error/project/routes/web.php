<?php

use Illuminate\Support\Facades\Route;

// Public pages
Route::view('/login', 'login');
Route::view('/register', 'register');
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/admin/profile', [DataAuthController::class, 'showProfile'])->name('admin.profile');
});


// Employee pages
Route::view('/employees', 'employees.index');
Route::view('/employees/create', 'employees.create');
Route::get('/employees/edit/{id}', function ($id) {
    return view('employees.edit', ['id' => $id]);
});
