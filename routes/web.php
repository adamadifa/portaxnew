<?php

use App\Http\Controllers\CabangController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\CoaPortaxController;
use App\Http\Controllers\GantiBarangCabangController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\HargaSupplierController;
use App\Http\Controllers\JurnalUmumController;
use App\Http\Controllers\KasKecilController;
use App\Http\Controllers\LaporanAccountingController;
use App\Http\Controllers\LaporanGudangCabangController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\LaporanMarketingController;
use App\Http\Controllers\MutasiBankController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembelianMarketingController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PermissionGroupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RejectController;
use App\Http\Controllers\RepackCabangController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaldoAwalBukuBesarController;
use App\Http\Controllers\SaldoAwalGudangCabangController;
use App\Http\Controllers\SaldoAwalKasBesarController;
use App\Http\Controllers\SalesmanController;
use App\Http\Controllers\SupplierMarketingController;
use App\Http\Controllers\SuratJalanCabangController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Data Master
    Route::resource('cabang', CabangController::class)->except(['create', 'edit', 'show'])->middleware('can:cabang.index');
    Route::resource('salesman', SalesmanController::class)->except(['create', 'edit', 'show'])->middleware('can:salesman.index');
    Route::resource('harga', HargaController::class)->except(['create', 'edit', 'show'])->middleware('can:harga.index');
    Route::resource('hargasupplier', HargaSupplierController::class)->except(['create', 'edit', 'show'])->middleware('can:harga.index');
    Route::resource('pelanggan', PelangganController::class)->except(['create', 'edit', 'show'])->middleware('can:pelanggan.index');
    Route::resource('supplier', SupplierMarketingController::class)->except(['create', 'edit', 'show'])->middleware('can:suppliermarketing.index');

    // Gudang Cabang
    Route::resource('sagudangcabang', SaldoAwalGudangCabangController::class)->except(['create', 'edit', 'show'])->middleware('can:sagudangcabang.index');
    Route::resource('suratjalancbg', SuratJalanCabangController::class)->except(['create', 'edit', 'show'])->middleware('can:suratjalancbg.index');
    Route::resource('reject', RejectController::class)->except(['create', 'edit', 'show'])->middleware('can:reject.index');
    Route::resource('repackcbg', RepackCabangController::class)->except(['create', 'edit', 'show'])->middleware('can:repackcbg.index');
    Route::resource('gantibarangcbg', GantiBarangCabangController::class)->except(['create', 'edit', 'show'])->middleware('can:gantibarangcbg.index');

    Route::controller(LaporanGudangCabangController::class)->prefix('laporangudangcabang')->name('laporangudangcabang.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:gc.goodstok');
        Route::post('/cetakpersediaangs', 'cetakPersediaanGs')->name('cetakpersediaangs')->middleware('can:gc.goodstok');
        Route::post('/cetakpersediaanbs', 'cetakPersediaanBs')->name('cetakpersediaanbs')->middleware('can:gc.badstok');
        Route::post('/cetakrekappersediaan', 'cetakRekapPersediaan')->name('cetakrekappersediaan')->middleware('can:gc.rekappersediaan');
        Route::post('/cetakmutasidpb', 'cetakMutasiDpb')->name('cetakmutasidpb')->middleware('can:gc.mutasidpb');
        Route::post('/cetakrekonsiliasibj', 'cetakRekonsiliasiBj')->name('cetakrekonsiliasibj')->middleware('can:gc.rekonsiliasibj');
    });

    // User Management, Roles & Permissions (Super Admin / Administrator only)
    Route::middleware('role:super admin|administrator')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('roles/{role}/permissions', [RoleController::class, 'createRolePermission'])->name('roles.create-permission');
        Route::post('roles/{role}/permissions', [RoleController::class, 'storeRolePermission'])->name('roles.store-permission');
        Route::resource('roles', RoleController::class);
        Route::resource('permission-groups', PermissionGroupController::class);
        Route::resource('permissions', PermissionController::class);
    });
    // Marketing
    Route::middleware('can:penjualan.index')->group(function () {
        Route::get('penjualan/{penjualan}/cetakfaktur', [PenjualanController::class, 'cetakFaktur'])->name('penjualan.cetakfaktur');
        Route::get('penjualan/{penjualan}/cetaksuratjalan/{type}', [PenjualanController::class, 'cetakSuratJalan'])->name('penjualan.cetaksuratjalan');
        Route::put('penjualan/{penjualan}/batalfaktur', [PenjualanController::class, 'batalFaktur'])->name('penjualan.batalfaktur');
        Route::post('penjualan/{penjualan}/pembayaran', [PenjualanController::class, 'storePembayaran'])->name('penjualan.pembayaran.store');
        Route::delete('penjualan/pembayaran/{pembayaran}', [PenjualanController::class, 'destroyPembayaran'])->name('penjualan.pembayaran.destroy');
        Route::post('penjualan/{penjualan}/giro', [PenjualanController::class, 'storeGiro'])->name('penjualan.giro.store');
        Route::delete('penjualan/giro/{giro}', [PenjualanController::class, 'destroyGiro'])->name('penjualan.giro.destroy');
        Route::post('penjualan/{penjualan}/transfer', [PenjualanController::class, 'storeTransfer'])->name('penjualan.transfer.store');
        Route::delete('penjualan/transfer/{transfer}', [PenjualanController::class, 'destroyTransfer'])->name('penjualan.transfer.destroy');
        Route::resource('penjualan', PenjualanController::class);
    });
    Route::middleware('can:pembelianmarketing.index')->group(function () {
        Route::post('pembelianmarketing/{pembelianmarketing}/pembayaran', [PembelianMarketingController::class, 'storePembayaran'])->name('pembelianmarketing.pembayaran.store');
        Route::delete('pembelianmarketing/pembayaran/{pembayaran}', [PembelianMarketingController::class, 'destroyPembayaran'])->name('pembelianmarketing.pembayaran.destroy');
        Route::resource('pembelianmarketing', PembelianMarketingController::class);
    });
    Route::resource('retur', ReturController::class)->except(['edit', 'update'])->middleware('can:retur.index');

    Route::controller(LaporanMarketingController::class)->prefix('laporanmarketing')->name('laporanmarketing.')->middleware('can:mkt.penjualan')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/cetakpenjualan', 'cetakPenjualan')->name('cetakpenjualan');
        Route::post('/cetakrekappenjualan', 'cetakRekapPenjualan')->name('cetakrekappenjualan');
        Route::post('/cetakkasbesar', 'cetakKasBesar')->name('cetakkasbesar');
        Route::post('/cetakretur', 'cetakRetur')->name('cetakretur');
        Route::post('/cetaktunaikredit', 'cetakTunaiKredit')->name('cetaktunaikredit');
        Route::post('/cetakkartupiutang', 'cetakKartuPiutang')->name('cetakkartupiutang');
        Route::post('/cetakpembelian', 'cetakPembelian')->name('cetakpembelian');
        Route::post('/cetakkartuhutang', 'cetakKartuHutang')->name('cetakkartuhutang');
    });

    // Keuangan
    Route::resource('sakasbesar', SaldoAwalKasBesarController::class)->except(['create', 'edit', 'show'])->middleware('can:sakasbesar.index');
    Route::resource('kaskecil', KasKecilController::class)->except(['create', 'edit', 'show'])->middleware('can:kaskecil.index');
    Route::resource('mutasibank', MutasiBankController::class)->except(['create', 'edit', 'show'])->middleware('can:mutasibank.index');

    Route::controller(LaporanKeuanganController::class)->prefix('laporankeuangan')->name('laporankeuangan.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:keu.kaskecil');
        Route::post('/cetakkaskecil', 'cetakKasKecil')->name('cetakkaskecil')->middleware('can:keu.kaskecil');
        Route::post('/cetakledger', 'cetakLedger')->name('cetakledger')->middleware('can:keu.ledger');
        Route::post('/cetakrekapledger', 'cetakRekapLedger')->name('cetakrekapledger')->middleware('can:keu.ledger');
        Route::post('/cetaksaldokasbesar', 'cetakSaldoKasBesar')->name('cetaksaldokasbesar')->middleware('can:keu.saldokasbesar');
        Route::post('/cetakrekapbg', 'cetakRekapBg')->name('cetakrekapbg')->middleware('can:keu.saldokasbesar');
    });

    // Accounting
    Route::resource('coa', CoaController::class)->except(['create', 'edit', 'show'])->middleware('can:coa.index');
    Route::resource('coaportax', CoaPortaxController::class)->except(['create', 'edit', 'show'])->parameters(['coaportax' => 'coaPortax'])->middleware('can:coa_portax.index');
    Route::resource('saldoawalbukubesar', SaldoAwalBukuBesarController::class)->middleware('can:saldoawalbukubesar.index');
    Route::post('/jurnalumum/synccoaportax', [JurnalUmumController::class, 'syncCoaPortax'])->name('jurnalumum.synccoaportax')->middleware('can:jurnalumum.index');
    Route::resource('jurnalumum', JurnalUmumController::class)->except(['create', 'show', 'edit'])->middleware('can:jurnalumum.index');
    Route::prefix('laporanaccounting')->name('laporanaccounting.')->controller(LaporanAccountingController::class)->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:lk.bukubesar');
        Route::post('/cetakjurnalumum', 'cetakJurnalUmum')->name('cetakjurnalumum')->middleware('can:akt.jurnalumum');
        Route::post('/cetakbukubesar', 'cetakBukuBesar')->name('cetakbukubesar')->middleware('can:lk.bukubesar');
        Route::post('/cetakbiaya', 'cetakBiaya')->name('cetakbiaya')->middleware('can:lk.bukubesar');
    });
});

require __DIR__.'/auth.php';
