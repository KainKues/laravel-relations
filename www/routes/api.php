<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LessonController;

Route::get('/courses',[CourseController::class, 'index']);
Route::get('/students',[StudentController::class, 'index']);
Route::get('/lessons',[LessonController::class, 'index']);