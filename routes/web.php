<?php

use App\Http\Controllers\BookingController;

Route::get('/', [BookingController::class, 'index']);
Route::post('/pay', [BookingController::class, 'pay'])->name('pay');
Route::get('/success', [BookingController::class, 'success']);
Route::get('/admin', [BookingController::class, 'admin']);