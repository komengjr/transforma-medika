<?php

use App\Http\Controllers\inventaris\MasterController as InventarisMasterController;
use App\Http\Controllers\inventaris\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::prefix('{akses}/{id}')->group(function (): void {
    // Route::get('{id}/dashboard', [dashboardController::class, 'dashboard_medica'])->name('dashboard_medica');
    // INVENTARIS
    Route::get('menu-peminjaman/data-peminjaman', [PeminjamanController::class, 'menu_data_peminjaman'])->name('menu_data_peminjaman');
    Route::get('menu-peminjaman/order-peminjaman', [PeminjamanController::class, 'menu_order_peminjaman'])->name('menu_order_peminjaman');
    Route::get('menu-mutasi/data-mutasi', [PeminjamanController::class, 'menu_data_mutasi'])->name('menu_data_mutasi');
    Route::get('menu-mutasi/data-mutasi/print/{mutasiId}', [PeminjamanController::class, 'print_mutasi_bast'])->name('mutasi_print_bast');
    Route::post('menu-mutasi/data-mutasi/approve', [PeminjamanController::class, 'approve_order_mutasi'])->name('mutasi_order_approve');
    Route::post('menu-mutasi/data-mutasi/reject', [PeminjamanController::class, 'reject_order_mutasi'])->name('mutasi_order_reject');
    Route::delete('menu-mutasi/data-mutasi/{mutasiId}', [PeminjamanController::class, 'destroy_order_mutasi'])->name('mutasi_order_destroy');
    // INVENTARIS - MUTASI
    Route::get('menu-mutasi/order-mutasi', [PeminjamanController::class, 'menu_order_mutasi'])->name('menu_order_mutasi');
    Route::post('menu-mutasi/order-mutasi/store', [PeminjamanController::class, 'store_order_mutasi'])->name('mutasi_order_store');
    Route::post('menu-mutasi/data-mutasi/approve', [PeminjamanController::class, 'approve_order_mutasi'])->name('mutasi_order_approve');
    Route::delete('menu-mutasi/data-mutasi/{mutasiId}', [PeminjamanController::class, 'destroy_order_mutasi'])->name('mutasi_order_destroy');
    Route::get('master-barang', [InventarisMasterController::class, 'master_barang'])->name('master_barang');

    Route::get('master-lokasi', [InventarisMasterController::class, 'menu_master_lokasi'])->name('menu_master_lokasi');
    Route::post('master-lokasi/store', [InventarisMasterController::class, 'store_master_lokasi'])->name('master_lokasi_store');
    Route::put('master-lokasi/{locationId}', [InventarisMasterController::class, 'update_master_lokasi'])->name('master_lokasi_update');
    Route::delete('master-lokasi/{locationId}', [InventarisMasterController::class, 'destroy_master_lokasi'])->name('master_lokasi_destroy');

    Route::get('keuangan/penerimaan-nota', [InventarisMasterController::class, 'inventaris_penerimaan_nota'])->name('inventaris_penerimaan_nota');
});
