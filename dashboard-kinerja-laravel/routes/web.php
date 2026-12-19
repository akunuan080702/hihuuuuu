<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::get('/setor-sampah-online', [DashboardController::class, 'publicBankForm'])->name('bank-sampah.online');
Route::post('/setor-sampah-online', [CrudController::class, 'storePublicBankSetoran'])->middleware('throttle:10,1')->name('bank-sampah.online.store');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::post('/profil/password', [AuthController::class, 'changeOwnPassword'])->name('profile.password');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/peta', [DashboardController::class, 'peta'])->name('peta');
    Route::get('/bank-sampah', [DashboardController::class, 'bankSampah'])->name('bank-sampah');
    Route::get('/gedung', [DashboardController::class, 'gedung'])->name('gedung');
    Route::get('/profil-infraswil', [DashboardController::class, 'profilInfraswil'])->name('profil-infraswil');
    Route::get('/smart-ikpa', [DashboardController::class, 'smartIkpa'])->name('smart-ikpa');
    Route::get('/anggaran', [DashboardController::class, 'anggaran'])->name('anggaran');
    Route::get('/komposisi', [DashboardController::class, 'komposisi'])->name('komposisi');
    Route::get('/partisipasi', [DashboardController::class, 'partisipasi'])->name('partisipasi');

    Route::get('/api/dashboard', [DashboardController::class, 'apiData'])->name('api.dashboard');
    Route::get('/api/bank-sampah', [DashboardController::class, 'apiBankSampah'])->name('api.bank_sampah');
    Route::get('/api/exec-summary', [DashboardController::class, 'apiExecSummary'])->name('api.exec_summary');
    Route::get('/api/peta-titik', [DashboardController::class, 'apiPetaTitik'])->name('api.peta_titik');
    Route::post('/bank-sampah/nasabah', [CrudController::class, 'storeBankNasabah'])->name('bank_nasabah.store');
    Route::post('/bank-sampah/setoran', [CrudController::class, 'storeBankSetoran'])->name('bank_setoran.store');
    Route::post('/bank-sampah/import-online', [CrudController::class, 'importBankSetoranOnline'])->name('bank_setoran.import');
    Route::post('/bank-sampah/fetch-sheet', [CrudController::class, 'fetchGoogleSheetCsv'])->name('bank_setoran.fetch_sheet');
    Route::get('/session-ping', fn () => response()->noContent())->name('session.ping');

    Route::middleware('bank_manager')->prefix('bank-sampah-kelola')->name('bank_mgr.')->group(function (): void {
        Route::post('/setoran/{setoran}/validasi', [CrudController::class, 'validateBankSetoran'])->name('setoran.validasi');
        Route::post('/tarik-saldo', [CrudController::class, 'tarikSaldoBank'])->name('tarik_saldo');
        Route::post('/tarif', [CrudController::class, 'saveBankTarif'])->name('tarif.save');
        Route::put('/nasabah/{nasabah}', [CrudController::class, 'updateBankNasabah'])->name('nasabah.update');
        Route::delete('/nasabah/{nasabah}', [CrudController::class, 'destroyBankNasabah'])->name('nasabah.destroy');
        Route::put('/setoran/{setoran}', [CrudController::class, 'updateBankSetoran'])->name('setoran.update');
        Route::delete('/setoran/{setoran}', [CrudController::class, 'destroyBankSetoran'])->name('setoran.destroy');
    });

    Route::middleware('admin')->prefix('kelola-crud')->name('crud.')->group(function (): void {
        Route::get('/', [CrudController::class, 'index'])->name('index');
        Route::post('/import-excel', [CrudController::class, 'importExcel'])->name('import_excel');

        Route::post('/satker', [CrudController::class, 'storeSatker'])->name('satker.store');
        Route::put('/satker/{satker}', [CrudController::class, 'updateSatker'])->name('satker.update');
        Route::delete('/satker/{satker}', [CrudController::class, 'destroySatker'])->name('satker.destroy');

        Route::post('/smart/header', [CrudController::class, 'saveSmartHeader'])->name('smart.header');
        Route::post('/smart/indikator', [CrudController::class, 'storeSmartIndikator'])->name('smart.store');
        Route::put('/smart/indikator/{smartIndikator}', [CrudController::class, 'updateSmartIndikator'])->name('smart.update');
        Route::delete('/smart/indikator/{smartIndikator}', [CrudController::class, 'destroySmartIndikator'])->name('smart.destroy');

        Route::post('/ikpa/header', [CrudController::class, 'saveIkpaHeader'])->name('ikpa.header');
        Route::post('/ikpa/indikator', [CrudController::class, 'storeIkpaIndikator'])->name('ikpa.store');
        Route::put('/ikpa/indikator/{ikpaIndikator}', [CrudController::class, 'updateIkpaIndikator'])->name('ikpa.update');
        Route::delete('/ikpa/indikator/{ikpaIndikator}', [CrudController::class, 'destroyIkpaIndikator'])->name('ikpa.destroy');

        Route::post('/pagu', [CrudController::class, 'storePagu'])->name('pagu.store');
        Route::put('/pagu/{pagu}', [CrudController::class, 'updatePagu'])->name('pagu.update');
        Route::delete('/pagu/{pagu}', [CrudController::class, 'destroyPagu'])->name('pagu.destroy');
        Route::post('/penyerapan', [CrudController::class, 'storePenyerapan'])->name('penyerapan.store');
        Route::put('/penyerapan/{penyerapan}', [CrudController::class, 'updatePenyerapan'])->name('penyerapan.update');
        Route::delete('/penyerapan/{penyerapan}', [CrudController::class, 'destroyPenyerapan'])->name('penyerapan.destroy');

        Route::post('/volume-ro', [CrudController::class, 'saveVolumeRo'])->name('volume_ro.save');
        Route::post('/komposisi', [CrudController::class, 'storeKomposisi'])->name('komposisi.store');
        Route::put('/komposisi/{komposisi}', [CrudController::class, 'updateKomposisi'])->name('komposisi.update');
        Route::delete('/komposisi/{komposisi}', [CrudController::class, 'destroyKomposisi'])->name('komposisi.destroy');

        Route::post('/partisipasi', [CrudController::class, 'savePartisipasi'])->name('partisipasi.save');
        Route::delete('/partisipasi/{partisipasi}', [CrudController::class, 'destroyPartisipasi'])->name('partisipasi.destroy');

        Route::post('/users', [CrudController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [CrudController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [CrudController::class, 'destroyUser'])->name('users.destroy');
        Route::post('/bank-sampah/nasabah', [CrudController::class, 'storeBankNasabah'])->name('bank_nasabah.store');
        Route::put('/bank-sampah/nasabah/{nasabah}', [CrudController::class, 'updateBankNasabah'])->name('bank_nasabah.update');
        Route::delete('/bank-sampah/nasabah/{nasabah}', [CrudController::class, 'destroyBankNasabah'])->name('bank_nasabah.destroy');

        Route::post('/bank-sampah/setoran', [CrudController::class, 'storeBankSetoran'])->name('bank_setoran.store');
        Route::put('/bank-sampah/setoran/{setoran}', [CrudController::class, 'updateBankSetoran'])->name('bank_setoran.update');
        Route::delete('/bank-sampah/setoran/{setoran}', [CrudController::class, 'destroyBankSetoran'])->name('bank_setoran.destroy');

        Route::post('/peta/titik', [CrudController::class, 'storeInfraTitik'])->name('peta_titik.store');
        Route::put('/peta/titik/{titik}', [CrudController::class, 'updateInfraTitik'])->name('peta_titik.update');
        Route::delete('/peta/titik/{titik}', [CrudController::class, 'destroyInfraTitik'])->name('peta_titik.destroy');
        Route::post('/gedung-profil', [CrudController::class, 'saveProfilGedung'])->name('gedung_profil.save');

        Route::post('/pengaturan-pdf', [CrudController::class, 'savePdfSignature'])->name('pdf_signature.save');
        Route::get('/backup-db', [CrudController::class, 'backupDatabase'])->name('backup');
    });
});
