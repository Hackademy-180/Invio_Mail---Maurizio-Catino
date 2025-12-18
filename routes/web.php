<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');

// Invio mail

Route::get('/contact-us', [PublicController::class, 'contact_us'])->name('contact_us');

Route::post('/send', [PublicController::class, 'send_email'])->name('send_email');