<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Web\CourseController;
use App\Http\Controllers\Web\StudentController;

// Home Page
Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/courses/search', [CourseController::class, 'search'])
    ->name('courses.search');

    Route::resource('courses', CourseController::class);

    Route::get('/courses/{course}/delete', [CourseController::class, 'delete'])
    ->name('courses.delete');

    Route::get('/students/data', [StudentController::class, 'data'])
    ->name('students.data');

    Route::resource('students', StudentController::class)
    ->only(['index', 'create', 'store']);

});