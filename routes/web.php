<?php

use App\Http\Controllers\AttemptController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('quizzes', QuizController::class);

Route::get('quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
Route::post('quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');
Route::get('quizzes/{quiz}/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
Route::put('quizzes/{quiz}/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
Route::delete('quizzes/{quiz}/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

Route::get('quizzes/{quiz}/attempt', [AttemptController::class, 'start'])->name('attempts.start');
Route::post('quizzes/{quiz}/attempt', [AttemptController::class, 'submit'])->name('attempts.submit');
Route::get('attempts/{attempt}/result', [AttemptController::class, 'result'])->name('attempts.result');
