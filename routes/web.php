<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\TimbanganRetailController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\IncomingController;
use App\Http\Controllers\Maintenance\MtcSipilController;
use App\Http\Controllers\JenisIncomingController;
use App\Http\Controllers\JenisMaterialController;
use App\Http\Controllers\MasterAsalBahanController;
use App\Http\Controllers\MasterAromaRmController;
use App\Http\Controllers\MasterFisikRmController;
use App\Http\Controllers\MasterGlasswareController;
use App\Http\Controllers\MasterGroupRmController;
use App\Http\Controllers\MasterJenisBahanController;
use App\Http\Controllers\MasterOrganoRmController;
use App\Http\Controllers\MasterParameterRmController;
use App\Http\Controllers\MasterStandarRmController;
use App\Http\Controllers\MasterSupplierRmController;
use App\Http\Controllers\MasterWarnaRmController;
use App\Http\Controllers\NonconformityTypeController;
use App\Http\Controllers\PackagingIncomingController;
use App\Http\Controllers\PackagingInnerOuterController;
use App\Http\Controllers\PackagingKartonController;
use App\Http\Controllers\PackagingPouchController;
use App\Http\Controllers\PackagingSamplingCheckController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\RMPMController;
use App\Http\Controllers\SamplingStatusController;
use App\Http\Controllers\StorageInformationController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UomController;
use App\Http\Controllers\ScanKempu\ScanKempuController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;






Route::get('/', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/informasi-storage', [App\Http\Controllers\StorageInformationController::class, 'index'])->name('storage-information.index');
Route::get('/informasi-storage/get-data', [App\Http\Controllers\StorageInformationController::class, 'getData'])->name('storage-information.get-data');

Auth::routes();

// Timbangan Retail Mesin Ranking (TV Mode - Public/Stateless)
Route::get('/dashboard/timbangan-retail/mesin-ranking', [App\Http\Controllers\Dashboard\TimbanganRetailController::class, 'mesinRanking'])->name('dashboard.timbangan-retail.mesin-ranking');

// CSRF Token Refresh / Keep-Alive Endpoint
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->name('csrf.token');

/*------------------------------------------
--------------------------------------------
Routes berdasarkan Role Access
--------------------------------------------
--------------------------------------------*/

Route::middleware(['auth'])->group(function () {
    /*------------------------------------------
    Halaman utama
    Roles: All
    --------------------------------------------*/
    Route::get('/halaman-utama', [App\Http\Controllers\HomepageController::class, 'index'])->name('homepage.index');

    //------------------------------------------
    // Profile
    //------------------------------------------
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/update-password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::post('/profile/update-image', [App\Http\Controllers\ProfileController::class, 'updateImage'])->name('profile.updateImage');
    Route::post('/profile/delete-image', [App\Http\Controllers\ProfileController::class, 'deleteImage'])->name('profile.deleteImage');

    //------------------------------------------
    // Maintenance Sipil (Integrated via Engineering API)
    //------------------------------------------
    Route::prefix('maintenance/sipil')->name('mtc.sipil.')->middleware(['permission:mtc-sipil-menu'])->group(function () {
        Route::middleware(['permission:mtc-sipil-form'])->group(function () {
            Route::get('/form', [MtcSipilController::class, 'formIndex'])->name('form.index');
            Route::get('/config', [MtcSipilController::class, 'getConfig'])->name('config');
            Route::post('/store', [MtcSipilController::class, 'store'])->name('store');
        });

        Route::middleware(['permission:mtc-sipil-agenda'])->group(function () {
            Route::get('/agenda', [MtcSipilController::class, 'agendaIndex'])->name('agenda.index');
            Route::get('/agenda/data', [MtcSipilController::class, 'agendaData'])->name('agenda.data');
        });

        Route::middleware(['permission:mtc-sipil-data'])->group(function () {
            Route::get('/data', [MtcSipilController::class, 'dataIndex'])->name('data.index');
            Route::get('/data/list', [MtcSipilController::class, 'getData'])->name('data.list');
            Route::get('/download/{id}', [MtcSipilController::class, 'downloadPdf'])->name('download');
        });

        Route::middleware(['permission:mtc-sipil-data-plus'])->group(function () {
            Route::post('/update/{id}', [MtcSipilController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [MtcSipilController::class, 'destroy'])->name('delete');
        });

        Route::get('/detail/{id}', [MtcSipilController::class, 'detail'])->name('detail');
        Route::get('/tracking/{id}', [MtcSipilController::class, 'tracking'])->name('tracking');

        Route::prefix('approval')->name('approval.')->middleware(['permission:mtc-sipil-approval'])->group(function () {
            Route::get('/', [MtcSipilController::class, 'approvalIndex'])->name('index');
            Route::get('/list', [MtcSipilController::class, 'approvalData'])->name('list');
            Route::get('/detail/{id}', [MtcSipilController::class, 'detail'])->name('detail');
            Route::post('/approve/{id}', [MtcSipilController::class, 'approve'])->name('approve');
            Route::post('/reject/{id}', [MtcSipilController::class, 'reject'])->name('reject');
            Route::post('/mass-approve', [MtcSipilController::class, 'massApprove'])->name('mass-approve');
            Route::post('/mass-reject', [MtcSipilController::class, 'massReject'])->name('mass-reject');
        });
    });

    /*------------------------------------------
    Dashboard
    Roles: Head Of Dapartement, Supervisor, Foreman
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman'])->group(function () {
        // Dashboard - RMPM (Redirect ke Dashboard RM)
        Route::get('/dashboard/rmpm', [App\Http\Controllers\Dashboard\RMPMController::class, 'index'])->name('dashboard.rmpm.index')->middleware('permission:dashboard-rm|dashboard-pm');

        // Dashboard - Raw Material (RM)
        Route::get('/dashboard/rm', [App\Http\Controllers\Dashboard\RMPMController::class, 'rm'])->name('dashboard.rm.index')->middleware('permission:dashboard-rm');

        // Dashboard - Packaging Material (PM)
        Route::get('/dashboard/pm', [App\Http\Controllers\Dashboard\RMPMController::class, 'pm'])->name('dashboard.pm.index')->middleware('permission:dashboard-pm');

        // Dashboard - Analisis Pelarutan
        Route::get('/dashboard/pelarutan', [App\Http\Controllers\Dashboard\PelarutanController::class, 'index'])->name('dashboard.pelarutan.index');

        // Dashboard - Blending Awal
        Route::get('/dashboard/blending-awal', [App\Http\Controllers\Dashboard\BlendingAwalController::class, 'index'])->name('dashboard.blending-awal.index');

        // Dashboard - Blending After Adjust
        Route::get('/dashboard/blending-after-adjust', [App\Http\Controllers\Dashboard\BlendingAfterAdjustController::class, 'index'])->name('dashboard.blending-after-adjust.index');

        // Monitoring - Turun Blending
        Route::get('/dashboard/monitoring-turun-blending', [App\Http\Controllers\Dashboard\MonitoringTurunBlendingController::class, 'index'])->name('dashboard.monitoring-turun-blending.index');

        // Monitoring - Pasteurisasi
        Route::get('/dashboard/monitoring-pasteurisasi', [App\Http\Controllers\Dashboard\MonitoringPasteurisasiController::class, 'index'])->name('dashboard.monitoring-pasteurisasi.index');

        // Monitoring - Storage Kimia
        Route::get('/dashboard/monitoring-storage-kimia', [App\Http\Controllers\Dashboard\MonitoringStorageKimiaController::class, 'index'])->name('dashboard.monitoring-storage-kimia.index');

        // Monitoring - Storage Mikro
        Route::get('/dashboard/monitoring-storage-mikro', [App\Http\Controllers\Dashboard\MonitoringStorageMikroController::class, 'index'])->name('dashboard.monitoring-storage-mikro.index');

        // Dashboard - Shelf Life
        Route::get('/dashboard/shelf-life', [App\Http\Controllers\Dashboard\ShelfLifeController::class, 'index'])->name('dashboard.shelf-life.index');
        Route::get('/dashboard/shelf-life/chart-data', [App\Http\Controllers\Dashboard\ShelfLifeController::class, 'getChartData'])->name('dashboard.shelf-life.chart-data');
        Route::get('/dashboard/shelf-life/kelompok-tanggal', [App\Http\Controllers\Dashboard\ShelfLifeController::class, 'getKelompokTanggal'])->name('dashboard.shelf-life.kelompok-tanggal');
        Route::get('/dashboard/shelf-life/filter-options', [App\Http\Controllers\Dashboard\ShelfLifeController::class, 'getFilterOptions'])->name('dashboard.shelf-life.filter-options');

        // Dashboard - Press Test Mesin
        Route::get('/dashboard/press-test-mesin', [App\Http\Controllers\Dashboard\PressTestMesinController::class, 'index'])->name('dashboard.press-test-mesin.index');
        Route::get('/dashboard/press-test-mesin/export', [App\Http\Controllers\Dashboard\PressTestMesinController::class, 'export'])->name('dashboard.press-test-mesin.export');

        // Dashboard - Timbangan Retail
        Route::get('/dashboard/timbangan-retail', [App\Http\Controllers\Dashboard\TimbanganRetailController::class, 'index'])->name('dashboard.timbangan-retail.index');
        Route::get('/dashboard/timbangan-retail/bdkt', [App\Http\Controllers\Dashboard\TimbanganRetailController::class, 'bdkt'])->name('dashboard.timbangan-retail.bdkt');
        Route::get('/dashboard/timbangan-retail/analisa', [App\Http\Controllers\Dashboard\TimbanganRetailController::class, 'analisa'])->name('dashboard.timbangan-retail.analisa');

        // Dashboard - Proses Masak
        Route::get('/dashboard/proses-masak', [App\Http\Controllers\Dashboard\ProsesMasakController::class, 'index'])->name('dashboard.proses-masak.index');
        Route::get('/dashboard/proses-masak-keseluruhan', [App\Http\Controllers\Dashboard\ProsesMasakKeseluruhanController::class, 'index'])->name('dashboard.proses-masak-keseluruhan.index');
        Route::get('/dashboard/proses-masak-keseluruhan/get-data', [App\Http\Controllers\Dashboard\ProsesMasakKeseluruhanController::class, 'getData'])->name('dashboard.proses-masak-keseluruhan.get-data');
        Route::get('/dashboard/proses-masak-keseluruhan/export', [App\Http\Controllers\Dashboard\ProsesMasakKeseluruhanController::class, 'exportExcel'])->name('dashboard.proses-masak-keseluruhan.export');

        // Dashboard - Monitoring On Going Mikro
        Route::get('/dashboard/monitoring-on-going-mikro', [App\Http\Controllers\Dashboard\MonitoringOnGoingMikroController::class, 'index'])->name('dashboard.monitoring-on-going-mikro.index');
    });

    /*------------------------------------------
    Monitoring - On Going Kimia
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis Kimia, Analis Field
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Analis Kimia,Analis Field'])->group(function () {
        Route::get('/monitoring-ongoing-kimia', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'index'])->name('monitoring-ongoing-kimia.index');
        Route::get('/monitoring-ongoing-kimia/edit/{id}', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'edit'])->name('monitoring-ongoing-kimia.edit');
        Route::get('/monitoring-ongoing-kimia/show/{id}', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'show'])->name('monitoring-ongoing-kimia.show');
        Route::get('/analisa/monitoring-ongoing-kimia/{id}', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'analisa'])->name('monitoring-ongoing-kimia.analisa');
        Route::post('/monitoring-ongoing-kimia', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'store'])->name('monitoring-ongoing-kimia.store');
        Route::post('/monitoring-ongoing-kimia/analisa', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'storeAnalisa'])->name('monitoring-ongoing-kimia.store.analisa');
        Route::delete('/monitoring-ongoing-kimia/{id}', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'destroy'])->name('monitoring-ongoing-kimia.destroy');
        Route::post('/monitoring-ongoing-kimia/get-po', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'getPoByDateAndStorage'])->name('monitoring-ongoing-kimia.get-po');
        Route::post('/monitoring-ongoing-kimia/get-variant', [App\Http\Controllers\MonitoringOnGoingKimiaController::class, 'getVariantByPo'])->name('monitoring-ongoing-kimia.get-variant');
    });

    /*------------------------------------------
    Monitoring - On Going Mikro
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis Mikro, Analis Kimia, Analis Field
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Analis Mikro,Analis Kimia,Analis Field'])->group(function () {
        Route::get('/monitoring-ongoing-mikro', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'index'])->name('monitoring-ongoing-mikro.index');
        Route::get('/monitoring-ongoing-mikro/edit/{id}', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'edit'])->name('monitoring-ongoing-mikro.edit');
        Route::get('/monitoring-ongoing-mikro/show/{id}', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'show'])->name('monitoring-ongoing-mikro.show');
        Route::get('/analisa/monitoring-ongoing-mikro/{id}', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'analisa'])->name('monitoring-ongoing-mikro.analisa');
        Route::post('/monitoring-ongoing-mikro', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'store'])->name('monitoring-ongoing-mikro.store');
        Route::post('/monitoring-ongoing-mikro/analisa/mikro', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'storeAnalisaMikro'])->name('monitoring-ongoing-mikro.analisa.mikro');
        Route::post('/monitoring-ongoing-mikro/analisa/kimia', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'storeAnalisaKimia'])->name('monitoring-ongoing-mikro.analisa.kimia');
        Route::delete('/monitoring-ongoing-mikro/{id}', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'destroy'])->name('monitoring-ongoing-mikro.destroy');
        Route::post('/monitoring-ongoing-mikro/get-po', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'getPoByDateAndStorage'])->name('monitoring-ongoing-mikro.get-po');
        Route::post('/monitoring-ongoing-mikro/get-variant', [App\Http\Controllers\MonitoringOnGoingMikroController::class, 'getVariantByPo'])->name('monitoring-ongoing-mikro.get-variant');
    });

    /*------------------------------------------
    Scan
    Roles: Analis Kimia, Analis Mikro
    --------------------------------------------*/
    Route::middleware(['user-access:Analis Kimia,Analis Mikro,Analis RM'])->group(function () {
        Route::get('/scan', [App\Http\Controllers\ScanController::class, 'index'])->name('scan.index');
        Route::post('/scan', [App\Http\Controllers\ScanController::class, 'store'])->name('scan.store');
    });

    /*------------------------------------------
    Shelf Life - Main Index
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis Kimia, Analis Mikro
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Helper,Analis Kimia,Analis Mikro'])->group(function () {
        Route::get('/shelf-life', [App\Http\Controllers\ShelfLife\ShelfLifeController::class, 'index'])->name('shelf-life.index');
    });

    /*------------------------------------------
    Shelf Life - Sample
    Roles: Head Of Dapartement, Supervisor, Foreman, Helper
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Helper'])->group(function () {
        Route::get('/shelf-life/sample', [App\Http\Controllers\ShelfLife\SampleController::class, 'index'])->name('shelf-life.sample.index');
        Route::get('/shelf-life/sample/edit/{id}', [App\Http\Controllers\ShelfLife\SampleController::class, 'edit'])->name('shelf-life.sample.edit');
        Route::post('/shelf-life/sample', [App\Http\Controllers\ShelfLife\SampleController::class, 'store'])->name('shelf-life.sample.store');
        Route::post('/shelf-life/sample/get-po', [App\Http\Controllers\ShelfLife\SampleController::class, 'getPoByDateAndStorage'])->name('shelf-life.sample.get-po');
        Route::delete('/shelf-life/sample/{id}', [App\Http\Controllers\ShelfLife\SampleController::class, 'destroy'])->name('shelf-life.sample.destroy');
        Route::get('/shelf-life/sample/show/{id}', [App\Http\Controllers\ShelfLife\SampleController::class, 'show'])->name('shelf-life.sample.show');
        Route::post('/shelf-life/sample/detail', [App\Http\Controllers\ShelfLife\SampleController::class, 'storeSamplingDetail'])->name('shelf-life.sample.detail.store');
        Route::get('/shelf-life/sample/detail/edit/{id}', [App\Http\Controllers\ShelfLife\SampleController::class, 'editSamplingDetail'])->name('shelf-life.sample.detail.edit');
        Route::delete('/shelf-life/sample/detail/{id}', [App\Http\Controllers\ShelfLife\SampleController::class, 'destroySamplingDetail'])->name('shelf-life.sample.detail.destroy');

        Route::get('/press-test-data', [App\Http\Controllers\PressTestDataController::class, 'index'])->name('press-test-data.index');
        Route::post('/press-test-data', [App\Http\Controllers\PressTestDataController::class, 'store'])->name('press-test-data.store');
        Route::get('/press-test-data/{id}', [App\Http\Controllers\PressTestDataController::class, 'edit'])->name('press-test-data.edit');
        Route::delete('/press-test-data/{id}', [App\Http\Controllers\PressTestDataController::class, 'destroy'])->name('press-test-data.destroy');
    });

    /*------------------------------------------
    Shelf Life - Checksheet
    Roles: Head Of Dapartement, Supervisor, Foreman, Helper
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Helper'])->group(function () {
        Route::get('/shelf-life/checksheet', [App\Http\Controllers\ShelfLife\ChecksheetController::class, 'index'])->name('shelf-life.checksheet.index');
        Route::post('/shelf-life/checksheet/update-status', [App\Http\Controllers\ShelfLife\ChecksheetController::class, 'updateStatus'])->name('shelf-life.checksheet.update-status');
    });

    /*------------------------------------------
    Shelf Life - Analisis Kimia
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis Kimia
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Analis Kimia'])->group(function () {
        Route::get('/shelf-life/analisis-kimia', [App\Http\Controllers\ShelfLife\AnalysisKimiaController::class, 'index'])->name('shelf-life.analysis-kimia.index');
        Route::get('/shelf-life/analisis-kimia/show/{id}', [App\Http\Controllers\ShelfLife\AnalysisKimiaController::class, 'show'])->name('shelf-life.analysis-kimia.show');
        Route::post('/shelf-life/analisis-kimia', [App\Http\Controllers\ShelfLife\AnalysisKimiaController::class, 'store'])->name('shelf-life.analysis-kimia.store');
        Route::get('/shelf-life/analisis-kimia/edit/{id}', [App\Http\Controllers\ShelfLife\AnalysisKimiaController::class, 'edit'])->name('shelf-life.analysis-kimia.edit');
    });

    /*------------------------------------------
    Shelf Life - Analisis Mikro
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis Mikro
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Analis Mikro'])->group(function () {
        Route::get('/shelf-life/analisis-mikro', [App\Http\Controllers\ShelfLife\AnalysisMikroController::class, 'index'])->name('shelf-life.analysis-mikro.index');
        Route::get('/shelf-life/analisis-mikro/show/{id}', [App\Http\Controllers\ShelfLife\AnalysisMikroController::class, 'show'])->name('shelf-life.analysis-mikro.show');
        Route::post('/shelf-life/analisis-mikro', [App\Http\Controllers\ShelfLife\AnalysisMikroController::class, 'store'])->name('shelf-life.analysis-mikro.store');
        Route::get('/shelf-life/analisis-mikro/get-mikro', [App\Http\Controllers\ShelfLife\AnalysisMikroController::class, 'getMikroData'])->name('shelf-life.analysis-mikro.get-mikro');
    });

    /*------------------------------------------
    Shelf Life - Result
    Roles: Head Of Dapartement, Supervisor, Foreman
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman'])->group(function () {
        Route::get('/shelf-life/hasil', [App\Http\Controllers\ShelfLife\ResultController::class, 'index'])->name('shelf-life.result.index');
        Route::get('/shelf-life/hasil/get-data', [App\Http\Controllers\ShelfLife\ResultController::class, 'getData'])->name('shelf-life.result.get-data');
        Route::post('/shelf-life/hasil/get-po', [App\Http\Controllers\ShelfLife\ResultController::class, 'getPoByDateAndStorage'])->name('shelf-life.result.get-po');
    });

    /*
|--------------------------------------------------------------------------
| RMPM
|--------------------------------------------------------------------------
| Roles: Head Of Dapartement, Supervisor, Foreman, Analis RM
|--------------------------------------------------------------------------
*/

    Route::middleware([
        'permission:rm-incoming-input|rm-sampling-input|rm-sampling-konfirmasi-jam|rm-sampling-gross-weight|rm-analisis-input|rm-analisis-disposisi-field|rm-analisis-disposisi-foreman|rm-analisis-disposisi-spv|rm-analisis-cetak-kode|rm-analisis-export|rm-master-edit|rm-masterdata|pm-incoming-input|pm-inner-outer-sampling|pm-inner-outer-input|pm-inner-outer-export|pm-karton-sampling|pm-karton-bct|pm-karton-berat|pm-karton-fisik|pm-karton-export|pm-pouch-sampling|pm-pouch-input|pm-pouch-export|pm-master-edit|pm-masterdata',
    ])->group(function (): void {

        /*
    |--------------------------------------------------------------------------
    | MENU RMPM
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/rmpm',
            [App\Http\Controllers\RMPMController::class, 'index']
        )->name('rmpm.index');

        Route::get(
            '/rmpm/rm',
            [App\Http\Controllers\RMPMController::class, 'rm']
        )->name('rmpm.rm')->middleware('permission:rm-incoming-input|rm-sampling-input|rm-sampling-konfirmasi-jam|rm-sampling-gross-weight|rm-analisis-input|rm-analisis-disposisi-field|rm-analisis-disposisi-foreman|rm-analisis-disposisi-spv|rm-analisis-cetak-kode|rm-analisis-export|rm-master-edit|rm-masterdata');

        Route::middleware(['user-access:Head Of Dapartement,Supervisor'])->group(function () {
            Route::get(
                '/rmpm/rm/{id}/edit',
                [App\Http\Controllers\RMPMController::class, 'edit']
            )->name('rmpm.edit');

            Route::put(
                '/rmpm/rm/{id}',
                [App\Http\Controllers\RMPMController::class, 'update']
            )->name('rmpm.update');
        });

        Route::delete(
            '/rmpm/rm/{id}',
            [App\Http\Controllers\RMPMController::class, 'destroy']
        )->name('rmpm.destroy');

        Route::post(
            '/rmpm/rm/{id}/approve-spv',
            [App\Http\Controllers\RMPMController::class, 'approveSpv']
        )->name('rmpm.rm.approve-spv');

        Route::post(
            '/rmpm/rm/bulk-approve-spv',
            [App\Http\Controllers\RMPMController::class, 'bulkApproveSpv']
        )->name('rmpm.rm.bulk-approve-spv');

        Route::get(
            '/rmpm/qrcode/{id}',
            [App\Http\Controllers\RMPMController::class, 'getQRCode']
        )->name('rmpm.qrcode');

        Route::get(
            '/rmpm/pm',
            [App\Http\Controllers\RMPMController::class, 'pm']
        )->name('rmpm.pm')->middleware('permission:pm-incoming-input|pm-inner-outer-sampling|pm-inner-outer-input|pm-inner-outer-export|pm-karton-sampling|pm-karton-bct|pm-karton-berat|pm-karton-fisik|pm-karton-export|pm-pouch-sampling|pm-pouch-input|pm-pouch-export|pm-master-edit|pm-masterdata');

        /*
|--------------------------------------------------------------------------
| PACKAGING MATERIAL - INCOMING
|--------------------------------------------------------------------------
*/

        Route::get(
            '/rmpm/pm/incoming/create',
            [PackagingIncomingController::class, 'index']
        )->name('rmpm.pm.incoming.create');

        Route::get(
            '/rmpm/pm/incoming',
            [PackagingIncomingController::class, 'index']
        )->name('rmpm.pm.incoming.index');

        Route::get(
            '/rmpm/pm/incoming/wpm-barang',
            [PackagingIncomingController::class, 'getWpmBarang']
        )->name('rmpm.pm.incoming.wpm-barang');

        Route::post(
            '/rmpm/pm/incoming',
            [PackagingIncomingController::class, 'store']
        )->name('rmpm.pm.incoming.store');

        Route::get(
            '/rmpm/pm/incoming/{packagingIncoming}/edit',
            [PackagingIncomingController::class, 'edit']
        )->name('rmpm.pm.incoming.edit');

        Route::put(
            '/rmpm/pm/incoming/{packagingIncoming}',
            [PackagingIncomingController::class, 'update']
        )->name('rmpm.pm.incoming.update');

        Route::delete(
            '/rmpm/pm/incoming/{packagingIncoming}',
            [PackagingIncomingController::class, 'destroy']
        )->name('rmpm.pm.incoming.destroy');


        /*
|--------------------------------------------------------------------------
| PACKAGING MATERIAL - INNER / OUTER
|--------------------------------------------------------------------------
*/

        Route::get('/rmpm/pm/inner-outer', [PackagingInnerOuterController::class, 'index'])->name('rmpm.pm.inner-outer');
        Route::get('/rmpm/pm/inner-outer/{packagingIncoming}/sampling', [PackagingInnerOuterController::class, 'sampling'])->name('rmpm.pm.inner-outer.sampling');
        Route::post('/rmpm/pm/inner-outer/{packagingIncoming}/sampling', [PackagingInnerOuterController::class, 'storeSampling'])->name('rmpm.pm.inner-outer.sampling.store');
        Route::get('/rmpm/pm/inner-outer/{packagingIncoming}/resume', [PackagingInnerOuterController::class, 'resume'])->name('rmpm.pm.inner-outer.resume');
        Route::get('/rmpm/pm/inner-outer/{packagingIncoming}/qrcode', [PackagingInnerOuterController::class, 'getQRCode'])->name('rmpm.pm.inner-outer.qrcode');

        /*
|--------------------------------------------------------------------------
| PACKAGING MATERIAL - KARTON
|--------------------------------------------------------------------------
*/

        Route::get(
            '/rmpm/pm/karton',
            [PackagingKartonController::class, 'index']
        )->name('rmpm.pm.karton');

        Route::get(
            '/rmpm/pm/karton/{packagingIncoming}/display',
            [RMPMController::class, 'pmKartonDisplay']
        )->name('rmpm.pm.karton.display');

        Route::get(
            '/rmpm/pm/karton/{packagingIncoming}/display/bct',
            [RMPMController::class, 'pmKartonBct']
        )->name('rmpm.pm.karton.bct');

        Route::post(
            '/rmpm/pm/karton/{packagingIncoming}/display/bct',
            [RMPMController::class, 'pmKartonBctStore']
        )->name('rmpm.pm.karton.bct.store');

        Route::get(
            '/rmpm/pm/karton/{packagingIncoming}/display/berat',
            [PackagingKartonController::class, 'berat']
        )->name('rmpm.pm.karton.berat');

        Route::get(
            '/rmpm/pm/karton/{packagingIncoming}/display/kondisi-fisik',
            [PackagingKartonController::class, 'kondisiFisik']
        )->name('rmpm.pm.karton.kondisi-fisik');

        Route::get(
            '/rmpm/pm/karton/{packagingIncoming}/sampling',
            [PackagingKartonController::class, 'sampling']
        )->name('rmpm.pm.karton.sampling');

        Route::post(
            '/rmpm/pm/karton/{packagingIncoming}/sampling',
            [PackagingKartonController::class, 'storeSampling']
        )->name('rmpm.pm.karton.sampling.store');

        /*
|--------------------------------------------------------------------------
| PACKAGING MATERIAL - POUCH
|--------------------------------------------------------------------------
*/

        Route::get(
            '/rmpm/pm/pouch',
            [PackagingPouchController::class, 'index']
        )->name('rmpm.pm.pouch');

        Route::get(
            '/rmpm/pm/pouch/{packagingIncoming}/sampling',
            [PackagingPouchController::class, 'sampling']
        )->name('rmpm.pm.pouch.sampling');

        Route::post(
            '/rmpm/pm/pouch/{packagingIncoming}/sampling',
            [PackagingPouchController::class, 'storeSampling']
        )->name('rmpm.pm.pouch.sampling.store');

        Route::get(
            '/rmpm/pm/pouch/{id}/qrcode',
            [PackagingPouchController::class, 'getQRCode']
        )->name('rmpm.pm.pouch.qrcode');

        Route::get(
            '/rmpm/pm/pouch/{packagingIncoming}/resume',
            [PackagingPouchController::class, 'resume']
        )->name('rmpm.pm.pouch.resume');

        /*
|--------------------------------------------------------------------------
| PACKAGING MATERIAL - MENU SAMPLING PM (KONDISI MOBIL, DOKUMEN, KEMASAN)
|--------------------------------------------------------------------------
*/
        Route::get(
            '/rmpm/pm/{packagingIncoming}/sampling-check',
            [PackagingSamplingCheckController::class, 'show']
        )->name('rmpm.pm.sampling-check.show');

        Route::post(
            '/rmpm/pm/{packagingIncoming}/sampling-check/mobil',
            [PackagingSamplingCheckController::class, 'storeMobil']
        )->name('rmpm.pm.sampling-check.mobil');

        Route::post(
            '/rmpm/pm/{packagingIncoming}/sampling-check/dokumen',
            [PackagingSamplingCheckController::class, 'storeDokumen']
        )->name('rmpm.pm.sampling-check.dokumen');

        Route::post(
            '/rmpm/pm/{packagingIncoming}/sampling-check/kemasan',
            [PackagingSamplingCheckController::class, 'storeKemasan']
        )->name('rmpm.pm.sampling-check.kemasan');

        /*
    |--------------------------------------------------------------------------
    | KONFIRMASI
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/rmpm/konfirmasi/{id}',
            [App\Http\Controllers\RMPMController::class, 'getKonfirmasi']
        )->name('rmpm.konfirmasi');

        Route::post(
            '/rmpm/konfirmasi/update',
            [App\Http\Controllers\RMPMController::class, 'updateKonfirmasi']
        )->name('rmpm.konfirmasi.update');

        /*
    |--------------------------------------------------------------------------
    | QR CODE
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/rmpm/qrcode/{id}',
            [App\Http\Controllers\RMPMController::class, 'getQRCode']
        )->name('rmpm.qrcode');

        /*
    |--------------------------------------------------------------------------
    | INTEGRASI VMS WAREHOUSE (VEHICLE DATA BY SPB)
    |--------------------------------------------------------------------------
    */
        Route::get(
            '/rmpm/vms/vehicles',
            [App\Http\Controllers\RMPMController::class, 'getVmsVehicleList']
        )->name('rmpm.vms.vehicles');

        Route::get(
            '/rmpm/vms/vehicle/{no_spb}',
            [App\Http\Controllers\RMPMController::class, 'getVmsVehicleBySpb']
        )->name('rmpm.vms.vehicle');

        /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA RM
    |--------------------------------------------------------------------------
    */

        Route::post(
            '/rmpm',
            [App\Http\Controllers\RMPMController::class, 'store']
        )->name('rmpm.store')->middleware('permission:rm-incoming-input');

        Route::get(
            '/rmpm/pm/incoming/create',
            [PackagingIncomingController::class, 'index']
        )->name('rmpm.pm.incoming.create');

        Route::get(
            '/rmpm/pm/incoming',
            [PackagingIncomingController::class, 'index']
        )->name('rmpm.pm.incoming.index');

        Route::post(
            '/rmpm/pm/incoming',
            [PackagingIncomingController::class, 'store']
        )->name('rmpm.pm.incoming.store');

        Route::get(
            '/rmpm/pm/incoming/{packagingIncoming}/edit',
            [PackagingIncomingController::class, 'edit']
        )->name('rmpm.pm.incoming.edit');

        Route::put(
            '/rmpm/pm/incoming/{packagingIncoming}',
            [PackagingIncomingController::class, 'update']
        )->name('rmpm.pm.incoming.update');

        Route::delete(
            '/rmpm/pm/incoming/{packagingIncoming}',
            [PackagingIncomingController::class, 'destroy']
        )->name('rmpm.pm.incoming.destroy');
        /*
    |--------------------------------------------------------------------------
    | ANALISA
    |--------------------------------------------------------------------------
    */

        Route::post(
            '/rmpm/update-disposisi/long-term',
            [App\Http\Controllers\RMPMController::class, 'updateDisposisiLongTerm']
        )->name('rmpm.update-disposisi.long-term');

        Route::post(
            '/analisa/rmpm/sampel',
            [App\Http\Controllers\RMPMController::class, 'storeSampel']
        )->name('rmpm.store.sampel');

        Route::post(
            '/analisa/rmpm/long-term',
            [App\Http\Controllers\RMPMController::class, 'storeLongTerm']
        )->name('rmpm.store.long-term');

        Route::post(
            '/analisa/rmpm/short-term',
            [App\Http\Controllers\RMPMController::class, 'storeShortTerm']
        )->name('rmpm.store.short-term');

        Route::post(
            '/analisa/rmpm/garam-gula',
            [App\Http\Controllers\RMPMController::class, 'storeGaramGula']
        )->name('rmpm.store.garam-gula');

        Route::post(
            '/analisa/rmpm/bahan-kering',
            [App\Http\Controllers\RMPMController::class, 'storeBahanKering']
        )->name('rmpm.store.bahan-kering');

        Route::post(
            '/analisa/rmpm/bahan-cair',
            [App\Http\Controllers\RMPMController::class, 'storeBahanCair']
        )->name('rmpm.store.bahan-cair');

        Route::post(
            '/analisa/rmpm/{id}/reset-draft',
            [App\Http\Controllers\RMPMController::class, 'resetDraft']
        )->name('rmpm.analisa.reset-draft');

        /*
    |--------------------------------------------------------------------------
    | SAMPLING - KONDISI MOBIL
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/sampling/kondisi_mobil/{id}',
            [App\Http\Controllers\Sampling\KondisiMobilController::class, 'show']
        )->name('sampling-kondisi-mobil.show');

        Route::post(
            '/sampling/kondisi_mobil',
            [App\Http\Controllers\Sampling\KondisiMobilController::class, 'store']
        )->name('sampling-kondisi-mobil.store')->middleware('permission:rm-sampling-input');

        Route::post(
            '/sampling/kondisi_mobil/update',
            [App\Http\Controllers\Sampling\KondisiMobilController::class, 'update']
        )->name('sampling-kondisi-mobil.update')->middleware('permission:rm-sampling-input');

        /*
    |--------------------------------------------------------------------------
    | SAMPLING - DOKUMEN
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/sampling/dokumen/{id}',
            [App\Http\Controllers\Sampling\DokumenController::class, 'show']
        )->name('sampling-dokumen.show');

        Route::post(
            '/sampling/dokumen',
            [App\Http\Controllers\Sampling\DokumenController::class, 'store']
        )->name('sampling-dokumen.store')->middleware('permission:rm-sampling-input');

        Route::post(
            '/sampling/dokumen/update',
            [App\Http\Controllers\Sampling\DokumenController::class, 'update']
        )->name('sampling-dokumen.update')->middleware('permission:rm-sampling-input');

        /*
    |--------------------------------------------------------------------------
    | SAMPLING - KEMASAN
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/sampling/kemasan/{id}',
            [App\Http\Controllers\Sampling\KemasanController::class, 'show']
        )->name('sampling-kemasan.show');

        Route::post(
            '/sampling/kemasan',
            [App\Http\Controllers\Sampling\KemasanController::class, 'store']
        )->name('sampling-kemasan.store')->middleware('permission:rm-sampling-input');

        Route::post(
            '/sampling/kemasan/update',
            [App\Http\Controllers\Sampling\KemasanController::class, 'update']
        )->name('sampling-kemasan.update')->middleware('permission:rm-sampling-input');

        /*
    |--------------------------------------------------------------------------
    | SAMPLING - RAW
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/sampling/raw/{id}',
            [App\Http\Controllers\Sampling\RawController::class, 'show']
        )->name('sampling-raw.show');

        Route::post(
            '/sampling/raw',
            [App\Http\Controllers\Sampling\RawController::class, 'store']
        )->name('sampling-raw.store')->middleware('permission:rm-sampling-input');

        Route::post(
            '/sampling/raw/update',
            [App\Http\Controllers\Sampling\RawController::class, 'update']
        )->name('sampling-raw.update')->middleware('permission:rm-sampling-input');

        /*
    |--------------------------------------------------------------------------
    | ROUTE DINAMIS HARUS PALING BAWAH
    |--------------------------------------------------------------------------
    */

        Route::get(
            '/rmpm/{id}/analisa',
            [App\Http\Controllers\RMPMController::class, 'showAnalisa']
        )->name('rmpm.analisa');

        Route::get(
            '/rmpm/{id}',
            [App\Http\Controllers\RMPMController::class, 'show']
        )->name('rmpm.show');
    });

    Route::middleware([
        'user-access:Head Of Dapartement,Supervisor,Foreman,Analis RM,QC,Analis Field,Analis Kimia',
    ])->group(function (): void {
        // Monitoring Storage Kimia
        Route::get('/monitoring-storage-kimia/getBatchData', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'getBatchData'])->name('monitoring-storage-kimia.getBatchData');
        Route::get('/monitoring-storage-kimia', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'index'])->name('monitoring-storage-kimia.index');
        Route::get('/monitoring-storage-kimia/get-last-revisi', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'getLastRevisi'])->name('monitoring-storage-kimia.getLastRevisi');
        Route::get('/monitoring-storage-kimia/get-available-additional-batch', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'getAvailableAdditionalBatch'])->name('monitoring-storage-kimia.getAvailableAdditionalBatch');
        Route::get('/monitoring-storage-kimia/get-jalan-bareng', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'getJalanBareng'])->name('monitoring-storage-kimia.getJalanBareng');
        Route::get('/monitoring-storage-kimia/{id}', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'show'])->name('monitoring-storage-kimia.show');
        Route::post('/monitoring-storage-kimia', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'store'])->name('monitoring-storage-kimia.store');
        Route::post('/monitoring-storage-kimia/revisi', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'storeRevisi'])->name('monitoring-storage-kimia.storeRevisi');
        Route::post('/monitoring-storage-kimia/cetak-code/{id}', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'cetakCode'])->name('monitoring-storage-kimia.cetak-code');

        Route::middleware([
            'user-access:Head Of Dapartement,Supervisor,Foreman',
        ])->group(function (): void {
            Route::get('/monitoring-storage-kimia/edit/{id}', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'edit'])->name('monitoring-storage-kimia.edit');
            Route::post('/monitoring-storage-kimia/update', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'update'])->name('monitoring-storage-kimia.update');
            Route::delete('/monitoring-storage-kimia/{id}', [App\Http\Controllers\MonitoringStorageKimiaController::class, 'destroy'])->name('monitoring-storage-kimia.destroy');
        });
    });

    /*------------------------------------------
    Pelarutan
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis Kimia
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Analis Kimia'])->group(function () {
        // Analisa - Pelarutan 1
        Route::get(
            '/pelarutan-1/menu',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'menu']
        )
            ->name('pelarutan-1.menu');

        Route::get(
            '/pelarutan-1',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'index']
        )
            ->name('pelarutan-1.index');

        Route::get(
            '/pelarutan-1/formulasi/',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'formulasi']
        )
            ->name('pelarutan-1.formulasi');

        Route::get(
            '/pelarutan-1/{id}',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'show']
        )
            ->name('pelarutan-1.show');

        Route::get(
            '/pelarutan-1/edit/{id}',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'edit']
        )
            ->name('pelarutan-1.edit');

        Route::post(
            '/pelarutan-1',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'update']
        )
            ->name('pelarutan-1.update');

        Route::post(
            '/pelarutan-1/draft',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'saveDraft']
        )
            ->name('pelarutan-1.draft.store');

        Route::get(
            '/scan/batch/pelarutan-1/{id}',
            [App\Http\Controllers\Analisa\Pelarutan1Controller::class, 'show_batch']
        )
            ->name('pelarutan-1.show_batch');

        // Analisa - Pelarutan 2
        Route::get('/pelarutan-2', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'index'])->name('pelarutan-2.index');
        Route::get('/pelarutan-2/formulasi/', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'formulasi'])->name('pelarutan-2.formulasi');
        Route::get('/pelarutan-2/{id}', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'show'])->name('pelarutan-2.show');
        Route::get('/pelarutan-2/batch/{id}', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'show_batch'])->name('pelarutan-2.show_batch');
        Route::get('/pelarutan-2/edit/{id}', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'edit'])->name('pelarutan-2.edit');
        Route::post('/pelarutan-2', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'update'])->name('pelarutan-2.update');
        Route::get('/scan/batch/pelarutan-2/{id}', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'show_batch'])->name('pelarutan-2.show_batch');
        Route::post('/pelarutan-2/draft', [App\Http\Controllers\Analisa\Pelarutan2Controller::class, 'saveDraft'])->name('pelarutan-2.draft.store');

        // Analisa - Export & Form Dokumen Pelarutan (HASIL ANALISIS PROSES PELARUTAN)
        Route::get('/pelarutan/export', [App\Http\Controllers\Analisa\PelarutanExportController::class, 'index'])->name('pelarutan.export.index');
        Route::get('/pelarutan/export/download', [App\Http\Controllers\Analisa\DocPelarutanController::class, 'exportExcel'])->name('pelarutan.export.download');
        Route::get('/pelarutan/export/download/{id}', [App\Http\Controllers\Analisa\PelarutanExportController::class, 'exportPoExcel'])->name('pelarutan.export.download-po');
        Route::get('/pelarutan/export/trace/{id}', [App\Http\Controllers\Analisa\PelarutanExportController::class, 'trace'])->name('pelarutan.export.trace');

        // Form Dokumen FRM/QLB/04/104/006-01 (Hasil Analisis Pasteurisasi dan Storage Tank)
        Route::get('/analisa/monitoring-turun-blending/export', [App\Http\Controllers\Analisa\PasteurisasiExportController::class, 'index'])->name('analisa.monitoring-turun-blending.export.index');
        Route::get('/analisa/monitoring-turun-blending/export/download', [App\Http\Controllers\Analisa\PasteurisasiExportController::class, 'exportExcel'])->name('analisa.monitoring-turun-blending.export.download');
        Route::get('/analisa/monitoring-turun-blending/export/download/{id}', [App\Http\Controllers\Analisa\PasteurisasiExportController::class, 'exportPoExcel'])->name('analisa.monitoring-turun-blending.export.download-po');
        Route::get('/analisa/monitoring-turun-blending/export/trace/{id}', [App\Http\Controllers\Analisa\PasteurisasiExportController::class, 'trace'])->name('analisa.monitoring-turun-blending.export.trace');
        Route::get('/doc-pasteurisasi-storage', [App\Http\Controllers\Analisa\DocPasteurisasiStorageController::class, 'index'])->name('doc-pasteurisasi-storage.index');
        Route::get('/doc-pasteurisasi-storage/fetch', [App\Http\Controllers\Analisa\DocPasteurisasiStorageController::class, 'fetchData'])->name('doc-pasteurisasi-storage.fetch');
        Route::post('/doc-pasteurisasi-storage/store', [App\Http\Controllers\Analisa\DocPasteurisasiStorageController::class, 'store'])->name('doc-pasteurisasi-storage.store');
        Route::get('/doc-pasteurisasi-storage/export', [App\Http\Controllers\Analisa\DocPasteurisasiStorageController::class, 'exportExcel'])->name('doc-pasteurisasi-storage.export');
        Route::get('/doc-pasteurisasi-storage/print/{id}', [App\Http\Controllers\Analisa\DocPasteurisasiStorageController::class, 'printView'])->name('doc-pasteurisasi-storage.print');

        // Form Dokumen Hasil Analisis Proses Pelarutan (GGA & GGAS)
        Route::get('/doc-pelarutan', [App\Http\Controllers\Analisa\DocPelarutanController::class, 'index'])->name('doc-pelarutan.index');
        Route::get('/doc-pelarutan/fetch', [App\Http\Controllers\Analisa\DocPelarutanController::class, 'fetchData'])->name('doc-pelarutan.fetch');
        Route::post('/doc-pelarutan/store', [App\Http\Controllers\Analisa\DocPelarutanController::class, 'store'])->name('doc-pelarutan.store');
        Route::get('/doc-pelarutan/export', [App\Http\Controllers\Analisa\DocPelarutanController::class, 'exportExcel'])->name('doc-pelarutan.export');
        Route::get('/doc-pelarutan/print/{id}', [App\Http\Controllers\Analisa\DocPelarutanController::class, 'printView'])->name('doc-pelarutan.print');

        // Form Dokumen Hasil Analisis Proses Blending (FRM/QLB/04/104/005-01)
        Route::get('/doc-blending-awal', [App\Http\Controllers\Analisa\DocBlendingAwalController::class, 'index'])->name('doc-blending-awal.index');
        Route::get('/doc-blending-awal/fetch', [App\Http\Controllers\Analisa\DocBlendingAwalController::class, 'fetchData'])->name('doc-blending-awal.fetch');
        Route::post('/doc-blending-awal/store', [App\Http\Controllers\Analisa\DocBlendingAwalController::class, 'store'])->name('doc-blending-awal.store');
        Route::get('/doc-blending-awal/export', [App\Http\Controllers\Analisa\DocBlendingAwalController::class, 'exportExcel'])->name('doc-blending-awal.export');
        Route::get('/doc-blending-awal/print/{id}', [App\Http\Controllers\Analisa\DocBlendingAwalController::class, 'printView'])->name('doc-blending-awal.print');

        // Form Dokumen Form Adjustment (FRM/QLB/04/104/011-00)
        Route::get('/doc-adjustment', [App\Http\Controllers\Analisa\DocAdjustmentController::class, 'index'])->name('doc-adjustment.index');
        Route::get('/doc-adjustment/fetch', [App\Http\Controllers\Analisa\DocAdjustmentController::class, 'fetchData'])->name('doc-adjustment.fetch');
        Route::post('/doc-adjustment/store', [App\Http\Controllers\Analisa\DocAdjustmentController::class, 'store'])->name('doc-adjustment.store');
        Route::get('/doc-adjustment/export', [App\Http\Controllers\Analisa\DocAdjustmentController::class, 'exportExcel'])->name('doc-adjustment.export');
        Route::get('/doc-adjustment/print/{id}', [App\Http\Controllers\Analisa\DocAdjustmentController::class, 'printView'])->name('doc-adjustment.print');

        // Form Dokumen Hasil Kalkulasi Raw Material (Gula Tebu / Gula Kelapa)
        Route::get('/doc-rm', [App\Http\Controllers\Analisa\DocRmController::class, 'index'])->name('doc-rm.index')->middleware('permission:rm-analisis-export');
        Route::get('/doc-rm/export', [App\Http\Controllers\Analisa\DocRmController::class, 'exportExcel'])->name('doc-rm.export');
        Route::post('/doc-rm/update-bps', [App\Http\Controllers\Analisa\DocRmController::class, 'updateStandartBps'])->name('doc-rm.update-bps');

        // Form Dokumen Hasil Pemeriksaan Packaging Material (Karton, Pouch, Inner Sachet)
        Route::get('/doc-pm', [App\Http\Controllers\Analisa\DocPmController::class, 'index'])->name('doc-pm.index')->middleware('permission:pm-inner-outer-export|pm-karton-export|pm-pouch-export');
        Route::get('/doc-pm/export', [App\Http\Controllers\Analisa\DocPmController::class, 'exportExcel'])->name('doc-pm.export')->middleware('permission:pm-inner-outer-export|pm-karton-export|pm-pouch-export');

        // Analisa - Blending Awal - Kimia
        Route::get('/analisa/blending-awal/index', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'index'])->name('analisa.blending-awal.index');
        Route::get('/analisa/blending-awal/formulasi', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'formulasi'])->name('analisa.blending-awal.formulasi');
        Route::get('/analisa/blending-awal/edit/{id}', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'edit'])->name('analisa.blending-awal.edit');
        Route::get('/analisa/blending-awal/show/{id}', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'show'])->name('analisa.blending-awal.show');
        Route::post('/analisa/blending-awal/update', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'update'])->name('analisa.blending-awal.update');
        Route::get('scan/batch/blending-awal/{id}', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'show_batch'])->name('analisa.blending-awal.show_batch');
        Route::post('analisa/blending-awal/draft', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'saveDraft'])->name('analisa.blending-awal.draft.store');
        Route::post('/analisa/blending-awal/foreman-draft', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'saveForemanDraft'])->name('analisa.blending-awal.foreman-draft.store');
        Route::get('/analisa/blending-awal/export', [App\Http\Controllers\Analisa\BlendingExportController::class, 'index'])->name('analisa.blending-awal.export.index');
        Route::get('/analisa/blending-awal/export/download', [App\Http\Controllers\Analisa\BlendingExportController::class, 'exportExcel'])->name('analisa.blending-awal.export.download');
        Route::get('/analisa/blending-awal/export/download/{id}', [App\Http\Controllers\Analisa\BlendingExportController::class, 'exportPoExcel'])->name('analisa.blending-awal.export.download-po');
        Route::get('/analisa/blending-awal/export/adjust', [App\Http\Controllers\Analisa\BlendingExportController::class, 'exportAdjustExcel'])->name('analisa.blending-awal.export.adjust');
        Route::get('/analisa/blending-awal/export/adjust/{id}', [App\Http\Controllers\Analisa\BlendingExportController::class, 'exportAdjustPoExcel'])->name('analisa.blending-awal.export.adjust-po');
        Route::get('/analisa/blending-awal/export/trace/{id}', [App\Http\Controllers\Analisa\BlendingExportController::class, 'trace'])->name('analisa.blending-awal.export.trace');

        // Analisa - Monitoring Turun Blending
        Route::get('/analisa/monitoring-turun-blending', [App\Http\Controllers\Analisa\MonitoringTurunBlendingController::class, 'index'])->name('analisa.monitoring-turun-blending.index');
        Route::get('/analisa/monitoring-turun-blending/edit/{id}', [App\Http\Controllers\Analisa\MonitoringTurunBlendingController::class, 'edit'])->name('analisa.monitoring-turun-blending.edit');
        Route::get('/analisa/monitoring-turun-blending/show/{id}', [App\Http\Controllers\Analisa\MonitoringTurunBlendingController::class, 'show'])->name('analisa.monitoring-turun-blending.show');
        Route::post('/analisa/monitoring-turun-blending/update', [App\Http\Controllers\Analisa\MonitoringTurunBlendingController::class, 'update'])->name('analisa.monitoring-turun-blending.update');
        Route::get('/scan/batch/monitoring-turun-blending/{id}', [App\Http\Controllers\Analisa\MonitoringTurunBlendingController::class, 'show_batch'])->name('analisa.monitoring-turun-blending.show_batch');
        Route::post('/analisa/monitoring-turun-blending/draft', [App\Http\Controllers\Analisa\MonitoringTurunBlendingController::class, 'saveDraft'])->name('analisa.monitoring-turun-blending.draft.store');

        // Analisa - Monitoring Pasteurisasi
        Route::get('/analisa/monitoring-pasteurisasi', [App\Http\Controllers\Analisa\MonitoringPasteurisasiController::class, 'index'])->name('analisa.monitoring-pasteurisasi.index');
        Route::get('/analisa/monitoring-pasteurisasi/edit/{id}', [App\Http\Controllers\Analisa\MonitoringPasteurisasiController::class, 'edit'])->name('analisa.monitoring-pasteurisasi.edit');
        Route::get('/analisa/monitoring-pasteurisasi/show/{id}', [App\Http\Controllers\Analisa\MonitoringPasteurisasiController::class, 'show'])->name('analisa.monitoring-pasteurisasi.show');
        Route::post('/analisa/monitoring-pasteurisasi/update', [App\Http\Controllers\Analisa\MonitoringPasteurisasiController::class, 'update'])->name('analisa.monitoring-pasteurisasi.update');
        Route::post('/analisa/monitoring-pasteurisasi/draft', [App\Http\Controllers\Analisa\MonitoringPasteurisasiController::class, 'saveDraft'])->name('analisa.monitoring-pasteurisasi.draft.store');
        Route::get('/scan/batch/monitoring-pasteurisasi/{id}', [App\Http\Controllers\Analisa\MonitoringPasteurisasiController::class, 'show_batch'])->name('analisa.monitoring-pasteurisasi.show_batch');


        // Analisa - Monitoring Storage Kimia
        Route::get('/analisa/monitoring-storage-kimia', [App\Http\Controllers\Analisa\MonitoringStorageKimiaController::class, 'index'])->name('analisa.monitoring-storage-kimia.index');
        Route::get('/analisa/monitoring-storage-kimia/summary/{id}', [App\Http\Controllers\Analisa\MonitoringStorageKimiaController::class, 'summary'])->name('analisa.monitoring-storage-kimia.summary');
        Route::get('/analisa/monitoring-storage-kimia/edit/{id}', [App\Http\Controllers\Analisa\MonitoringStorageKimiaController::class, 'edit'])->name('analisa.monitoring-storage-kimia.edit');
        Route::get('/analisa/monitoring-storage-kimia/show/{id}', [App\Http\Controllers\Analisa\MonitoringStorageKimiaController::class, 'show'])->name('analisa.monitoring-storage-kimia.show');
        Route::post('/analisa/monitoring-storage-kimia/update', [App\Http\Controllers\Analisa\MonitoringStorageKimiaController::class, 'update'])->name('analisa.monitoring-storage-kimia.update');
        Route::get('/scan/batch/monitoring-storage-kimia/{id}', [App\Http\Controllers\Analisa\MonitoringStorageKimiaController::class, 'show_batch'])->name('analisa.monitoring-storage-kimia.show_batch');

        // Analis - Monitoring Before Use
        Route::get('/scan/monitoring-storage-before-use/{id}', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'analisa'])->name('monitoring-storage-before-use.analisa');
        Route::post('/analisa/monitoring-storage-before-use', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'storeAnalisa'])->name('monitoring-storage-before-use.storeAnalisa');
    });

    /*------------------------------------------
    Monitoring Pasteurisasi & Storage
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis Kimia, Analis Field, Analis Mikro
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman,Analis Kimia,Analis Field,Analis Mikro'])->group(function () {
        // Menu Blending
        Route::get('/analisa/blending-awal/menu', [App\Http\Controllers\Analisa\BlendingAwalController::class, 'menu'])->name('analisa.blending-awal.menu');

        // Menu Monitoring
        Route::get('/analisa/monitoring-turun-blending/menu', [App\Http\Controllers\Analisa\MonitoringTurunBlendingController::class, 'menu'])->name('analisa.monitoring-turun-blending.menu');

        // Analisa - Monitoring Storage Mikro
        Route::get('/analisa/monitoring-storage-mikro/index', [App\Http\Controllers\Analisa\MonitoringStorageMikroController::class, 'index'])->name('analisa.monitoring-storage-mikro.index');
        Route::get('/analisa/monitoring-storage-mikro/get-blending-data', [App\Http\Controllers\Analisa\MonitoringStorageMikroController::class, 'getData'])->name('analisa.monitoring-storage-mikro.getData');
        Route::get('/analisa/monitoring-storage-mikro/edit/{id}', [App\Http\Controllers\Analisa\MonitoringStorageMikroController::class, 'edit'])->name('analisa.monitoring-storage-mikro.edit');
        Route::get('/analisa/monitoring-storage-mikro/show/{id}', [App\Http\Controllers\Analisa\MonitoringStorageMikroController::class, 'show'])->name('analisa.monitoring-storage-mikro.show');
        Route::post('/analisa/monitoring-storage-mikro/update', [App\Http\Controllers\Analisa\MonitoringStorageMikroController::class, 'update'])->name('analisa.monitoring-storage-mikro.update');
        Route::get('/scan/batch/monitoring-storage-mikro/{id}', [App\Http\Controllers\Analisa\MonitoringStorageMikroController::class, 'show_batch'])->name('analisa.monitoring-storage-mikro.show_batch');

        // Analisa - Blending Awal - Mikro
        Route::get('/analisa/blending-awal/mikro/index', [App\Http\Controllers\Analisa\BlendingAwalMikroController::class, 'index'])->name('analisa.blending-awal-mikro.index');
        Route::get('/analisa/blending-awal/mikro/get-blending-data', [App\Http\Controllers\Analisa\BlendingAwalMikroController::class, 'getBlendingData'])->name('analisa.blending-awal-mikro.getBlendingData');
        Route::get('/analisa/blending-awal/mikro/edit/{id}', [App\Http\Controllers\Analisa\BlendingAwalMikroController::class, 'edit'])->name('analisa.blending-awal-mikro.edit');
        Route::get('/analisa/blending-awal/mikro/show/{id}', [App\Http\Controllers\Analisa\BlendingAwalMikroController::class, 'show'])->name('analisa.blending-awal-mikro.show');
        Route::post('/analisa/blending-awal/mikro/draft', [App\Http\Controllers\Analisa\BlendingAwalMikroController::class, 'saveDraft'])->name('analisa.blending-awal-mikro.draft.store');
        Route::post('/analisa/blending-awal/mikro/update', [App\Http\Controllers\Analisa\BlendingAwalMikroController::class, 'update'])->name('analisa.blending-awal-mikro.update');
        Route::get('/scan/batch/blending-awal-mikro/{id}', [App\Http\Controllers\Analisa\BlendingAwalMikroController::class, 'show_batch'])->name('analisa.blending-awal-mikro.show_batch');

        // Monitoring Storage Before Use
        Route::get('/monitoring-storage-before-use', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'index'])->name('monitoring-storage-before-use.index');
        Route::get('/monitoring-storage-before-use/show/{id}', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'show'])->name('monitoring-storage-before-use.show');
        Route::get('/monitoring-storage-before-use/edit/{id}', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'edit'])->name('monitoring-storage-before-use.edit');
        Route::post('/monitoring-storage-before-use', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'store'])->name('monitoring-storage-before-use.store');
        Route::delete('/monitoring-storage-before-use/{id}', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'destroy'])->name('monitoring-storage-before-use.destroy');
        Route::post('monitoring-storage-before-use/{id}/approve', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'approve'])->name('monitoring-storage-before-use.approve');
        Route::post('monitoring-storage-before-use/{id}/flushing', [App\Http\Controllers\MonitoringStorageBeforeUseController::class, 'flushing'])->name('monitoring-storage-before-use.flushing');

        // Monitoring Daily Tank
        Route::get('/monitoring-daily-tank/menu', [App\Http\Controllers\MonitoringDailyTankController::class, 'menu'])->name('monitoring-daily-tank.menu');
        Route::get('/monitoring-daily-tank', [App\Http\Controllers\MonitoringDailyTankController::class, 'index'])->name('monitoring-daily-tank.index');
        Route::post('/monitoring-daily-tank', [App\Http\Controllers\MonitoringDailyTankController::class, 'store'])->name('monitoring-daily-tank.store');
        Route::get('/monitoring-daily-tank/show/{id}', [App\Http\Controllers\MonitoringDailyTankController::class, 'show'])->name('monitoring-daily-tank.show');
        Route::get('/monitoring-daily-tank/edit/{id}', [App\Http\Controllers\MonitoringDailyTankController::class, 'edit'])->name('monitoring-daily-tank.edit');
        Route::delete('/monitoring-daily-tank/{id}', [App\Http\Controllers\MonitoringDailyTankController::class, 'destroy'])->name('monitoring-daily-tank.destroy');
        Route::post('/monitoring-daily-tank/get-po', [App\Http\Controllers\MonitoringDailyTankController::class, 'getPoByDateAndStorage'])->name('monitoring-daily-tank.get-po');

        // Analisa - Monitoring Daily Tank - Kimia
        Route::get('/analisa/monitoring-daily-tank/kimia/get-data', [App\Http\Controllers\Analisa\MonitoringDailyTankKimiaController::class, 'getData'])->name('analisa.monitoring-daily-tank-kimia.getData');
        Route::get('/analisa/monitoring-daily-tank-kimia/{id}', [App\Http\Controllers\Analisa\MonitoringDailyTankKimiaController::class, 'show'])->name('analisa.monitoring-daily-tank-kimia.show');
        Route::post('/analisa/monitoring-daily-tank/kimia/update', [App\Http\Controllers\Analisa\MonitoringDailyTankKimiaController::class, 'update'])->name('analisa.monitoring-daily-tank-kimia.update');

        // Analisa - Monitoring Daily Tank - Mikro
        Route::get('/analisa/monitoring-daily-tank/mikro/get-data', [App\Http\Controllers\Analisa\MonitoringDailyTankMikroController::class, 'getData'])->name('analisa.monitoring-daily-tank-mikro.getData');
        Route::get('/analisa/monitoring-daily-tank-mikro/{id}', [App\Http\Controllers\Analisa\MonitoringDailyTankMikroController::class, 'show'])->name('analisa.monitoring-daily-tank-mikro.show');
        Route::post('/analisa/monitoring-daily-tank/mikro/update', [App\Http\Controllers\Analisa\MonitoringDailyTankMikroController::class, 'update'])->name('analisa.monitoring-daily-tank-mikro.update');
    });

    /*------------------------------------------
    Notifikasi
    Roles: Head Of Dapartement, Supervisor, Foreman
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor,Foreman'])->group(function () {
        Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/unread', [App\Http\Controllers\NotificationController::class, 'unreadNotifications'])->name('notifications.unreadNotifications');
        Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
        Route::post('/notifications/mark-read/{id}', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    });

    /*------------------------------------------
    Master Data - Pengguna
    Roles: Head Of Dapartement, Supervisor Only
    --------------------------------------------*/
    Route::middleware(['user-access:Head Of Dapartement,Supervisor'])->group(function () {
        Route::get('/pengguna', [App\Http\Controllers\UsersController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [App\Http\Controllers\UsersController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{id}', [App\Http\Controllers\UsersController::class, 'edit'])->name('users.edit');
        Route::patch('/pengguna/{id}/toggle-status', [App\Http\Controllers\UsersController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('/pengguna/{id}', [App\Http\Controllers\UsersController::class, 'destroy'])->name('users.destroy');

        // Master Organisasi (khusus Admin / Head Of Dapartement)
        Route::middleware(['user-access:Head Of Dapartement'])->group(function () {
            Route::get('/master/organization', [App\Http\Controllers\MasterOrganisasiController::class, 'index'])->name('master-organisasi.index');
            Route::post('/master/organization/departemen', [App\Http\Controllers\MasterOrganisasiController::class, 'storeDepartemen'])->name('master-organisasi.departemen.store');
            Route::delete('/master/organization/departemen/{id}', [App\Http\Controllers\MasterOrganisasiController::class, 'destroyDepartemen'])->name('master-organisasi.departemen.destroy');
            Route::post('/master/organization/bagian', [App\Http\Controllers\MasterOrganisasiController::class, 'storeBagian'])->name('master-organisasi.bagian.store');
            Route::delete('/master/organization/bagian/{id}', [App\Http\Controllers\MasterOrganisasiController::class, 'destroyBagian'])->name('master-organisasi.bagian.destroy');
            Route::post('/master/organization/jabatan', [App\Http\Controllers\MasterOrganisasiController::class, 'storeJabatan'])->name('master-organisasi.jabatan.store');
            Route::delete('/master/organization/jabatan/{id}', [App\Http\Controllers\MasterOrganisasiController::class, 'destroyJabatan'])->name('master-organisasi.jabatan.destroy');
        });

        // Manajemen Permissions, Roles & Otorisasi (Permissions & Roles khusus ITE / Head Of Dapartement)
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::middleware(['user-access:Head Of Dapartement'])->group(function () {
                Route::get('/permissions', [App\Http\Controllers\PermissionController::class, 'permissionsIndex'])->name('permissions.index');
                Route::post('/permissions', [App\Http\Controllers\PermissionController::class, 'storePermission'])->name('permissions.store');
                Route::delete('/permissions/{id}', [App\Http\Controllers\PermissionController::class, 'destroyPermission'])->name('permissions.destroy');

                Route::get('/roles', [App\Http\Controllers\PermissionController::class, 'rolesIndex'])->name('roles.index');
                Route::post('/roles', [App\Http\Controllers\PermissionController::class, 'storeRole'])->name('roles.store');
                Route::delete('/roles/{id}', [App\Http\Controllers\PermissionController::class, 'destroyRole'])->name('roles.destroy');
                Route::post('/roles/{id}/permissions', [App\Http\Controllers\PermissionController::class, 'syncRolePermissions'])->name('roles.permissions.sync');
            });

            Route::get('/users/permissions', [App\Http\Controllers\PermissionController::class, 'userPermissionsIndex'])->name('users.permissions.index');
            Route::get('/users/{id}/permissions', [App\Http\Controllers\PermissionController::class, 'getUserPermissions'])->name('users.permissions.show');
            Route::post('/users/{id}/permissions', [App\Http\Controllers\PermissionController::class, 'syncUserPermissions'])->name('users.permissions.sync');

            Route::get('/users/roles', [App\Http\Controllers\PermissionController::class, 'userRolesIndex'])->name('users.roles.index');
            Route::post('/users/{id}/roles', [App\Http\Controllers\PermissionController::class, 'syncUserRoles'])->name('users.roles.sync');
        });
    });



    /*------------------------------------------
        Master Data - Warna
        Roles: Foreman, Supervisor, Head Of Dapartement
        --------------------------------------------*/
    Route::middleware(['user-access:Foreman,Supervisor,Head Of Dapartement'])->group(function () {
        Route::get('/warna', [App\Http\Controllers\ColorController::class, 'index'])->name('colors.index');
        Route::post('/warna', [App\Http\Controllers\ColorController::class, 'store'])->name('colors.store');
        Route::get('/warna/{id}', [App\Http\Controllers\ColorController::class, 'edit'])->name('colors.edit');
        Route::delete('/warna/{id}', [App\Http\Controllers\ColorController::class, 'destroy'])->name('colors.destroy');
    });


    /*------------------------------------------
        Packaging Sampling Online
        Roles:
        - Head Of Dapartement
        - Supervisor
        - Foreman
        - QC
        --------------------------------------------*/
    Route::middleware([
        'user-access:Head Of Dapartement,Supervisor,Foreman,QC',
    ])->group(function (): void {

        /*
            * URL yang dihasilkan:
            *
            * /packaging-sampling/inner
            * /packaging-sampling/outer
            * /packaging-sampling/karton
            * /packaging-sampling/others
            *
            * Parameter {jenis?} dibuat opsional.
            * Jika tidak diberikan, IncomingController
            * menggunakan nilai default "inner".
            */
        Route::get(
            '/packaging-sampling/{jenis?}',
            [IncomingController::class, 'index']
        )->name('incoming.index');
    });


    /*------------------------------------------
        Master Data - Jenis Incoming
        Read-only, tanpa create/edit/delete
        Roles:
        - Head Of Dapartement
        - Supervisor
        - Foreman
        --------------------------------------------*/
    Route::middleware([
        'user-access:Head Of Dapartement,Supervisor,Foreman',
    ])->group(function (): void {

        Route::resource(
            'jenis-incoming',
            JenisIncomingController::class
        )->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);
    });

    Route::resource(
        'jenis-material',
        JenisMaterialController::class
    )->only([
        'index',
        'store',
        'edit',
        'destroy',
    ]);

    Route::resource(
        'supplier',
        SupplierController::class
    )->only([
        'index',
        'store',
        'edit',
        'destroy',
    ]);

    Route::resource(
        'sampling-status',
        SamplingStatusController::class
    )->only([
        'index',
        'store',
        'edit',
        'destroy',
    ]);

    Route::resource(
        'uom',
        UomController::class
    )->only([
        'index',
        'store',
        'edit',
        'destroy',
    ]);

    Route::resource(
        'recommendation',
        RecommendationController::class
    )->only([
        'index',
        'store',
        'edit',
        'destroy',
    ]);

    Route::resource(
        'nonconformity-type',
        NonconformityTypeController::class
    )->only([
        'index',
        'store',
        'edit',
        'destroy',
    ]);

    // Scan Kempu
    Route::prefix('scan-kempu')->name('scan-kempu.')->middleware(['auth'])->group(function () {
        Route::get('/report', [ScanKempuController::class, 'report'])->name('report');
        Route::get('/dashboard', fn() => redirect()->route('scan-kempu.report'))->name('dashboard');
        Route::get('/', [ScanKempuController::class, 'report'])->name('index');

        // QC PM
        Route::prefix('pm')->name('pm.')->group(function () {
            Route::get('/', [ScanKempuController::class, 'pmIndex'])->name('index');
            Route::get('/bulk', [ScanKempuController::class, 'bulkView'])->name('bulk');
        });
        // QC Proses
        Route::prefix('proses')->name('proses.')->group(function () {
            Route::get('/', [ScanKempuController::class, 'prosesIndex'])->name('index');
        });
        // Scanner Biasa
        Route::get('/scan/{type}', [ScanKempuController::class, 'scan'])->name('scan');

        // Report API Proxy
        Route::get('/report/data', [ScanKempuController::class, 'reportData'])->name('report.data');
        Route::get('/report/stats', [ScanKempuController::class, 'reportStats'])->name('report.stats');
        Route::get('/report/export', [ScanKempuController::class, 'reportExport'])->name('report.export');
        Route::get('/report/history/{id}', [ScanKempuController::class, 'reportHistory'])->name('report.history');
        Route::get('/report/photo', [ScanKempuController::class, 'photoProxy'])->name('report.photo');

        // Traceability & Stats Data
        Route::get('/traceability/data', [ScanKempuController::class, 'traceabilityData'])->name('traceability.data');
        Route::get('/traceability/history/{id}', [ScanKempuController::class, 'traceabilityHistory'])->name('traceability.history');
        Route::get('/traceability/stats', [ScanKempuController::class, 'traceabilityStats'])->name('traceability.stats');

        // Edit Data Kempu (Master, Siklus Reused / PO, Status) & Edit Transaksi Scan - Otorisasi Khusus
        Route::prefix('edit-data')->name('edit-data.')->middleware(['permission:kempu-edit-data'])->group(function () {
            Route::get('/{id}', [ScanKempuController::class, 'editDataShow'])->name('show');
            Route::post('/{id}', [ScanKempuController::class, 'editDataUpdate'])->name('update');
        });
        Route::prefix('edit-scan')->name('edit-scan.')->middleware(['permission:kempu-edit-data'])->group(function () {
            Route::get('/{historyId}', [ScanKempuController::class, 'editScanShow'])->name('show');
            Route::post('/{historyId}', [ScanKempuController::class, 'editScanUpdate'])->name('update');
        });
    });

    /*------------------------------------------
    Master Data RM (Raw Material)
    Roles: Head Of Dapartement, Supervisor, Foreman, Analis RM, Analis Field
    --------------------------------------------*/
    Route::middleware([
        'permission:rm-masterdata',
    ])->group(function (): void {
        Route::resource(
            'master-data-rm/jenis-bahan',
            MasterJenisBahanController::class
        )->names('master-jenis-bahan')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::resource(
            'master-data-rm/form-laporan',
            App\Http\Controllers\MasterFormRmController::class
        )->names('master-form-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::get(
            'master-data-rm/group/get-by-jenis-bahan/{jenisBahanId}',
            [MasterGroupRmController::class, 'getByJenisBahan']
        )->name('master-group-rm.get-by-jenis-bahan');

        Route::resource(
            'master-data-rm/group',
            MasterGroupRmController::class
        )->names('master-group-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::get(
            'master-data-rm/supplier/get-all-active',
            [MasterSupplierRmController::class, 'getAllActive']
        )->name('master-supplier-rm.get-all-active');

        Route::get(
            'master-data-rm/supplier/get-by-jenis-bahan/{jenisBahanId}',
            [MasterSupplierRmController::class, 'getByJenisBahan']
        )->name('master-supplier-rm.get-by-jenis-bahan');

        Route::resource(
            'master-data-rm/supplier',
            MasterSupplierRmController::class
        )->names('master-supplier-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::get(
            'master-data-rm/asal-bahan/get-all-active',
            [MasterAsalBahanController::class, 'getAllActive']
        )->name('master-asal-bahan.get-all-active');

        Route::get(
            'master-data-rm/asal-bahan/get-by-jenis-bahan/{jenisBahanId}',
            [MasterAsalBahanController::class, 'getByJenisBahan']
        )->name('master-asal-bahan.get-by-jenis-bahan');

        Route::get(
            'master-data-rm/asal-bahan/get-by-supplier/{supplierId}',
            [MasterAsalBahanController::class, 'getBySupplier']
        )->name('master-asal-bahan.get-by-supplier');

        Route::resource(
            'master-data-rm/asal-bahan',
            MasterAsalBahanController::class
        )->names('master-asal-bahan')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::get(
            'master-data-rm/glassware/active-data',
            [MasterGlasswareController::class, 'getActiveData']
        )->name('master-glassware.active-data');

        Route::post(
            'master-data-rm/glassware/reset-usage',
            [MasterGlasswareController::class, 'resetUsage']
        )->name('master-glassware.reset-usage');

        Route::resource(
            'master-data-rm/glassware',
            MasterGlasswareController::class
        )->names('master-glassware')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::get(
            'master-data-rm/standar/get-by-jenis',
            [MasterStandarRmController::class, 'getActiveByJenis']
        )->name('master-standar-rm.get-by-jenis');

        Route::resource(
            'master-data-rm/standar',
            MasterStandarRmController::class
        )->names('master-standar-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::get('master-data-rm/parameter', function () {
            return redirect()->route('master-warna-rm.index');
        })->name('master-parameter-rm.index');

        Route::get(
            'master-data-rm/parameter/active-options',
            [MasterParameterRmController::class, 'getActiveOptions']
        )->name('master-parameter-rm.active-options');

        Route::resource(
            'master-data-rm/warna',
            MasterWarnaRmController::class
        )->names('master-warna-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::resource(
            'master-data-rm/aroma',
            MasterAromaRmController::class
        )->names('master-aroma-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);

        Route::resource(
            'master-data-rm/organo',
            MasterOrganoRmController::class
        )->names('master-organo-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);
    });

    /*------------------------------------------
        Master Data Fisik RM (Dikelola oleh Foreman ke atas)
        Roles: Head Of Dapartement, Supervisor, Foreman
        --------------------------------------------*/
    Route::middleware([
        'user-access:Head Of Dapartement,Supervisor,Foreman',
    ])->group(function (): void {
        Route::resource(
            'master-data-rm/fisik',
            MasterFisikRmController::class
        )->names('master-fisik-rm')->only([
            'index',
            'store',
            'edit',
            'destroy',
        ]);
    });
});
