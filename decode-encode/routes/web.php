<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;


Route::get('/qr-form', [QrCodeController::class, 'showForm'])->name('qr.form');
Route::post('/qr-generate', [QrCodeController::class, 'generate'])->name('qr.generate');



Route::get('/', function () {
    return view('welcome');
});
