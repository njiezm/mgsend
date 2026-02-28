<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailController;

Route::get('/', [EmailController::class, 'showForm']);
Route::post('/send-email', [EmailController::class, 'sendEmail'])->name('send.email');