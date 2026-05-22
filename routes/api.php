<?php

use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\SwaggerController;
use Illuminate\Support\Facades\Route;

Route::get('/openapi.json', [SwaggerController::class, 'openapi']);

Route::prefix('keuangan')->group(function () {
    Route::get('/mahasiswa', [KeuanganController::class, 'index']);
    Route::get('/mahasiswa/{externalId}', [KeuanganController::class, 'show']);
    Route::patch('/mahasiswa/{externalId}', [KeuanganController::class, 'update']);
    Route::put('/mahasiswa/{externalId}', [KeuanganController::class, 'update']);
    Route::post('/sync', [KeuanganController::class, 'sync']);
});
