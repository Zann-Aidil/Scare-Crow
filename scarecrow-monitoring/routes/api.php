<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DetectionController;

/*
|--------------------------------------------------------------------------
| API Routes - Scarecrow Monitoring System
|--------------------------------------------------------------------------
| ESP32 → POST /api/detections   (kirim data deteksi)
| ESP32 → POST /api/heartbeat    (kirim status perangkat tiap 30 detik)
| Dashboard → GET /api/detections  (ambil riwayat)
| Dashboard → GET /api/device-status/{id}
*/

// Deteksi gerakan dari ESP32
Route::post('/detections', [DetectionController::class, 'store']);
Route::get('/detections', [DetectionController::class, 'index']);

// Heartbeat dari ESP32
Route::post('/heartbeat', [DetectionController::class, 'heartbeat']);

// Status perangkat untuk dashboard
Route::get('/device-status/{deviceId}', [DetectionController::class, 'deviceStatus']);
