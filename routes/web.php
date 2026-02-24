<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AllergeenController;

Route::get('/', fn() => view('home'))->name('home');

Route::get('/allergenen', [AllergeenController::class, 'index'])->name('allergenen.index');
Route::get('/leverancier/{productId}', [AllergeenController::class, 'leverancier'])->name('leverancier.show');