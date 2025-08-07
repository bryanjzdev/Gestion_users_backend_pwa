<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\MembershipController;
use App\Http\Controllers\Api\ClasesController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\PaymentController;

// Rutas de autenticación
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas por autenticación
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Rutas para Usuarios
    Route::apiResource('users', UserController::class);

    // Rutas para Membresías
    Route::apiResource('memberships', MembershipController::class);

    // Rutas para Clases
    Route::apiResource('clases', ClasesController::class);

    // Rutas para Asistencias
    Route::apiResource('attendances', AttendanceController::class);

    // Rutas para Pagos
    Route::apiResource('payments', PaymentController::class);
});