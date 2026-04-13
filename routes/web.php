<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PomodoroController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::get('/auth/user', [AuthController::class, 'user']);

// Protected API routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/api/dashboard/stats', [DashboardController::class, 'stats']);

    // Attendance
    Route::get('/api/attendances', [AttendanceController::class, 'index']);
    Route::post('/api/attendances', [AttendanceController::class, 'store']);
    Route::put('/api/attendances/{attendance}', [AttendanceController::class, 'update']);
    Route::delete('/api/attendances/{attendance}', [AttendanceController::class, 'destroy']);
    Route::get('/api/attendances/stats', [AttendanceController::class, 'stats']);

    // Pomodoro
    Route::get('/api/pomodoro', [PomodoroController::class, 'index']);
    Route::post('/api/pomodoro', [PomodoroController::class, 'store']);
    Route::get('/api/pomodoro/stats', [PomodoroController::class, 'stats']);

    // Notes
    Route::get('/api/notes', [NoteController::class, 'index']);
    Route::post('/api/notes', [NoteController::class, 'store']);
    Route::put('/api/notes/{note}', [NoteController::class, 'update']);
    Route::delete('/api/notes/{note}', [NoteController::class, 'destroy']);

    // Tasks
    Route::get('/api/tasks', [TaskController::class, 'index']);
    Route::post('/api/tasks', [TaskController::class, 'store']);
    Route::put('/api/tasks/{task}', [TaskController::class, 'update']);
    Route::delete('/api/tasks/{task}', [TaskController::class, 'destroy']);
});
