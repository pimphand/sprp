<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Yayasan\DashboardController;
use App\Http\Controllers\Yayasan\AcademicYearController;
use App\Http\Controllers\Yayasan\ManagedSchoolController;
use App\Http\Controllers\Yayasan\MonitoringKeuanganController;
use App\Http\Controllers\Yayasan\Monitoring\DailyIncomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Yayasan\ArrearsController as YayasanArrearsController;

Route::middleware(['auth', 'role:yayasan'])->prefix('yayasan')->as('yayasan.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('academic-years', [AcademicYearController::class, 'index'])->name('academic-years.index');
        Route::get('academic-years/create', [AcademicYearController::class, 'create'])->name('academic-years.create');
        Route::post('academic-years', [AcademicYearController::class, 'store'])->name('academic-years.store');
        Route::get('academic-years/{academicYear}/edit', [AcademicYearController::class, 'edit'])->name('academic-years.edit');
        Route::put('academic-years/{academicYear}', [AcademicYearController::class, 'update'])->name('academic-years.update');
        Route::delete('academic-years/{academicYear}', [AcademicYearController::class, 'destroy'])->name('academic-years.destroy');
        Route::post('academic-years/{academicYear}/set-active-ajax', [AcademicYearController::class, 'setActiveAjax'])->name('academic-years.set-active-ajax');
        Route::resource('schools', ManagedSchoolController::class)->names('schools')->except(['show']);
        Route::post('schools/{school}/test-connection', [ManagedSchoolController::class, 'testConnection'])->name('schools.test-connection');
        Route::resource('users', UserController::class)->except(['show'])->names('users');
        Route::post('users/{user}/reset-session', [UserController::class, 'resetSession'])->name('users.reset-session');
        Route::prefix('monitoring-keuangan')->name('monitoring.')->group(function () {
            Route::get('pemasukan', [DailyIncomeController::class, 'index'])->name('daily_income');
            Route::get('pemasukan/summary', [DailyIncomeController::class, 'ajaxSummary'])->name('daily_income.summary');
            Route::get('pemasukan/transactions', [DailyIncomeController::class, 'ajaxTransactions'])->name('daily_income.transactions');
            Route::get('/jenis-biaya', [MonitoringKeuanganController::class, 'feeTypes'])->name('fee_types');
            Route::get('/laporan', [MonitoringKeuanganController::class, 'recap'])->name('recap');
            Route::get('/laporan-vertikal', [MonitoringKeuanganController::class, 'recapVertical'])->name('recap-vertical');
        });
        Route::prefix('tunggakan')->name('arrears.')->group(function () {
            Route::get('/', [YayasanArrearsController::class, 'index'])->name('index');
            Route::get('class-details', [YayasanArrearsController::class, 'classDetails'])->name('class-details');
            Route::get('student-details', [YayasanArrearsController::class, 'studentDetails'])->name('student-details');
        });
    });