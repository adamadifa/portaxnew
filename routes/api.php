<?php

use App\Http\Controllers\Api\SyncCostratioController;
use App\Http\Controllers\Api\SyncJurnalumumController;
use App\Http\Controllers\Api\SyncKasbesarController;
use App\Http\Controllers\Api\SyncKaskecilController;
use App\Http\Controllers\Api\SyncLedgerController;
use App\Http\Controllers\Api\SyncPenjualanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// API Sync Data dari PacificV4 / Aplikasi Lain
Route::prefix('sync')->group(function () {
    // Penjualan
    Route::post('/penjualan', [SyncPenjualanController::class, 'sync']);
    Route::post('/penjualan/batch', [SyncPenjualanController::class, 'syncBatch']);
    Route::post('/penjualan/check', [SyncPenjualanController::class, 'check']);
    Route::delete('/penjualan', [SyncPenjualanController::class, 'delete']);
    Route::delete('/penjualan/batch', [SyncPenjualanController::class, 'deleteBatch']);
    Route::post('/penjualan/reset-no-fak-new', [SyncPenjualanController::class, 'resetNoFakNew']);
    Route::post('/penjualan/pre-delete', [SyncPenjualanController::class, 'preDeleteSync']);

    // Kas Besar
    Route::post('/kasbesar/batch', [SyncKasbesarController::class, 'syncBatch']);

    // Kas Kecil
    Route::post('/kaskecil', [SyncKaskecilController::class, 'sync']);
    Route::post('/kaskecil/batch', [SyncKaskecilController::class, 'syncBatch']);
    Route::post('/kaskecil/check', [SyncKaskecilController::class, 'check']);
    Route::post('/kaskecil/pre-sync-cleanup', [SyncKaskecilController::class, 'preSyncCleanup']);
    Route::delete('/kaskecil', [SyncKaskecilController::class, 'delete']);
    Route::delete('/kaskecil/batch', [SyncKaskecilController::class, 'deleteBatch']);

    // Ledger
    Route::post('/ledger', [SyncLedgerController::class, 'sync']);
    Route::post('/ledger/batch', [SyncLedgerController::class, 'syncBatch']);
    Route::post('/ledger/check', [SyncLedgerController::class, 'check']);
    Route::post('/ledger/pre-sync-cleanup', [SyncLedgerController::class, 'preSyncCleanup']);
    Route::delete('/ledger', [SyncLedgerController::class, 'delete']);
    Route::delete('/ledger/batch', [SyncLedgerController::class, 'deleteBatch']);

    // Jurnal Umum
    Route::post('/jurnalumum', [SyncJurnalumumController::class, 'sync']);
    Route::post('/jurnalumum/batch', [SyncJurnalumumController::class, 'syncBatch']);
    Route::post('/jurnalumum/check', [SyncJurnalumumController::class, 'check']);
    Route::post('/jurnalumum/pre-sync-cleanup', [SyncJurnalumumController::class, 'preSyncCleanup']);
    Route::delete('/jurnalumum', [SyncJurnalumumController::class, 'delete']);
    Route::delete('/jurnalumum/batch', [SyncJurnalumumController::class, 'deleteBatch']);

    // Cost Ratio
    Route::post('/costratio/batch', [SyncCostratioController::class, 'syncBatch']);
    Route::post('/costratio/reset-batch', [SyncCostratioController::class, 'resetBatch']);
    Route::delete('/costratio/batch', [SyncCostratioController::class, 'deleteBatch']);
});

Route::fallback(function (Request $request) {
    if ($request->is('api/*')) {
        return response()->json([
            'success' => false,
            'message' => 'Endpoint API tidak ditemukan: ' . $request->method() . ' /' . $request->path(),
        ], 404);
    }

    abort(404);
});
