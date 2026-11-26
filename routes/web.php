<?php

use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/prehled', [TripController::class, 'dashboard'])->name('dashboard');
    Route::get('/moje-cesty', [TripController::class, 'index'])->name('trips.index');
    Route::post('/moje-cesty', [TripController::class, 'store'])->name('trips.store');
    Route::get('/moje-cesty/{trip}', [TripController::class, 'show'])->name('trips.show');
    Route::post('/moje-cesty/{trip}/vydaje', [TripController::class, 'storeExpense'])->name('expenses.store');
});

require __DIR__.'/auth.php';
