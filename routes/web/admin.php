<?php

use App\Http\Controllers\Admin\GangguanController;
use App\Http\Controllers\Admin\MaintenanceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TiketController;

Route::middleware(['admin'])->group(function () {


    // Tambahkan 'admin/' di depannya
    Route::resource('admin/maintenance', MaintenanceController::class)->names([
        'index' => 'admin.maintenance.index',
        'create' => 'admin.maintenance.create',
        'store' => 'admin.maintenance.store',
        'show' => 'admin.maintenance.show',
        'edit' => 'admin.maintenance.edit',
        'update' => 'admin.maintenance.update',
        'destroy' => 'admin.maintenance.destroy',
    ]);
    Route::resource('kategori_gangguan', GangguanController::class);
    Route::resource('kategori_pelanggan', PelangganController::class);


    Route::resource('admin/tiket', TiketController::class)
        ->only(['index', 'show', 'update'])
        ->names([
            'index' => 'admin.tiket.index',
            'show' => 'admin.tiket.show',
            'update' => 'admin.tiket.update',
        ]);


    Route::put('/admin/tiket/{id}/status', [TiketController::class, 'updateStatus'])
        ->name('admin.tiket.updateStatus');


    Route::put('/admin/tiket/{id}/prioritas', [TiketController::class, 'updatePrioritas'])
        ->name('admin.tiket.updatePrioritas');


    Route::post('/admin/tiket/{id}/prioritas-api', [TiketController::class, 'updatePrioritasApi'])
        ->name('admin.tiket.updatePrioritasApi');


    Route::get('/admin/ml/dashboard', [TiketController::class, 'mlDashboard'])
        ->name('admin.ml.dashboard');


    Route::post('/admin/ml/retrain', [TiketController::class, 'manualRetrain'])
        ->name('admin.ml.retrain');
});
