<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\LowonganApiController;

Route::prefix('v1')->group(function () {

    // Login API
    Route::post('/login', [AuthApiController::class, 'login']);

    // Lowongan publik
    Route::get('/lowongan', [LowonganApiController::class, 'index']);
    Route::get('/lowongan/{lowongan}', [LowonganApiController::class, 'show']);

    // Route yang membutuhkan token
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthApiController::class, 'logout']);

        Route::get('/user', function (Request $request) {
            return response()->json([
                'success' => true,
                'data' => $request->user(),
            ]);
        });

        // CRUD Lowongan
        Route::post('/lowongan', [LowonganApiController::class, 'store']);
        Route::put('/lowongan/{lowongan}', [LowonganApiController::class, 'update']);
        Route::patch('/lowongan/{lowongan}', [LowonganApiController::class, 'update']);
        Route::delete('/lowongan/{lowongan}', [LowonganApiController::class, 'destroy']);
    });
});
