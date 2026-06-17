<?php

use App\Http\Controllers\AttemptController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ---- public auth ----
Route::post('/api/login', [AuthController::class, 'login']);
Route::get('/api/me', [AuthController::class, 'me']);

// ---- authenticated API (session + CSRF via web middleware) ----
Route::middleware('auth')->prefix('api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/quizzes', [QuizController::class, 'index']);
    Route::post('/quizzes', [QuizController::class, 'store']);
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show']);
    Route::put('/quizzes/{quiz}', [QuizController::class, 'update']);
    Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy']);
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'addQuestion']);
    Route::delete('/questions/{question}', [QuizController::class, 'deleteQuestion']);

    Route::post('/quizzes/{quiz}/assign', [AttemptController::class, 'assign']);
    Route::get('/my-attempts', [AttemptController::class, 'mine']);
    Route::get('/quizzes/{quiz}/take', [AttemptController::class, 'take']);
    Route::post('/quizzes/{quiz}/submit', [AttemptController::class, 'submit']);
    Route::get('/results', [AttemptController::class, 'results']);

    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::delete('/users/{user}', [UserController::class, 'destroy']);

    Route::get('/export/results', [ExportController::class, 'results']);
});

// ---- SPA shell (everything except /api, /build, /storage) ----
Route::get('/{any?}', fn () => view('app'))->where('any', '^(?!api|build|storage).*$');
