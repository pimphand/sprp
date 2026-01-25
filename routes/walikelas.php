<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WaliKelas\StudentController;
use App\Http\Controllers\WaliKelas\ReportController;
use App\Http\Controllers\WaliKelas\PipController;
use App\Http\Controllers\WaliKelas\AttendanceController;
use App\Http\Controllers\WaliKelas\LeaveController;
use App\Http\Controllers\WaliKelas\StudentCaseController;
use App\Http\Controllers\WaliKelas\HomeVisitController; // Pastikan ini ada
use App\Http\Controllers\TeachingJournalController;

/*
|--------------------------------------------------------------------------
| Rute Panel Wali Kelas
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth', 'role:wali_kelas', 'sync_roles', 'employee_readonly'])
    ->prefix('walikelas')
    ->name('walikelas.')
    ->group(function () {

        Route::get('/', fn() => redirect()->route('walikelas.students.index'));

        // 1. Grup Manajemen Siswa
        Route::prefix('siswa')->name('students.')->group(function() {
            Route::get('/', [StudentController::class, 'index'])->name('index');
            Route::get('/export/excel', [StudentController::class, 'exportExcel'])->name('export.excel');
            Route::get('/{student}', [StudentController::class, 'show'])->name('show');
            
            // Grup Nested Home Visit (Show & Store)
            Route::prefix('{student}/kunjungan')->name('visits.')->group(function() {
                // ▼▼▼ PASTIKAN RUTE INI ADA ▼▼▼
                Route::get('/', [HomeVisitController::class, 'show'])->name('show'); // Tampilkan daftar visit & form tambah
                // ▲▲▲ AKHIR PERUBAHAN ▲▲▲
                Route::post('/', [HomeVisitController::class, 'store'])->name('store'); // Simpan visit baru
            });
        });

        // 2. Monitoring Keuangan
        Route::prefix('keuangan')->name('reports.')->group(function() {
            Route::get('/pemasukan', [ReportController::class, 'paymentSummary'])->name('payments.summary');
            Route::get('/ajax/summary', [ReportController::class, 'ajaxSummary'])->name('ajax.summary');
            Route::get('/ajax/transactions', [ReportController::class, 'ajaxTransactions'])->name('ajax.transactions');
            Route::get('/tunggakan', [ReportController::class, 'arrears'])->name('arrears.index');
            Route::get('/tunggakan/detail/{student}', [ReportController::class, 'arrearsDetails'])->name('arrears.details');
        });

        // 3. Program Indonesia Pintar (PIP)
        Route::prefix('pip')->name('pip.')->group(function() {
            Route::get('/', [PipController::class, 'index'])->name('index');
            Route::get('/{nomination}', [PipController::class, 'show'])->name('show');
        });

        // 4. Kehadiran
        Route::prefix('kehadiran')->name('attendance.')->group(function() {
            Route::get('/rekap', [AttendanceController::class, 'report'])->name('report');
            Route::get('/rekap/data', [AttendanceController::class, 'reportData'])->name('data');
            Route::get('/izin-sakit', [LeaveController::class, 'index'])->name('leaves.index');
            Route::get('/izin-sakit/data', [LeaveController::class, 'data'])->name('leaves.data');
            Route::post('/izin-sakit/{id}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
            Route::post('/izin-sakit/{id}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
            Route::get('/izin-sakit/file/{id}', [LeaveController::class, 'file'])->name('leaves.file');
        });

        Route::get('/teaching-journal/recap', [TeachingJournalController::class, 'recap'])
            ->name('teaching-journal.recap');

        // 5. Catatan Kasus Siswa
        Route::prefix('kasus-siswa')->name('cases.')->group(function() {
            Route::get('/', [StudentCaseController::class, 'index'])->name('index');

            // ✳️ Rute yang pakai /edit dan /download HARUS DI ATAS sebelum /{student}
            Route::get('/edit/{case}', [StudentCaseController::class, 'edit'])->name('edit');
            Route::put('/{case}', [StudentCaseController::class, 'update'])->name('update');
            Route::delete('/{case}', [StudentCaseController::class, 'destroy'])->name('destroy');
            Route::get('/download-agreement/{caseId}', [StudentCaseController::class, 'downloadAgreement'])->name('download.agreement');

            // ✳️ Baru rute show/store per siswa di bawah
            Route::get('/{student}', [StudentCaseController::class, 'show'])->name('show');
            Route::post('/{student}', [StudentCaseController::class, 'store'])->name('store');
        });

        // Rute Home Visit (Edit, Update, Destroy - Tidak Nested)
        Route::prefix('kunjungan')->name('visits.')->group(function() {
             Route::get('/{visit}/edit', [HomeVisitController::class, 'edit'])->name('edit');
             Route::put('/{visit}', [HomeVisitController::class, 'update'])->name('update');
             Route::delete('/{visit}', [HomeVisitController::class, 'destroy'])->name('destroy');
             Route::get('/download-sheet/{visitId}', [HomeVisitController::class, 'downloadSheet'])->name('download.sheet');
        });
        
    });
