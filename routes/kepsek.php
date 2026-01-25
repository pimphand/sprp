<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Kepsek\DashboardController as KepsekDashboard;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\Kepsek\EligibilityController;
use App\Http\Controllers\Kepsek\PipNominationController as KPip;
use App\Http\Controllers\Kepsek\ReportKepsekController;
use App\Http\Controllers\Kepsek\ArrearsKepsekController;
use App\Http\Controllers\Kepsek\AttendanceController as KepsekAttendanceController;
use App\Http\Controllers\Kepsek\LessonScheduleController;
use App\Http\Controllers\Kepsek\LetterKepsekController;

Route::middleware(['auth', 'role:kepala_sekolah'])->prefix('kepsek')->name('kepsek.')->group(function () {
    Route::get('dashboard', [KepsekDashboard::class, 'index'])->name('dashboard');

    Route::get('fee-types', [FeeTypeController::class, 'kepsekIndex'])->name('fee-types.index');

    Route::prefix('eligibility')->name('eligibility.')->group(function () {
        Route::get('/', [EligibilityController::class, 'index'])->name('index');
        Route::get('/{exam}/students', [EligibilityController::class, 'showStudents'])->whereNumber('exam')->name('students');
        Route::post('/{exam}/override/{student}', [EligibilityController::class, 'storeOverride'])->whereNumber('exam')->whereNumber('student')->name('override.store');
    });

    Route::prefix('pip')->name('pip.')->group(function () {
        Route::post('set-fiscal-year', [KPip::class, 'setFiscalYear'])->name('setFiscalYear');
        Route::get('nominations', [KPip::class, 'index'])->name('nominations.index');
        Route::get('nominations/{nomination}', [KPip::class, 'show'])->whereNumber('nomination')->name('nominations.show');
    });

    Route::prefix('monitoring-keuangan')->name('monitoring.')->group(function () {
        Route::get('pemasukan', [ReportKepsekController::class, 'dailyIncomeSummary'])->name('pemasukan');
        Route::get('ajax/summary', [ReportKepsekController::class, 'ajaxSummary'])->name('ajax.summary');
        Route::get('ajax/transactions', [ReportKepsekController::class, 'ajaxTransactions'])->name('ajax.transactions');
        Route::get('jenis-biaya', [ReportKepsekController::class, 'feeTypeIndex'])->name('fee_type');
        Route::get('rekap', [ReportKepsekController::class, 'index'])->name('rekap');
        Route::get('rekap-vertikal/preview', [ReportKepsekController::class, 'previewVerticalRecapitulation'])->name('rekap_vertical.preview');
        Route::get('tunggakan', [ArrearsKepsekController::class, 'index'])->name('tunggakan');
        Route::get('tunggakan/non-aktif', [ArrearsKepsekController::class, 'inactiveIndex'])->name('tunggakan.inactive');
        Route::get('tunggakan/kelas/{class}', [ArrearsKepsekController::class, 'showClassDetails'])->whereNumber('class')->name('tunggakan.class_details');
        Route::get('tunggakan/siswa/{student}', [ArrearsKepsekController::class, 'showDetails'])->whereNumber('student')->name('tunggakan.details');
        Route::post('tunggakan/publish', [ArrearsKepsekController::class, 'publishMonthlyArrears'])->name('tunggakan.publish');
    });

    Route::get('kehadiran/siswa', [KepsekAttendanceController::class, 'studentsPage'])->name('students.index');
    Route::get('kehadiran/siswa/data', [KepsekAttendanceController::class, 'studentsData'])->name('students.data');

    Route::get('jadwal', [LessonScheduleController::class, 'showActive'])->name('lesson-schedules.view');
    Route::get('jadwal/{scheduleSet}', [LessonScheduleController::class, 'show'])->whereNumber('scheduleSet')->name('lesson-schedules.show');
    Route::get('jadwal/{scheduleSet}/recap-data', [LessonScheduleController::class, 'getRecapData'])->whereNumber('scheduleSet')->name('lesson-schedules.recap-data');

    Route::prefix('surat')->name('surat.')->group(function () {
        Route::get('/', [LetterKepsekController::class, 'index'])->name('index');
        Route::get('{letter}/approval', [LetterKepsekController::class, 'approval'])->whereNumber('letter')->name('approval');
        Route::post('{letter}/approve', [LetterKepsekController::class, 'approve'])->whereNumber('letter')->name('approve');
        Route::post('{letter}/sendback', [LetterKepsekController::class, 'sendBack'])->whereNumber('letter')->name('send-back');
    });
});
