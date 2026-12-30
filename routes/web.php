<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('students/data', [StudentController::class, 'data'])->name('students.data');
Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');

Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
