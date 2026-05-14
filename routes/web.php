<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Köhnə dashboard route-nu sil, yalnız bunu saxla:
    Route::get('/dashboard', [TransactionController::class, 'index'])->name('dashboard');
    Route::post('/finance/store', [TransactionController::class, 'store'])->name('finance.store');
});

require __DIR__. '/auth.php';