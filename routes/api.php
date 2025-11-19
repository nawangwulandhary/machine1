<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProcessPaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DeviceController;

// 1. Route untuk memulai transaksi
Route::post('/process-payment', ProcessPaymentController::class);

// 2. Route Webhook Midtrans (Wajib diakses publik)
Route::post('/midtrans/notification', [NotificationController::class, 'handle']);

// 3. Route API Polling untuk ESP32
Route::get('/v1/control/status/{device_id}', [DeviceController::class, 'getControlStatus']);