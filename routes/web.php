<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Guest routes (only accessible when logged out)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (only accessible when logged in)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Workshop 5 Fetch routes (MUST come BEFORE Route::resource)
    Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');

    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);
});
