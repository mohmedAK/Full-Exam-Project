<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ExamController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

Route::middleware(['auth'])->group(function () {
    Route::get('/exams/{exam}/pdf-download', [ExamController::class, 'pdf'])->name('exams.pdf-download');
});
