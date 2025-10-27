<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PegawaiApiController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Authentication routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    
    // Pegawai (Employee) resource routes
    Route::apiResource('pegawai', PegawaiApiController::class);
    
    // Additional custom routes for Pegawai
    Route::get('/pegawai/search/{query}', [PegawaiApiController::class, 'search']);
    Route::get('/pegawai/by-divisi/{divisi}', [PegawaiApiController::class, 'getByDivisi']);
    Route::get('/pegawai/by-jabatan/{jabatan}', [PegawaiApiController::class, 'getByJabatan']);
});

// Health check route
Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'API Dinas Pekerjaan Umum is running',
        'timestamp' => now()->toISOString()
    ]);
});

/*
|--------------------------------------------------------------------------
| API Route Documentation
|--------------------------------------------------------------------------
|
| Available API Endpoints:
|
| Authentication:
| POST   /api/auth/login       - User login
| POST   /api/auth/register    - User registration  
| POST   /api/auth/logout      - User logout (authenticated)
| GET    /api/auth/user        - Get authenticated user info
|
| Pegawai Management:
| GET    /api/pegawai          - Get all employees
| GET    /api/pegawai/{id}     - Get specific employee
| POST   /api/pegawai          - Create new employee
| PUT    /api/pegawai/{id}     - Update employee
| DELETE /api/pegawai/{id}     - Delete employee
|
| Advanced Pegawai Routes:
| GET    /api/pegawai/search/{query}           - Search employees by name/nik
| GET    /api/pegawai/by-divisi/{divisi}       - Get employees by division
| GET    /api/pegawai/by-jabatan/{jabatan}     - Get employees by position
|
| Utility:
| GET    /api/health           - API health check
|
*/