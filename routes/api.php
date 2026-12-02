<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/layanan', [ServiceController::class, 'index']);
    Route::put('/layanan/{id}/syarat', [ServiceController::class, 'updateRequirements']);

    Route::get('/pengajuan', [SubmissionController::class, 'index']);
    Route::post('/pengajuan', [SubmissionController::class, 'store']);
    Route::post('/pengajuan/{id}/revisi', [SubmissionController::class, 'reuploadRevision']);
    Route::post('/pengajuan/{id}/kembalikan', [SubmissionController::class, 'returnForRevision']);
    Route::post('/pengajuan/{id}/verifikasi', [SubmissionController::class, 'verify']);
    Route::post('/pengajuan/{id}/sahkan', [SubmissionController::class, 'sign']);

    Route::get('/laporan', [ReportController::class, 'index']);
});
