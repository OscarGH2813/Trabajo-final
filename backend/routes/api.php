<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\RoutineController;

// -----------------
// Rutas públicas
// -----------------
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// -----------------
// Rutas protegidas (auth:sanctum)
// -----------------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('exercises', ExerciseController::class);
    Route::apiResource('routines', RoutineController::class);

    Route::get('/my-routines', [RoutineController::class, 'myRoutines']);
});
