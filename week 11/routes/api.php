<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Sprint 09: JWT Authentication
|--------------------------------------------------------------------------
|
| Task 01 : POST /api/login  → AuthController@login  (publik)
| Task 02 : /api/programs     → ProgramController    (dilindungi JWT)
|
*/

// ── Public routes (tidak perlu token) ───────────────────────────────────
Route::post('/login', [AuthController::class, 'login']);

// ── Protected routes (memerlukan JWT token yang valid) ──────────────────
Route::middleware('jwt.auth')->group(function (): void {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Programs - Task 02
    Route::get('/programs',          [ProgramController::class, 'index']);
    Route::post('/programs',         [ProgramController::class, 'store']);
    Route::put('/programs/{id}',     [ProgramController::class, 'update']);
    Route::delete('/programs/{id}',  [ProgramController::class, 'destroy']);
});
