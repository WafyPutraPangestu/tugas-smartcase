<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Maintenance\DashboardController;
use App\Http\Controllers\Maintenance\TiketController;
use App\Http\Controllers\Maintenance\ProfileController;

Route::middleware(['auth', 'maintenance'])->prefix('maintenance')->name('maintenance.')->group(function () {
  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
  Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
  Route::get('/tiket/{id}', [TiketController::class, 'show'])->name('tiket.show');
  Route::put('/tiket/{id}/status', [TiketController::class, 'updateStatus'])->name('tiket.update-status');
  Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
  Route::put('/profile/ketersediaan', [ProfileController::class, 'updateKetersediaan'])->name('profile.update-ketersediaan');
});
