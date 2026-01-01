<?php

declare(strict_types=1);

use App\Interfaces\Http\Student\Controllers\StudentController;
use App\Interfaces\Http\Teacher\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::post('/students', [StudentController::class, 'store']);
Route::get('/students/{id}', [StudentController::class, 'show']);

Route::post('/teachers', [TeacherController::class, 'store']);
Route::get('/teachers/{id}', [TeacherController::class, 'show']);
