<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DeviceLogController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Terbuka tanpa auth (ideal untuk perangkat ESP32 sederhana)
Route::post('/sensor-log', [DeviceLogController::class, 'store']);
Route::get('/latest-data', [DeviceLogController::class, 'latestData']);
