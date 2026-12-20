<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\LowonganController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);

        Route::get('lowongan', [LowonganController::class, 'index']);
        Route::get('lowongan/{lowongan}', [LowonganController::class, 'show']);

        Route::post('lowongan', [LowonganController::class, 'store'])->middleware('role:perusahaan');
        Route::put('lowongan/{lowongan}', [LowonganController::class, 'update'])->middleware('role:admin,perusahaan');
        Route::delete('lowongan/{lowongan}', [LowonganController::class, 'destroy'])->middleware('role:admin,perusahaan');

        Route::post('lowongan/{lowongan}/lamar', [LowonganController::class, 'lamar'])->middleware('role:pelamar');
    });
});