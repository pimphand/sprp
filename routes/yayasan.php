<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Yayasan\DashboardController;
use App\Http\Controllers\Yayasan\AcademicYearController;
use App\Http\Controllers\Yayasan\ManagedSchoolController;
use App\Http\Controllers\Yayasan\MonitoringKeuanganController;
use App\Http\Controllers\Yayasan\Monitoring\DailyIncomeController;

Route::middleware(['auth', 'role:yayasan'])
    ->prefix('yayasan')
    ->as('yayasan.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Tahun ajaran (sudah ada)
        Route::get('academic-years', [AcademicYearController::class, 'index'])->name('academic-years.index');
        Route::get('academic-years/create', [AcademicYearController::class, 'create'])->name('academic-years.create');
        Route::post('academic-years', [AcademicYearController::class, 'store'])->name('academic-years.store');
        Route::get('academic-years/{academicYear}/edit', [AcademicYearController::class, 'edit'])->name('academic-years.edit');
        Route::put('academic-years/{academicYear}', [AcademicYearController::class, 'update'])->name('academic-years.update');
        Route::delete('academic-years/{academicYear}', [AcademicYearController::class, 'destroy'])->name('academic-years.destroy');
        Route::post('academic-years/{academicYear}/set-active-ajax', [AcademicYearController::class, 'setActiveAjax'])
            ->name('academic-years.set-active-ajax');

        // === KONEKSI SEKOLAH (baru) ===
        Route::resource('schools', ManagedSchoolController::class)
            ->names('schools')
            ->except(['show']);

        Route::prefix('monitoring-keuangan')->name('monitoring.')->group(function (){
                Route::get('pemasukan', [DailyIncomeController::class, 'index'])->name('daily_income');
                Route::get('pemasukan/summary', [DailyIncomeController::class, 'ajaxSummary'])->name('daily_income.summary');
                Route::get('pemasukan/transactions', [DailyIncomeController::class, 'ajaxTransactions'])->name('daily_income.transactions');

                Route::get('/tunggakan', [MonitoringKeuanganController::class, 'arrears'])->name('arrears');

                Route::get('/jenis-biaya', [MonitoringKeuanganController::class, 'feeTypes'])->name('fee_types');

                Route::get('/laporan', [MonitoringKeuanganController::class, 'recap'])->name('recap');
            });
    });
