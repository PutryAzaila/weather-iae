<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('weather.dashboard'));

Route::prefix('weather-ui')->name('weather.')->group(function () {
    Route::get('/dashboard',         [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/stations',          [DashboardController::class, 'stations'])->name('stations');
    Route::get('/stations/{id}',     [DashboardController::class, 'detail'])->name('detail');
    Route::get('/compare',           [DashboardController::class, 'compare'])->name('compare');
    Route::get('/favorites',         [DashboardController::class, 'favorites'])->name('favorites');

    Route::post('/favorites',        [DashboardController::class, 'storeFavorite'])->name('favorites.store');
    Route::delete('/favorites/{id}', [DashboardController::class, 'destroyFavorite'])->name('favorites.destroy');
});
