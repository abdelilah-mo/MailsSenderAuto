<?php

use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmailController::class, 'index'])->name('dashboard');
Route::post('/send-emails', [EmailController::class, 'sendEmails'])->name('send.emails');
