<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ProcurementRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('requests.index'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('requests', ProcurementRequestController::class)
        ->parameters(['requests' => 'procurementRequest']);

    Route::post('/requests/{procurementRequest}/offers', [OfferController::class, 'store'])
        ->name('offers.store');
    Route::patch('/offers/{offer}/accept', [OfferController::class, 'accept'])
        ->name('offers.accept');
    Route::patch('/offers/{offer}/reject', [OfferController::class, 'reject'])
        ->name('offers.reject');
});
