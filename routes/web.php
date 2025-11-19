<?php

use App\Http\Controllers\ProcessPaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products');


Route::post('/process-payment', ProcessPaymentController::class)
    ->name('process.payment');

Route::get('/process-payment', function () {
    return view('pay'); // tampilan form jika perlu
})->name('process.payment.form');
