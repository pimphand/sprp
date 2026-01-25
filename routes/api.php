<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\YayasanDashboardController;
use App\Models\SchoolReference;
use App\Http\Controllers\Api\YayasanReportController;
use App\Http\Controllers\Api\YayasanArrearsController;
use App\Http\Controllers\Api\YayasanFeeTypeReportController;
use App\Http\Controllers\Api\YayasanReportRecapController;
use App\Http\Controllers\Api\TransferStudentController;

// Lookup sekolah (dipakai yayasan atau front-end lain)
Route::get('school-lookup', function (Request $request) {
    $q = trim((string) $request->query('q',''));
    if ($q === '') return response()->json([]);

    $rows = SchoolReference::query()
        ->where(fn($w)=>$w->where('name','like',"%{$q}%")
                         ->orWhere('npsn','like',"%{$q}%"))
        ->orderBy('name')->limit(25)
        ->get(['id','name','npsn','address']);

    return response()->json($rows->map(fn($s)=>[
        'id'      => (string) $s->id,
        'label'   => $s->name,
        'npsn'    => $s->npsn,
        'address' => $s->address,
    ]));
})->name('api.school.lookup');

// Pindahkan blok "regions" dari web.php ke sini, lalu hapus yang di web.php
Route::prefix('regions')->group(function () {
    Route::get('/provinces', [RegionController::class, 'provinces'])->name('api.regions.provinces');
    Route::get('/province/{id}', [RegionController::class, 'province'])->name('api.regions.province');
    Route::get('/regencies/{provinceId}', [RegionController::class, 'regencies'])->name('api.regions.regencies');
    Route::get('/regency/{id}', [RegionController::class, 'regency'])->name('api.regions.regency');
    Route::get('/districts/{regencyId}', [RegionController::class, 'districts'])->name('api.regions.districts');
    Route::get('/district/{id}', [RegionController::class, 'district'])->name('api.regions.district');
    Route::get('/villages/{districtId}', [RegionController::class, 'villages'])->name('api.regions.villages');
    Route::get('/village/{id}', [RegionController::class, 'village'])->name('api.regions.village');
});

// Semua API yang diakses yayasan → wajib X-Spr-School-Key
Route::prefix('yayasan')->middleware('school.api')->group(function () {
    Route::get('dashboard-summary', [YayasanDashboardController::class, 'summary'])
        ->name('api.yayasan.dashboard-summary');

    Route::prefix('reports')->group(function () {
        Route::get('daily-income/summary',      [YayasanReportController::class, 'dailyIncomeSummary']);
        Route::get('daily-income/transactions', [YayasanReportController::class, 'dailyIncomeTransactions']);
    });

    Route::get('arrears-summary',          [YayasanArrearsController::class,     'summary'])->name('api.yayasan.arrears-summary');
    Route::get('arrears-class-details',    [YayasanArrearsController::class,     'classDetails'])->name('api.yayasan.arrears-class-details');
    Route::get('arrears-student-details',  [YayasanArrearsController::class,     'studentDetails'])->name('api.yayasan.arrears-student-details');

    Route::get('reports/fee-types',        [YayasanFeeTypeReportController::class, 'getReportData'])->name('api.yayasan.reports.fee-types');

    Route::get('get-classes',                      [YayasanReportRecapController::class, 'getClassesForYear'])->name('api.yayasan.get-classes');
    Route::get('reports/recapitulation',           [YayasanReportRecapController::class, 'getRecapData'])->name('api.yayasan.reports.recapitulation');
    Route::get('reports/recapitulation-vertical',  [YayasanReportRecapController::class, 'getRecapVerticalData'])->name('api.yayasan.reports.recapitulation-vertical');
});

// API transfer siswa lintas sekolah via exit_transfer_key
Route::prefix('transfer')
    ->middleware('school_transfer_api') // 🔒 pakai SCHOOL_API_KEY
    ->group(function () {
        Route::post('lookup-by-key',  [TransferStudentController::class, 'lookupByKey']);
        Route::post('invalidate-key', [TransferStudentController::class, 'invalidateKey']);
    });
