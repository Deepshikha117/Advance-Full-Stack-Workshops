<?php

use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('students', StudentController::class);

// Uncomment when we create the Course controller
// Route::apiResource('courses', \App\Http\Controllers\Api\CourseController::class);