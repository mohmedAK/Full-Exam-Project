<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\ExamController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);


    // CRUD Routes
    Route::apiResource('subjects', SubjectController::class);
    Route::get('/subjects/{id}/chapters', [SubjectController::class, 'chapters']);
    Route::post('/subjects/{id}/chapters', [SubjectController::class, 'storeChapter']);
    
    Route::apiResource('questions', QuestionController::class);

    Route::apiResource('exams', ExamController::class);
    Route::post('/exams/{exam}/sync-questions', [ExamController::class, 'syncQuestions']);

});

Route::get('/exams/{id}/pdf', [ExamController::class, 'pdf']);

