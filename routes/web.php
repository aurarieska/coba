<?php 

use App\Http\Controllers\HelperController;

Route::get('/rupiah', [HelperController::class, 'toRupiah']);
Route::get('/number', [HelperController::class, 'toNumber']);
Route::get('/random-string', [HelperController::class, 'randomString']);
Route::get('/token', [HelperController::class, 'token']);
Route::get('/kirim-telegram', [HelperController::class, 'sendTelegram']);
