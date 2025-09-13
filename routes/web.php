<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\LuckyGameController;

Route::get('/', [RegisterController::class, 'registerForm'])->name('main');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::middleware('link')->group(function() {
    Route::get('/dashboard/{token}', [LinkController::class, 'dashboard'])->name('dashboard');
    Route::post('/generate-link', [LinkController::class, 'generateLink'])->name('generate-link');
    Route::post('/destroy-link', [LinkController::class, 'destroyLink'])->name('destroy-link');
    Route::get('/link/{token}/history', [LuckyGameController::class, 'history']);
    Route::post('/link/{token}/lucky-game', [LuckyGameController::class, 'play']);
});

