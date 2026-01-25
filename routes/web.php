<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| USE: Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\PublicValidationController;
use App\Http\Controllers\PublicLessonPlanValidationController;
use App\Http\Controllers\PublicSchoolCalendarValidationController;

// Umum
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcademicYearSessionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentLockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ArrearsController;
use App\Http\Controllers\PaymentReceiptChromeController;
use App\Http\Controllers\HistoricalDataController;
use App\Http\Controllers\FeeTypeStatsController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\IncomingLetterController;

// Yayasan
use App\Http\Controllers\Yayasan\DashboardController as YayasanDashboard;
use App\Http\Controllers\Yayasan\ReportController as YayasanReport;
use App\Http\Controllers\Yayasan\AcademicYearController as YayasanAcademicYearController;


// Admin Sekolah
use App\Http\Controllers\AdminSekolah\DashboardController as AdminSekolahDashboard;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\AdminSekolah\SchoolProfileController;
use App\Http\Controllers\SchoolSettingsController;
use App\Http\Controllers\AdminSekolah\AdmissionInfoController;
use App\Http\Controllers\AdminSekolah\TinyUploadController;

// Admin (modul pegawai, ujian, surat, perizinan)
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeeAccountRoleController;
use App\Http\Controllers\Admin\EmployeeEmploymentController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\LetterAdminController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\LetterDivisionUserController;
use App\Http\Controllers\Admin\UserPermissionController;
  use App\Http\Controllers\Admin\LetterReportController;
  use App\Http\Controllers\Admin\BackupController;
  use App\Http\Controllers\Admin\PaymentLockSettingsController;
  use App\Http\Controllers\Admin\PaymentPinController;

// PPDB Portal & Auth
use App\Http\Controllers\Auth\PPDBRegisterController;
use App\Http\Controllers\PPDBPortal\StudentPortalController as PPDBStudentPortalController;
use App\Http\Controllers\PPDBPortal\SchoolLookupController;
use App\Http\Controllers\PPDBPortal\TestController;

// Portal Siswa internal
use App\Http\Controllers\StudentPortalController;

// API Ref/Region
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\RefMajorController;
use App\Http\Controllers\RegionSearchController;

// Kehadiran/Attendance (area admin tampilan & kebijakan)
use App\Http\Controllers\Admin\Attendance\AdminAttendanceController;
use App\Http\Controllers\Admin\Attendance\SchoolCalendarController;
use App\Http\Controllers\Admin\Attendance\AttendancePolicyController;
use App\Http\Controllers\Admin\Attendance\DutyRosterController;
use App\Http\Controllers\Admin\Schedule\LessonScheduleController;
use App\Http\Controllers\Admin\Attendance\EmployeeAttendanceController as AdminEmployeeAttendanceController;
use App\Http\Controllers\Admin\Attendance\EmployeeAttendanceSettingController;
use App\Http\Controllers\Admin\Attendance\EmployeeAttendanceRequestController;
use App\Http\Controllers\Admin\LessonPlanApprovalController;
use App\Http\Controllers\Admin\HistoricalAttendanceController;
use App\Http\Controllers\Portal\StudentLeaveController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\PicketLeaveController;
use App\Http\Controllers\AttendanceDashboardController;


// Piket (kalender pendidikan & operasional)
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\PiketController;
use App\Http\Controllers\PicketRosterController;
use App\Http\Controllers\Picket\ManualAttendanceController;

// Bendahara
use App\Http\Controllers\Bendahara\DashboardController as BendaharaDashboard;
use App\Http\Controllers\Bendahara\PpdbController as BendPpdb;
use App\Http\Controllers\Bendahara\RefundController as Refunds;
use App\Http\Controllers\HistoricalPaymentController;

// Kepsek/TAS
use App\Http\Controllers\Tas\DashboardController as TasDashboard;

// Dispensasi/Eligibility & Panitia Ujian
use App\Http\Controllers\Kepsek\EligibilityController;
use App\Http\Controllers\ExamCommitteeController;

// Pembebasan (Exemptions)
use App\Http\Controllers\Exemptions\SpecificExemptionController;
use App\Http\Controllers\Exemptions\ArrearsExemptionController;
use App\Http\Controllers\Admin\PipSettingController;

// Guru
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;

use App\Http\Controllers\Admin\PipNominationController;
use App\Http\Controllers\StudentPipPortalController;
use App\Http\Controllers\Admin\PipDisbursementController;
use App\Http\Controllers\Admin\PipNominationController as AdminPipNominationController;
use App\Http\Controllers\Admin\PipRequirementSchemaController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\LessonPlanController;
use App\Http\Controllers\LessonPlanMaterialController;
use App\Http\Controllers\Curriculum\LessonPlanController as CurriculumLessonPlanController;
use App\Http\Controllers\Kepsek\LessonPlanController as KepsekLessonPlanController;


use App\Http\Controllers\Admin\SchoolSubjectController;
use App\Http\Controllers\Admin\ScheduleSetController;
use App\Http\Controllers\Admin\ClassSubjectController;
use App\Http\Controllers\Admin\SchoolHolidayController;
use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\SubjectGroupController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\TeachingJournalController;

use App\Http\Controllers\Auth\RegistrasiController;
use App\Http\Controllers\Api\YayasanReportController;
use App\Http\Controllers\Admin\YayasanApiKeyController;
/*
|--------------------------------------------------------------------------
| RUTE PUBLIK & API (TIDAK PERLU LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/v/{token}', [PublicValidationController::class, 'validateLetter'])->name('public.letter.validate');
Route::get('/public/lesson-plans/{material}', [PublicLessonPlanValidationController::class, 'show'])
    ->name('public.lesson-plans.validate');
Route::get('/public/school-calendars/{calendar}', [PublicSchoolCalendarValidationController::class, 'show'])
    ->name('public.school-calendars.validate');
Route::get('registrasi', [RegistrasiController::class, 'index'])->name('registrasi.index');
Route::post('registrasi', [RegistrasiController::class, 'store'])->name('registrasi.store');
Route::get('/p/{receiptNumber}', [PaymentController::class, 'validateReceipt'])->name('public.payments.validate')->where('receiptNumber', '[A-Za-z0-9\-\_\.]+');

Route::get('/', fn () => redirect()->route('login'));

// PPDB pendaftaran (guest)
Route::middleware('guest')->group(function () {
    Route::get('/ppdb/register', [PPDBRegisterController::class, 'create'])->name('ppdb.register');
    Route::post('/ppdb/register', [PPDBRegisterController::class, 'store'])->name('ppdb.register.store');
});

// API reference untuk frontend
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/ref-majors/search', [RefMajorController::class, 'search'])->name('ref-majors.search');
    Route::get('/schools/search', [SchoolLookupController::class, 'search'])->name('schools.search');

    Route::prefix('regions')->name('regions.')->group(function () {
        Route::get('/provinces', [RegionController::class, 'provinces'])->name('provinces');
        Route::get('/regencies/{provinceId}', [RegionController::class, 'regencies'])->name('regencies');
        Route::get('/districts/{regencyId}', [RegionController::class, 'districts'])->name('districts');
        Route::get('/villages/{districtId}', [RegionController::class, 'villages'])->name('villages');
        Route::get('/combo', [RegionSearchController::class,'mixed'])->name('combo');
    });
});

Route::get('/public/exam-card/{assignment}/{token}', [\App\Http\Controllers\PublicExamCardController::class, 'show'])
    ->name('public.exam-card.show');
Route::get('/public/exam-room/{exam}/{room}/{session}/{token}', [App\Http\Controllers\PublicExamCardController::class, 'showRoom'])
    ->name('public.exam-room.show');

/*
|--------------------------------------------------------------------------
| RUTE AUTH (LOGIN & VERIFIKASI)
|--------------------------------------------------------------------------
*/
    Route::middleware(['auth', 'verified'])->group(function () {

    // Umum pasca login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/set-academic-year', [AcademicYearSessionController::class, 'set'])->name('academic-year.set');
    Route::post('/session/clear-selected-year', function (Illuminate\Http\Request $request) {
        $request->session()->forget('selected_academic_year_id');
        $to = $request->input('redirect', route('arrears.index'));
        return redirect()->to($to)->with('success', 'Tahun ajaran terpilih telah dihapus.');
    })->name('session.clear_selected_year');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/kehadiran', [AttendanceDashboardController::class, 'index'])->name('attendance.home');
    Route::get('/kehadiran/data', [AttendanceDashboardController::class, 'data'])->name('attendance.home.data');
    Route::get('/gtk/attendance', [EmployeeAttendanceController::class, 'index'])->name('employee.attendance');
    Route::post('/gtk/attendance', [EmployeeAttendanceController::class, 'store'])->name('employee.attendance.store');
    Route::post('/gtk/attendance/request', [EmployeeAttendanceController::class, 'storeRequest'])->name('employee.attendance.request.store');
    Route::get('/gtk/attendance/recap', [EmployeeAttendanceController::class, 'recap'])->name('employee.attendance.recap');
    Route::prefix('guru/rpp')->middleware('role:guru|kepala_sekolah|kurikulum|waka_kurikulum|admin_sekolah|yayasan')->name('lesson-plans.')->group(function () {
            // CRUD Utama
            Route::get('/', [LessonPlanController::class, 'index'])->name('index');
            Route::get('/create', [LessonPlanController::class, 'create'])->name('create'); // Form Pilih Mapel
            Route::post('/', [LessonPlanController::class, 'store'])->name('store');       // Proses Generate Jadwal
            Route::post('/{lessonPlan}/generate-timeline', [LessonPlanController::class, 'generateTimeline'])->name('generate_timeline');
            Route::post('/{lessonPlan}/generate-ai', [LessonPlanController::class, 'generateContent'])->name('generate_ai');
            Route::get('/create-ai', [LessonPlanController::class, 'createDraft'])->name('create_ai'); 
            Route::post('/generate-content', [LessonPlanController::class, 'generateContent'])->name('generate-content');
            Route::get('/{lessonPlan}', [LessonPlanController::class, 'show'])->name('show'); // Halaman Detail Timeline
            Route::post('/generate-master', [LessonPlanController::class, 'generateMaster'])->name('generate-master');
            Route::post('/ai-preference', [LessonPlanController::class, 'updateAiPreference'])->name('ai-preference');
            Route::post('/check-existing-master', [LessonPlanController::class, 'checkExistingMasterPlan'])->name('check-existing-master');
            Route::post('/adopt-master/{id}', [LessonPlanController::class, 'adoptMasterPlan'])->name('adopt-master');
            Route::post('/materials/{material}/duplicate', [LessonPlanController::class, 'duplicateMaterial'])->name('material.duplicate');
            Route::get('/materials/{material}/similar', [LessonPlanController::class, 'similarMaterials'])->name('material.similar');
            Route::get('/materials/{material}/preview', [LessonPlanController::class, 'previewMaterialForCopy'])->name('material.preview-copy');
            // Fitur Tambahan (Edit Manual / AI nanti)
            Route::get('/{lessonPlan}/edit', [LessonPlanController::class, 'edit'])->name('edit');
            Route::put('/{lessonPlan}', [LessonPlanController::class, 'update'])->name('update');
            
            // Fitur Cetak & Validasi
            Route::get('/{lessonPlan}/preview', [LessonPlanController::class, 'preview'])->name('preview');
            Route::get('/{lessonPlan}/pdf', [LessonPlanController::class, 'pdf'])->name('pdf');
            Route::post('/{lessonPlan}/submit', [LessonPlanController::class, 'submit'])->name('submit');
            Route::post('/{lessonPlan}/reviews', [LessonPlanController::class, 'storeReview'])->name('reviews.store');

            // Fitur Meeting Harian (Absen & Nilai)
            Route::get('/meeting/{meeting}', [LessonPlanController::class, 'meeting'])->name('meeting');
            Route::post('/meeting/{meeting}', [LessonPlanController::class, 'saveMeeting'])->name('meeting.save');
            Route::put('/materials/{material}/metadata', [LessonPlanMaterialController::class, 'updateMetadata'])->name('material.update-metadata');
            Route::delete('/{lessonPlan}', [LessonPlanController::class, 'destroy'])->name('destroy');

            Route::get('/{lessonPlan}/editor', function (\App\Models\LessonPlan $lessonPlan) {
        // Tampilkan view editor (pastikan file resources/views/guru/lesson-plans/editor.blade.php sudah ada)
        return view('guru.lesson-plans.editor', compact('lessonPlan'));
    })->name('editor');
    
    // Proses Simpan dari Editor (Draft / Validasi)
    Route::put('/{lessonPlan}/update-content', [LessonPlanController::class, 'updateContent'])->name('update-content');

            Route::post('/materials/{material}/generate', [LessonPlanMaterialController::class, 'generate'])->name('material.generate');
            Route::post('/materials/{material}/gate-complete', [LessonPlanMaterialController::class, 'markGateCompleted'])->name('material.gate-complete');
            Route::post('/materials/{material}/gate-progress', [LessonPlanMaterialController::class, 'updateGateProgress'])->name('material.gate-progress');
            Route::post('/materials/{material}/reviews', [LessonPlanMaterialController::class, 'storeReview'])->name('material.reviews.store');
            Route::post('/materials/{material}/curriculum-notes', [LessonPlanMaterialController::class, 'updateCurriculumNotes'])->name('material.curriculum-notes');
            Route::post('/materials/{material}/curriculum-review', [LessonPlanMaterialController::class, 'confirmCurriculumReview'])->name('material.curriculum-review');
            Route::get('/materials/{material}/download-pdf', [LessonPlanMaterialController::class, 'downloadPdf'])->name('material.download-pdf');
    
    // 2. Buka Editor Spesifik Materi
    Route::get('/materials/{material}/editor', [LessonPlanMaterialController::class, 'editor'])->name('material.editor');
    
    // 3. Simpan Update Materi
    Route::put('/materials/{material}/update', [LessonPlanMaterialController::class, 'update'])->name('material.update');
    Route::get('/materials/{material}/versions/{version}', [LessonPlanMaterialController::class, 'showVersion'])->name('material.versions.show');
    Route::post('/materials/{material}/versions/{version}/restore', [LessonPlanMaterialController::class, 'restoreVersion'])->name('material.versions.restore');
        });

    // Surat Masuk cepat
    Route::get('/surat-masuk', [IncomingLetterController::class, 'index'])->name('surat.masuk.index');
    Route::post('/surat/{surat}/upload-scan', [LetterController::class, 'uploadScan'])->name('surat.upload-scan.form');

    // Cetak Label Kursi Ujian (akses umum pasca login)
    Route::get('/admin/exams/{exam}/seat-labels', [ExamController::class, 'printSeatLabels'])->name('admin.exams.seating.labels');
    Route::get('/admin/exams/{exam}/seating/labels-all', [ExamController::class, 'downloadAllSeatLabels'])->name('admin.exams.seating.labels_all');
    Route::get('/admin/exams/{exam}/print-envelope-recap', [ExamController::class, 'printEnvelopeRecap'])
    ->name('admin.exams.print.envelope_recap');
    // Surat keluar (user level)
    Route::get('/surat', [LetterController::class, 'index'])->name('surat.index');
    // --- TAMBAHKAN 2 BARIS INI ---
    Route::get('/surat/create', [LetterController::class, 'create'])->name('surat.create');
    Route::post('/surat', [LetterController::class, 'store'])->name('surat.store');
    Route::get('/surat/{surat}/edit', [LetterController::class, 'edit'])->name('surat.edit');
    Route::put('/surat/{surat}', [LetterController::class, 'update'])->name('surat.update');
    Route::delete('/surat/{surat}', [LetterController::class, 'destroy'])->name('surat.destroy');
    Route::get('/surat/book', [LetterController::class, 'showBookForm'])->name('surat.book.form');
    Route::post('/surat/book', [LetterController::class, 'processBooking'])->name('surat.book.process');
    Route::get('/surat/{letter}/upload-booked', [LetterController::class, 'uploadBookedForm'])->name('surat.upload-booked');
    Route::post('/surat/{letter}/upload-booked', [LetterController::class, 'uploadBookedStore'])->name('surat.upload-booked.store');
    Route::get('/surat/{letter}/upload-pdf', [LetterController::class, 'uploadPdfForm'])->name('surat.upload-pdf.form');
    Route::put('/surat/{letter}/upload-pdf/update-signature-type', [LetterController::class, 'updateUploadedSignatureType'])
    ->name('surat.upload-pdf.update-signature-type');

    Route::post('/surat/{letter}/upload-pdf', [LetterController::class, 'uploadPdfStore'])->name('surat.upload-pdf.store');
    Route::get('/surat/{letter}/upload-pdf/preview', [LetterController::class, 'uploadPdfPreview'])
    ->name('surat.upload-pdf.preview');
    Route::get('/surat/{letter}/upload-pdf/file', [LetterController::class, 'serveUploadedPdf'])
    ->name('surat.upload-pdf.file');
    Route::post('/surat/{letter}/upload-pdf/send', [LetterController::class, 'sendUploadedPdf'])->name('surat.upload-pdf.send');
    Route::patch('/surat/{surat}/quick-update', [LetterController::class, 'quickUpdate'])->name('surat.quick-update');
    Route::get('/surat/{letter}/approval', [LetterController::class, 'showApproval'])->name('surat.approval');
    Route::post('/surat/{letter}/approval', [LetterController::class, 'processApproval'])->name('surat.approval.process');
    Route::get('/surat/{letter}/preview', [LetterController::class, 'preview'])->name('surat.preview');
    Route::get('/surat/{letter}/wet-print', [LetterController::class, 'wetPrint'])->name('surat.wet-print');
    Route::get('/surat/{letter}/download', [LetterController::class, 'download'])->name('surat.download');
    Route::post('/surat/{letter}/upload-signed', [LetterController::class, 'uploadSigned'])->name('surat.upload-signed');
    Route::get('/surat/{letter}/export-pdf', [LetterController::class, 'exportPdf'])->name('surat.export-pdf');
    Route::put('/surat/{letter}/upload-pdf/signature-type',[LetterController::class, 'updateUploadedSignatureType'])->name('surat.upload-pdf.update-signature-type');
    Route::put('surat/{letter}/upload-pdf/signature-pages', [LetterController::class,'updateUploadedSignaturePages'])->name('surat.upload-pdf.update-signature-pages');

    // Teaching Journal (Guru/Kepsek/Kurikulum/Admin Sekolah)
    Route::prefix('guru/teaching-journal')->name('teaching-journal.')->middleware('role:guru|kepala_sekolah|kurikulum|staf_kurikulum|admin_sekolah')->group(function () {
        Route::get('/', [TeachingJournalController::class, 'index'])->name('index');
        Route::get('/session', [TeachingJournalController::class, 'create'])->name('create');
        Route::get('/recap', [TeachingJournalController::class, 'recap'])->name('recap');
        Route::get('/data', [TeachingJournalController::class, 'data'])->name('data');
        Route::post('/', [TeachingJournalController::class, 'store'])->name('store');
        Route::post('/{session}/ai-review', [TeachingJournalController::class, 'generateAiReview'])->name('ai-review');
        Route::post('/{session}/ai-description', [TeachingJournalController::class, 'updateAiDescription'])->name('ai-description');
        Route::post('/{session}/ai-review-final', [TeachingJournalController::class, 'generateFinalAiReview'])->name('ai-review-final');
        Route::post('/{session}/ai-description-final', [TeachingJournalController::class, 'updateFinalAiDescription'])->name('ai-description-final');
    });
    
    Route::get('/surat/experiment/single-page', function () {
        $school = Auth::user()->school;
        $identityLines = $school->letterIdentityLines ?? collect();
        $divisions = \App\Models\LetterDivision::where('school_id', $school->id)->get();

        return view('surat.experiment-single-page', compact('school', 'identityLines', 'divisions'));
    })->name('surat.experiment.single');

    // -------- Admin Surat (divisi, penomoran, surat masuk, arsip) --------
    Route::prefix('admin/surat')->name('admin.surat.')->group(function(){
        
        // [BARU] Halaman Pengaturan Gabungan (Divisi & Penomoran)
        // Menggantikan Route::get('divisi') dan Route::get('penomoran') yang lama
        Route::get('pengaturan', [LetterAdminController::class, 'settingsIndex'])->name('settings');

        // Logic Divisi (Hanya Simpan & Hapus, Index-nya sudah digabung di atas)
        Route::post('divisi', [LetterAdminController::class,'divisionsStore'])->name('divisions.store');
        Route::delete('divisi/{division}', [LetterAdminController::class,'divisionsDestroy'])->name('divisions.destroy');

        // Logic Anggota Divisi (Tetap)
        Route::get('divisi/{division}/users', [LetterDivisionUserController::class, 'edit'])->name('divisions.users');
        Route::put('divisi/{division}/users', [LetterDivisionUserController::class, 'update'])->name('divisions.users.update');

        // Logic Penomoran (Hanya Simpan & Hapus, Index-nya sudah digabung di atas)
        Route::post('penomoran', [LetterAdminController::class,'sequencesStore'])->name('sequences.store');
        Route::delete('penomoran/{sequence}', [LetterAdminController::class,'sequencesDestroy'])->name('sequences.destroy');

        // Surat Masuk (Tetap)
        Route::get('masuk', [LetterAdminController::class,'incomingIndex'])->name('incoming');
        Route::post('masuk', [LetterAdminController::class,'incomingStore'])->name('incoming.store');
        Route::get('masuk/{incoming}/edit', [LetterAdminController::class, 'incomingEdit'])->name('incoming.edit');
        Route::put('masuk/{incoming}', [LetterAdminController::class, 'incomingUpdate'])->name('incoming.update');
        Route::delete('masuk/{incoming}', [LetterAdminController::class,'incomingDestroy'])->name('incoming.destroy');

        // Arsip & Laporan (Tetap)
        Route::post('arsip/{letter}', [LetterAdminController::class,'archive'])->name('archive');
        Route::get('laporan', [LetterReportController::class, 'index'])->name('reports');
        Route::get('laporan/export', [LetterReportController::class, 'exportCsv'])->name('reports.export');
    });

    // ---------------------------------------------------------------------
    // PORTAL SISWA (role: siswa)
    // ---------------------------------------------------------------------
    Route::middleware(['auth','role:siswa'])->prefix('portal')->name('portal.')->group(function () {
        Route::get('/', [StudentPortalController::class, 'home'])->name('home');
        Route::get('/biodata', [StudentPortalController::class, 'edit'])->name('biodata');
        Route::put('/biodata', [StudentPortalController::class, 'update'])->name('biodata.update');
        Route::get('/learning-recap', [StudentPortalController::class, 'learningRecap'])->name('learning-recap');
        Route::post('/documents/upload', [StudentPortalController::class, 'documentUpload'])->name('document.upload');
        Route::delete('/documents/delete', [StudentPortalController::class, 'documentDelete'])->name('document.delete');

        Route::prefix('finance')->name('finance.')->group(function() {
            Route::get('/bills', [StudentPortalController::class, 'bills'])->name('bills');
            Route::get('/payments', [StudentPortalController::class, 'payments'])->name('payments');
             Route::get('/payments/receipt/{receipt}', [StudentPortalController::class, 'studentReceipt'])->where('receipt', '[A-Za-z0-9\-\_\.]+')->name('receipt');
            Route::get('/arrears', [StudentPortalController::class, 'arrears'])->name('arrears');
        });

       Route::prefix('pip')->name('pip.')->group(function () {
            // 1) daftar semua PIP milik siswa (semua TA/FY)
            Route::get('/', [StudentPipPortalController::class, 'list'])->name('list');

            // 2) detail satu PIP
            Route::get('/{nomination}', [StudentPipPortalController::class, 'show'])->whereNumber('nomination')->name('show');

            // 3) JSON status untuk halaman detail (polling)
            Route::get('/{nomination}/status.json', [StudentPipPortalController::class, 'statusJson'])->whereNumber('nomination')->name('status.json')->middleware('throttle:10,1');

            // 4) Unduh SIMPEL yg disiapkan sekolah (opsional per-nomination)
            Route::get('/download-simpel/{nomination}', [StudentPipPortalController::class,'downloadSimpleForm'])->whereNumber('nomination')->name('download_simpel');

            // 5) Upload/Update buku tabungan (tetap tanpa id: ambil dari context di controller)
            Route::post('/upload-passbook', [StudentPipPortalController::class,'uploadPassbook'])->name('upload_passbook');

            // 6) Toggle requirement oleh siswa (kalau dipakai)
            Route::post('/requirements/{req}/toggle', [AdminPipNominationController::class, 'toggleRequirementStudent'])->whereNumber('req')->name('requirements.toggle');

            // 7) Konfirmasi aktivasi bank (opsional)
            Route::post('/activation/confirm', [StudentPipPortalController::class,'confirmActivation'])->name('activation.confirm');

            // 8) Laporan pencairan
            Route::post('/disbursement', [StudentPipPortalController::class, 'storeDisbursement'])->name('disbursement.store');
            Route::post('/disbursement/{disbursement}', [StudentPipPortalController::class, 'updateDisbursement'])->whereNumber('disbursement')->name('disbursement.update');
        });

        Route::get('/attendance', [StudentPortalController::class, 'attendance'])->name('attendance');
        Route::post('/attendance', [StudentPortalController::class, 'attendanceStore'])->name('attendance.store');
        Route::post('/attendance/checkin', [StudentPortalController::class, 'attendanceStore'])->name('attendance.checkin');
        Route::post('/attendance/checkout', [StudentPortalController::class, 'attendanceStore'])->name('attendance.checkout');
    
        // Izin/sakit (portal)
        Route::get('/leave',        [StudentLeaveController::class,'index'])->name('leave.index');
        Route::get('/leave/create', [StudentLeaveController::class,'create'])->name('leave.create');
        Route::post('/leave',       [StudentLeaveController::class,'store'])->name('leave.store');
        Route::post('/attendance/leave', [StudentPortalController::class, 'leaveStore'])->name('attendance.leave.store');
        Route::post('/attendance/sick',  [StudentPortalController::class, 'sickStore'])->name('attendance.sick.store');

        // Kartu ujian: arahkan ke daftar ujian
        Route::get('/exam-card', fn () => redirect()->route('portal.exams.index'))->name('exam.card');
        Route::get('/exam-card/download', [StudentPortalController::class, 'downloadExamCard'])->name('exam.card.download');

        // Daftar & detail ujian
        Route::get('/exams', [StudentPortalController::class, 'examIndex'])->name('exams.index');
        Route::get('/exams/{exam}', [StudentPortalController::class, 'examShow'])->name('exams.show');
    });

    // ---------------------------------------------------------------------
    // PORTAL CALON SISWA (role: calon_siswa)
    // ---------------------------------------------------------------------
    Route::middleware('role:calon_siswa')->prefix('ppdb/portal')->name('ppdb.portal.')->group(function () {
        Route::get('dashboard', [PPDBStudentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('formulir-pendaftaran', [PPDBStudentPortalController::class, 'registrationForm'])->name('form');
        Route::post('formulir-pendaftaran', [PPDBStudentPortalController::class, 'storeRegistrationForm'])->name('form.store');
        Route::post('formulir/konfirmasi', [PPDBStudentPortalController::class, 'submitRegistration'])->name('form.submit');
        Route::post('formulir/upload-dokumen', [PPDBStudentPortalController::class, 'uploadDocument'])->name('form.document.upload');
        Route::post('formulir/hapus-dokumen', [PPDBStudentPortalController::class, 'deleteDocument'])->name('form.document.delete');
        Route::get('review', [PPDBStudentPortalController::class, 'review'])->name('review');
        Route::get('pembayaran', [PPDBStudentPortalController::class, 'payments'])->name('payments');
        Route::get('receipt/{receiptNumber}', [PaymentController::class, 'showReceipt'])->name('receipt');
        Route::post('cancel', [PPDBStudentPortalController::class, 'cancelRegistration'])->name('cancel');

        Route::prefix('tes-kompetensi')->name('test.')->group(function() {
            Route::get('/', [TestController::class, 'show'])->name('show');
            Route::post('/start', [TestController::class, 'start'])->name('start');
            Route::get('/test', [TestController::class, 'testPage'])->name('page');
            Route::post('/submit', [TestController::class, 'submit'])->name('submit');
            Route::get('/hasil', [TestController::class, 'result'])->name('result');
        });
    });


    // ---------------------------------------------------------------------
    // AREA STAF SEKOLAH (Admin, Kepsek, Bendahara, TAS, dst.)
    // ---------------------------------------------------------------------
    Route::middleware(['sync_roles', 'employee_readonly'])->group(function() {

        // ---------------------- Guru ----------------------
     Route::prefix('guru')->middleware(['auth', 'role:guru'])->group(function () {
            Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('guru.dashboard');
        });

        // ---------------------- Jadwal Pelajaran (admin/kurikulum/staf/kepsek) ----------------------
        Route::middleware(['auth', 'role:admin_sekolah|kurikulum|staf_kurikulum|kepala_sekolah'])
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::prefix('lesson-schedules')->name('lesson-schedules.')->group(function () {
                    Route::get('/', [ScheduleSetController::class,'index'])->name('index');
                    Route::get('/create', [ScheduleSetController::class,'create'])->name('create');
                    Route::post('/', [ScheduleSetController::class,'store'])->name('store');

                    Route::get('/{scheduleSet}/edit', [ScheduleSetController::class,'edit'])->name('edit');
                    Route::post('/{scheduleSet}/delete', [ScheduleSetController::class, 'destroy'])->name('delete');

                    // NEW: simpan pengaturan (hari, istirahat/kegiatan, ketersediaan guru)
                    Route::post('/{scheduleSet}/update-config', [ScheduleSetController::class,'updateConfig'])->name('update-config');

                    // generate & publish (nama route dipakai di view)
                    Route::post('/{scheduleSet}/generate', [ScheduleSetController::class,'generate'])->name('generate');
                    Route::post('/{scheduleSet}/publish', [ScheduleSetController::class,'publish'])->name('publish');
                    Route::post('/{scheduleSet}/review', [ScheduleSetController::class,'review'])->name('review');
                    Route::post('/{scheduleSet}/approve', [ScheduleSetController::class,'approve'])->name('approve');

                    // drag-drop entries
                    Route::post('/entries/create', [ScheduleSetController::class,'createEntry'])->name('entries.create');
                    Route::post('/entries/{entry}/move', [ScheduleSetController::class,'moveEntry'])->name('entries.move');
                    Route::post('/entries/{entry}/resize', [ScheduleSetController::class,'resizeEntry'])->name('entries.resize');
                    
                    // Г-мГ-мГ-м PERBAIKAN: Ubah jadi POST biasa Г-мГ-мГ-м
                    Route::post('/entries/{entry}/delete', [ScheduleSetController::class,'deleteEntry'])->name('entries.delete');
                    Route::post('/{scheduleSet}/clear-class/{studentClass}', [ScheduleSetController::class,'clearClassEntries'])->name('entries.clear-class');

                    // blok non-pelajaran (opsional)
                    Route::post('/{scheduleSet}/blocked', [ScheduleSetController::class,'blockedStore'])->name('blocked.store');
                    Route::post('/{scheduleSet}/generate-class/{studentClass}', [ScheduleSetController::class, 'generateSingleClass'])->name('generate-class');
                    Route::post('/{scheduleSet}/generate/teacher/{teacher}', [ScheduleSetController::class, 'generateByTeacher'])->name('generateByTeacher');
                    Route::get('/{scheduleSet}/download-all-pdf',[ScheduleSetController::class, 'downloadAllClassesPdf'])->name('download-all-pdf');
                    Route::get('/{scheduleSet}/download-teacher-pdf/{teacher}',[ScheduleSetController::class, 'downloadTeacherPdf'])->name('download-teacher-pdf');
                    Route::post('/{source}/copy-to/{target}', [ScheduleSetController::class, 'copyTo'])->name('copy-to');
                    Route::get('/{scheduleSet}/download-rekap-a3', [ScheduleSetController::class, 'downloadRekapA3'])->name('download-rekap-a3');
                    Route::get('/{scheduleSet}/recap-data', [ScheduleSetController::class, 'getRecapData'])->name('recap-data');

                });
            });

        // ---------------------- Log Aktivitas ----------------------
        Route::middleware(['auth', 'role_or_permission:admin_sekolah|kepala_sekolah|kurikulum|staf_kurikulum|guru|tas|bendahara_sekolah|staf_keuangan|wali_kelas|kesiswaan|guru_piket|panitia_ujian|siswa'])
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
            });

        // ---------------------- Admin Sekolah ----------------------
     Route::middleware(['auth', 'role:admin_sekolah'])->prefix('admin')->name('admin.')->group(function () {
        Route::post('tiny-upload', [TinyUploadController::class, 'store'])->name('tiny.upload');
        Route::get('dashboard', [AdminSekolahDashboard::class, 'index'])->name('dashboard');

        Route::prefix('academic-years')
            ->name('academic-years.')
            ->group(function () {
                // resource-style manual
                Route::get('/', [AcademicYearController::class, 'index'])->name('index');
                Route::get('create', [AcademicYearController::class, 'create'])->name('create');
                Route::post('/', [AcademicYearController::class, 'store'])->name('store');
                Route::get('{academicYear}/edit', [AcademicYearController::class, 'edit'])->name('edit');
                Route::put('{academicYear}', [AcademicYearController::class, 'update'])->name('update');
                Route::delete('{academicYear}', [AcademicYearController::class, 'destroy'])->name('destroy');
                Route::get('{academicYear}/ppdb-window/edit', [AcademicYearController::class, 'editPpdbWindow'])->name('ppdb-window.edit');
                Route::post('{academicYear}/ppdb-window/update', [AcademicYearController::class, 'updatePpdbWindow'])->name('ppdb-window.update');
                Route::post('{academicYear}/ppdb-open', [AcademicYearController::class, 'openPpdb'])->name('ppdb-open');
                Route::post('{academicYear}/ppdb-close', [AcademicYearController::class, 'closePpdb'])->name('ppdb-close');
            });


        Route::get('yayasan-api-key', [YayasanApiKeyController::class, 'show'])->name('yayasan_api_key.show');
        Route::post('yayasan-api-key/regenerate', [YayasanApiKeyController::class, 'regenerate'])->name('yayasan_api_key.regenerate');

        

             // 1. Halaman Utama "Pengaturan Mata Pelajaran"
            // --- Pengaturan Struktur Mapel (Template) ---
        Route::get('school-subjects', [SchoolSubjectController::class, 'index'])->name('school-subjects.index');
        Route::post('subject-groups', [SchoolSubjectController::class, 'storeGroup'])->name('subject-groups.store');
        Route::put('subject-groups/{group}', [SchoolSubjectController::class, 'updateGroup'])->name('subject-groups.update');
        Route::delete('subject-groups/{group}', [SchoolSubjectController::class, 'destroyGroup'])->name('subject-groups.destroy');
        Route::post('subject-groups/reorder', [SchoolSubjectController::class, 'reorderGroups'])->name('subject-groups.reorder');
        Route::post('school-subjects', [SchoolSubjectController::class, 'storeSubject'])->name('school-subjects.store');
        Route::put('school-subjects/{subject}', [SchoolSubjectController::class, 'updateSubject'])->name('school-subjects.update'); // {subject} adalah SchoolSubject
        Route::delete('school-subjects/{subject}', [SchoolSubjectController::class, 'destroySubject'])->name('school-subjects.destroy'); // {subject} adalah SchoolSubject
        Route::post('school-subjects/reorder', [SchoolSubjectController::class, 'reorderSubjects'])->name('school-subjects.reorder');

        // --- Pengelolaan Mapel di Kelas ---
        Route::get('classes/{class}/subjects', [ClassSubjectController::class, 'index'])->name('classes.subjects');
        Route::post('classes/{class}/subjects', [ClassSubjectController::class, 'store'])->name('class-subjects.store'); // Untuk tambah mapel manual ke kelas
        Route::put('classes/{class}/subjects/{classSubject}', [ClassSubjectController::class, 'update'])->name('class-subjects.update'); // Untuk update guru/jam
        Route::post('classes/{class}/subjects/assign-homeroom', [ClassSubjectController::class, 'bulkAssignHomeroomTeacher'])->name('class-subjects.assign-homeroom');
        Route::delete('/classes/{class}/subjects/{subject}', [ClassSubjectController::class, 'destroy'])->name('admin.class-subjects.destroy');
        Route::post('class-subjects/reorder', [ClassSubjectController::class, 'reorder'])->name('class-subjects.reorder'); // Untuk reorder via drag drop
        Route::post('/class-subjects/{classSubject}/add-teacher', [App\Http\Controllers\Admin\ClassSubjectController::class, 'addTeacher'])->name('class-subjects.add-teacher');

        // --- Rute API/AJAX untuk TomSelect ---
        // Route::get('api/subjects/search', [SubjectController::class, 'search'])->name('api.subjects.search'); // Mungkin tidak dipakai lagi jika tambah manual pakai nama
        // Route::post('api/subjects/store', [SubjectController::class, 'ajaxStore'])->name('api.subjects.store'); // Untuk create:true (jika Subject bisa dibuat dari ClassSubject)
        Route::get('api/teachers/search', [ClassSubjectController::class, 'searchTeachers'])->name('api.teachers.search'); // Untuk cari guru
        // Route::get('api/subjects/search-for-class', [ClassSubjectController::class, 'searchSubjects'])->name('api.subjects.search-for-class'); // Tidak dipakai jika tambah manual pakai nama

            // Profil Sekolah
            Route::get('profil-sekolah', [SchoolProfileController::class, 'edit'])->name('school-profile.edit');
            Route::put('profil-sekolah', [SchoolProfileController::class, 'update'])->name('school-profile.update');


              Route::prefix('school-settings')->name('school-settings.')->group(function () {
                  Route::get('/', [SchoolSettingsController::class, 'index'])->name('edit');
                  Route::put('/', [SchoolSettingsController::class, 'update'])->name('update');
              });
              Route::prefix('backups')->name('backups.')->group(function () {
                  Route::get('/', [BackupController::class, 'index'])->name('index');
                  Route::post('/', [BackupController::class, 'store'])->name('store');
                  Route::post('/restore', [BackupController::class, 'restore'])->name('restore');
                  Route::get('/{file}/download', [BackupController::class, 'download'])->name('download')
                      ->where('file', '[A-Za-z0-9._-]+');
                  Route::delete('/{file}', [BackupController::class, 'destroy'])->name('destroy')
                      ->where('file', '[A-Za-z0-9._-]+');
              });
            Route::post('payment-pins/{user}/approve', [PaymentPinController::class, 'approve'])->name('payment-pins.approve');
            // Kelas
            Route::resource('classes', ClassController::class)->except(['show']);
            Route::get('classes/template', [ClassController::class, 'downloadTemplate'])->name('classes.template');
            Route::get('classes/import', [ClassController::class, 'showImportForm'])->name('classes.import.form');
            Route::post('classes/import', [ClassController::class, 'import'])->name('classes.import');
            Route::get('/classes/search-teachers', [ClassController::class, 'searchTeachers'])->name('classes.search_teachers');
            Route::post('/classes/{class}/assign-teacher', [ClassController::class, 'assignHomeroomTeacher'])->name('classes.assign_teacher');
            Route::get('/classes/{class}/subjects', [ClassSubjectController::class, 'index'])->name('admin.classes.subjects');
            // Jurusan & User
            Route::resource('majors', MajorController::class);
            Route::resource('users', UserController::class);

            // Akun Pegawai
            Route::get('employees/{employee}/account', [EmployeeController::class, 'account'])->name('employees.account');
            Route::post('employees/{employee}/account', [EmployeeController::class, 'storeAccount'])->name('employees.account.store')->middleware('active_year');
            Route::delete('employees/{employee}/account', [EmployeeController::class, 'destroyAccount'])->name('employees.account.destroy')->middleware('active_year');

            Route::get('employee-accounts', [EmployeeController::class, 'accountsIndex'])->name('employee-accounts.index');
            Route::post('employee-accounts/generate', [EmployeeController::class, 'bulkGenerate'])->name('employee-accounts.generate')->middleware('active_year');
            Route::post('employee-accounts/{employee}/reset', [EmployeeController::class, 'resetAccountPassword'])->name('employee-accounts.reset')->middleware('active_year');
            Route::delete('employee-accounts/{employee}', [EmployeeController::class, 'destroyAccount'])->name('employee-accounts.destroy')->middleware('active_year');
            Route::get('employee-accounts/payment-lock', [PaymentLockSettingsController::class, 'index'])->name('employee-accounts.payment-lock')->middleware('role:admin_sekolah');
            Route::put('employee-accounts/payment-lock', [PaymentLockSettingsController::class, 'update'])->name('employee-accounts.payment-lock.update')->middleware('role:admin_sekolah');

            Route::get('employees/{employee}/link', [EmployeeController::class, 'showLinkForm'])->name('employees.link.form');
            Route::post('employees/{employee}/link', [EmployeeController::class, 'storeLink'])->name('employees.link.store');

            // Roles & Permissions
            Route::get('roles', [RolePermissionController::class, 'index'])->name('roles.index');
            Route::get('roles/{role}/edit', [RolePermissionController::class, 'edit'])->name('roles.edit');
            Route::put('roles/{role}', [RolePermissionController::class, 'update'])->name('roles.update');
            Route::get('users/{user}/permissions', [UserPermissionController::class, 'edit'])->name('users.permissions');
            Route::put('users/{user}/permissions', [UserPermissionController::class, 'update'])->name('users.permissions.update');

            Route::get('employee-accounts/roles', [EmployeeAccountRoleController::class, 'index'])->name('employee-accounts.roles.index');
            Route::post('employee-accounts/roles', [EmployeeAccountRoleController::class, 'store'])->name('employee-accounts.roles.store')->middleware('active_year');
            Route::patch('employee-accounts/roles/{assignment}', [EmployeeAccountRoleController::class, 'update'])->name('employee-accounts.roles.update')->middleware('active_year');
            Route::delete('employee-accounts/roles/{assignment}', [EmployeeAccountRoleController::class, 'destroy'])->name('employee-accounts.roles.destroy')->middleware('active_year');

            // Kepegawaian (employment)
            Route::get('/employees/search', function (\Illuminate\Http\Request $request) {
                $q = $request->query('q');
                $schoolId = current_school_id();
                $like = \DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

                $results = \App\Models\Employee::where('position', ['Guru', 'Kepala Sekolah'])
                    ->whereHas('activeEmployments', fn($qr) => $qr->where('school_id', $schoolId))
                    ->where('full_name', $like, "%{$q}%")
                    ->orderBy('full_name')
                    ->take(10)
                    ->get(['id', 'full_name']);

                return response()->json($results);
            });
            Route::get('employments/{employee}', [EmployeeEmploymentController::class, 'index'])->name('employees.employments.index');
            Route::delete('employments/{employment}', [EmployeeEmploymentController::class, 'destroy'])->name('employees.employments.destroy');

            // Ujian
            Route::get('exams/fee-types', [ExamController::class, 'relevantFeeTypes'])->name('exams.fee-types');
            Route::resource('exams', ExamController::class);
            Route::get('exams/{exam}/schedule', [ExamController::class, 'schedule'])->name('exams.schedule');
            Route::post('exams/{exam}/schedule/import', [ExamController::class, 'importSchedule'])->name('exams.schedule.import');
            Route::get('exams/{exam}/schedule/export', [ExamController::class, 'exportScheduleTemplate'])->name('exams.schedule.export');
            Route::delete('exams/{exam}/schedule/destroy-all', [ExamController::class, 'destroyAllSchedules'])->name('exams.schedule.destroyAll');
            Route::delete('exams/{exam}/schedule/{schedule}', [ExamController::class, 'destroySchedule'])->name('exams.schedule.destroyOne');

            Route::get('exams/{exam}/seating', [ExamController::class, 'seatingArrangement'])->name('exams.seating');
            Route::post('exams/{exam}/seating/autosave', [ExamController::class, 'autosaveSeating'])->name('exams.seating.autosave');
            Route::post('exams/{exam}/seating/import', [ExamController::class, 'importSeatingArrangement'])->name('exams.seating.import');
            Route::get('exams/{exam}/seating/export-template', [ExamController::class, 'exportSeatingTemplate'])->name('exams.seating.export_template');
            Route::get('exams/{exam}/seating/download', [ExamController::class, 'downloadSeatingChart'])->name('exams.seating.download');
            Route::get('exams/{exam}/seating/download-all', [ExamController::class, 'downloadAllCards'])->name('exams.seating.download_all');

            Route::get('exams/{exam}/monitoring', [ExamController::class, 'monitoring'])->name('exams.monitoring');
            Route::get('exams/{exam}/cards/print', [ExamController::class, 'printableAllCards'])->name('exams.cards.print');
            Route::get('exams/{exam}/print-envelopes', [ExamController::class, 'printEnvelopes'])->name('exams.print.envelopes');
            Route::get('exams/{exam}/print-reports', [ExamController::class, 'printExamReports'])->name('exams.print.reports');
            Route::get('exams/{exam}/print-attendances', [ExamController::class, 'printAttendances'])->name('exams.print.attendances');
            Route::get('exams/{exam}/attendances/room', [ExamController::class, 'printAttendanceGrid'])->name('exams.attendance.grid');
            Route::get('exams/{exam}/attendances/grid.pdf', [ExamController::class, 'printAttendanceGridPdf'])->name('exams.attendance.grid.pdf');
             Route::get('/exams/{exam}/students', [ExamCommitteeController::class, 'showStudentsRo'])->name('exams.students.ro');
             Route::get('/exams/{exam}/check/{student}', [ExamCommitteeController::class, 'checkStudent'])->name('exams.check.ro');
             Route::get('/exams/{exam}/schedule/filter', [ExamController::class, 'filterSchedule'])->name('exams.schedule.filter');
             Route::get('/exams/{exam}/agreements', [ExamCommitteeController::class, 'agreements'])->name('exams.agreements.ro');
             

            // PPDB (internal)
            Route::prefix('ppdb')->name('ppdb.')->group(function () {
                Route::get('management', [PpdbController::class, 'index'])->name('management');
                Route::get('register', [PpdbController::class, 'create'])->name('register');
                Route::post('register', [PpdbController::class, 'store'])->name('store');
                Route::post('accept/{enrollment}', [PpdbController::class, 'accept'])->name('accept');
                Route::post('withdraw/{enrollment}', [PpdbController::class, 'markAsWithdrawn'])->name('withdraw');
                Route::get('placement', [PpdbController::class, 'showPlacementForm'])->name('placement.form');
                Route::post('placement', [PpdbController::class, 'processPlacement'])->name('placement.process');

                Route::resource('infos', AdmissionInfoController::class);
                Route::post('infos/{id}/media', [AdmissionInfoController::class, 'uploadMedia'])->name('infos.media.upload');
                Route::delete('media/{mediaId}', [AdmissionInfoController::class, 'deleteMedia'])->name('infos.media.delete');
                Route::post('infos/{id}/duplicate-prev', [AdmissionInfoController::class, 'duplicateFromPrevious'])->name('infos.duplicate.prev');
            });

            // Historical data setup
            Route::prefix('historical-data')->name('historical-data.')->group(function () {
                Route::get('/', [HistoricalDataController::class, 'index'])->name('index');
                Route::get('/setup', [HistoricalDataController::class, 'showSetupForm'])->name('setup.show');
                Route::post('/setup/import-majors', [HistoricalDataController::class, 'importMajors'])->name('setup.import-majors');
                Route::post('/setup/import-classes', [HistoricalDataController::class, 'importClasses'])->name('setup.import-classes');
                Route::get('/register', [HistoricalDataController::class, 'showRegistrationForm'])->name('register.show');
                Route::post('/register/process-enrollment', [HistoricalDataController::class, 'processEnrollment'])->name('register.process');
                Route::post('/register/import-alumni', [HistoricalDataController::class, 'importAlumni'])->name('register.import-alumni');
                Route::delete('/enrollment/{enrollment}/cancel', [HistoricalDataController::class, 'cancelEnrollment'])->name('enrollment.cancel');
                Route::put('/enrollment/{enrollment}/update-start-date', [HistoricalDataController::class, 'updateEnrollmentStartDate'])->name('enrollment.update-start-date');
            });
            Route::prefix('attendance/historical')->name('attendance.historical.')->group(function () {
                Route::get('/', [HistoricalAttendanceController::class, 'index'])->name('index');
                Route::get('/download-template', [HistoricalAttendanceController::class, 'downloadTemplate'])->name('download');
                Route::post('/import', [HistoricalAttendanceController::class, 'import'])->name('import');
                Route::get('/classes/{yearId}', [HistoricalAttendanceController::class, 'classesByYear'])->name('classes');
                Route::get('/students/{yearId}/{classId}', [HistoricalAttendanceController::class, 'studentsByClass'])->name('students');
            });
            


            // (DIPINDAHKAN) Admin Attendance dashboard/policy → lihat blok "ADMIN > ATTENDANCE" di bawah
            // (DIPINDAHKAN) Lesson schedules tampilan → dikelompokkan terpisah
        });

        

        // ---------------------- TAS ----------------------
          Route::middleware('role:tas')->prefix('tas')->name('tas.')->group(function () {
            Route::get('dashboard', [TasDashboard::class, 'index'])->name('dashboard');
            Route::resource('holidays', SchoolHolidayController::class)->except(['show']);
      });

      // ▼▼ UBAH GRUP DI BAWAH INI ▼▼
      Route::middleware(['auth', 'role:admin_sekolah|tas|kepala_sekolah|bendahara_sekolah'])->prefix('admin')->name('admin.')->group(function() {
      // ---------------------- Admin Sekolah & TAS (Data Siswa & Pegawai) ----------------------
          
          // ### PERUBAHAN: prefix('admin')->name('admin.') DIHAPUS DARI SINI ###
          Route::middleware('role:admin_sekolah|tas')->group(function () { 

              // Siswa
              Route::resource('students', StudentController::class)->except(['show']);
              Route::get('students/transfer', [StudentController::class,'transferFind'])->name('students.transfer.find');
              Route::post('students/transfer/adopt', [StudentController::class, 'transferAdopt'])->name('students.transfer.adopt');
              Route::post('students/transfer/adopt-by-key', [StudentController::class, 'transferAdoptByApiKey'])->name('students.transfer.adopt_by_key');
              Route::post('students/{student}/mark-as-left', [StudentController::class, 'markAsLeft'])->name('students.mark-as-left');
              Route::get('students/out/{enrollment}/letter', [StudentController::class, 'printExitLetter'])->name('students.out.letter');
              Route::get('students/out', [StudentController::class, 'showOutStudents'])->name('students.out.index');
              Route::post('students/{student}/re-admit', [StudentController::class, 'reAdmit'])->name('students.re-admit');
              Route::get('students/import', [StudentController::class, 'showImportForm'])->name('students.import.form');
              Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
              Route::get('students/template', [StudentController::class, 'downloadTemplate'])->name('students.template');
              Route::get('students/year-end-process', [StudentController::class, 'showYearEndProcessForm'])->name('students.year-end.form');
              Route::post('students/year-end-process', [StudentController::class, 'yearEndProcess'])->name('students.year-end.process');
              Route::put('enrollments/{enrollment}/update-historical', [StudentController::class, 'updateHistoricalEnrollment'])->name('students.enrollments.update_historical');
              Route::post('students/{student}/periodic', [StudentController::class,'updatePeriodics'])->name('students.periodic.store');
              Route::delete('students/{student}/periodic/{periodic}', [StudentController::class,'periodicDestroy'])->name('students.periodic.destroy');
              Route::post('students/{student}/document', [StudentController::class,'documentUpload'])->name('students.document.upload');
              Route::prefix('students/{student}/document')->name('students.document.')->group(function () {
                        Route::post('upload', [StudentController::class, 'uploadSingle'])->name('upload');
                        Route::delete('delete', [StudentController::class, 'deleteSingle'])->name('delete');
                        Route::post('upload-multi', [StudentController::class, 'uploadMulti'])->name('upload.multi');
                        Route::delete('delete-multi', [StudentController::class, 'deleteMulti'])->name('delete.multi');
                    });
              Route::delete('students/{student}/document', [StudentController::class,'documentDelete'])->name('students.document.delete');
              Route::post('students/{student}/move-class', [StudentController::class, 'moveClass'])->name('students.move-class');
              Route::get('students/export/excel', [StudentController::class, 'exportExcel'])->name('students.export.excel');

              // Akun siswa/casis
              Route::get('student-accounts', [UserController::class, 'studentAccountsIndex'])->name('student-accounts.index');
              Route::get('prospective-student-accounts', [UserController::class, 'prospectiveStudentAccountsIndex'])->name('prospective-student-accounts.index');
              Route::post('student-accounts/generate', [UserController::class, 'generateStudentAccounts'])->name('student-accounts.generate');
              Route::post('student-accounts/{user}/reset-password', [UserController::class, 'resetStudentPassword'])->name('student-accounts.reset-password');

              // Laporan kehadiran admin (tampilan)
              Route::get('attendance-reports', [AttendanceReportController::class, 'index'])->name('attendance.reports');

              // Pegawai
              Route::resource('employees', EmployeeController::class)->except(['show']);
              Route::get('employees/attachsearch', [EmployeeController::class, 'attachsearch'])->name('employees.attachsearch');
              Route::post('employees/attach', [EmployeeController::class, 'attachEmployment'])->name('employees.attach.store')->middleware('active_year');
              Route::post('employees/{employee}/exit', [EmployeeController::class, 'exit'])->name('employees.exit')->middleware('active_year');
              Route::get('employees/exited', [EmployeeController::class, 'exitedIndex'])->name('employees.exited');
              Route::post('employees/{employee}/reenter', [EmployeeController::class, 'reenter'])->name('employees.reenter')->middleware('active_year');
              Route::post('employees/{employee}/rehire', [EmployeeController::class, 'reenter'])->name('employees.rehire')->middleware('active_year');
              Route::post('employees/{employee}/assignments', [EmployeeController::class, 'storeAssignment'])->name('employees.assignments.store')->middleware('active_year');
              Route::put('employees/{employee}/assignments/{assignment}/end',[EmployeeController::class, 'endAssignment'])->name('employees.assignments.end')->middleware('active_year');
              Route::delete('employees/{employee}/assignments/{assignment}', [EmployeeController::class, 'destroyAssignment'])->name('employees.assignments.destroy')->middleware('active_year');

              Route::get('employees/import', [EmployeeController::class, 'importForm'])->name('employees.import');
              Route::post('employees/import', [EmployeeController::class, 'importStore'])->name('employees.import.store')->middleware('active_year');
              Route::get('employees/template', [EmployeeController::class, 'downloadTemplate'])->name('employees.template');
          }); // <-- Akhir dari grup 'admin_sekolah|tas'
      
          // Rute PIP (ini sudah benar di level ini)
          Route::post('/pip/set-fiscal-year', function (\Illuminate\Http\Request $r) {
                  $fy = (int) $r->input('fiscal_year');
                  if ($fy > 0) {
                      session(['pip_selected_fiscal_year' => $fy]);
                  }
            
                 $to = $r->input('redirect', url()->previous());
                  return redirect()->to($to);
          })->name('pip.setFiscalYear');

          Route::prefix('pip')->name('pip.')->middleware('pip.fy')->group(function () {
              Route::post('/nominations/bulk-update', [PipNominationController::class, 'bulkUpdate'])->name('nominations.bulk');
              Route::get('/nominations',              [PipNominationController::class,'index'])->name('nominations.index');
              Route::get('/nominations/import',       [PipNominationController::class,'importForm'])->name('nominations.import');
              Route::post('/nominations/import',      [PipNominationController::class,'importStore'])->name('nominations.import.store');
     
              Route::get('/pemberian/import', [PipNominationController::class, 'importPemberianForm'])->name('pemberian.import');
              Route::post('/pemberian/import', [PipNominationController::class, 'importPemberianStore'])->name('pemberian.store');
              Route::get('/nominations/template', [PipNominationController::class, 'downloadTemplateNominasi'])->name('nominations.template');
              Route::get('/pemberian/template', [PipNominationController::class, 'downloadTemplatePemberian'])->name('pemberian.template');

              Route::get('/nominations/{nomination}', [PipNominationController::class,'show'])->name('nominations.show');
              Route::put('/nominations/{nomination}',[PipNominationController::class,'update'])->name('nominations.update');

              Route::post('/nominations/{nomination}/rematch', [PipNominationController::class,'reMatch'])->name('nominations.rematch');

              Route::post('/nominations/{nomination}/simple-form', [PipNominationController::class,'uploadSimpleForm'])->name('nominations.simple_form.upload');
              Route::delete('/nominations/{nomination}/simple-form', [PipNominationController::class,'deleteSimpleForm'])->name('nominations.simple_form.delete');

              Route::post('/nominations/{nomination}/requirements/save', [PipNominationController::class,'saveRequirements'])->name('nominations.requirements.save');
              Route::post('/requirements/{req}/admin-check', [PipNominationController::class,'toggleRequirementAdmin'])->name('requirements.admin.toggle');

              Route::post('/nominations/{nomination}/bank/passbook', [PipNominationController::class,'uploadPassbookAdmin'])->name('nominations.bank.passbook.upload');
                  // opsional admin override
              Route::post('/nominations/{nomination}/sk', [PipNominationController::class,'uploadSkPemberian'])->name('nominations.sk.upload');
              Route::post('/settings/upload-simpel', [PipSettingController::class,'uploadSimpel'])->name('settings.upload-simpel');
              Route::resource('requirement-schemas', PipRequirementSchemaController::class)->except('show');
              Route::delete('/nominations/{nomination}', [PipNominationController::class,'destroy'])->name('nominations.destroy');
              Route::post('/disbursements/{disbursement}/reject', [PipNominationController::class, 'rejectDisbursement'])->name('disbursements.reject');
              Route::get('/disbursements/{disbursement}/download', [PipNominationController::class, 'downloadDisbursementProof'])->name('disbursements.download');
                  // Halaman pengaturan gabungan (SIMPEL + skema + ketentuan dana PIP)
              Route::get('/settings', [PipRequirementSchemaController::class, 'index'])->name('settings.index');
                  // Simpan pengaturan (notes, requirements_schema_json, usage_terms_text, dll.)
              Route::post('/settings/update', [PipSettingController::class, 'update'])->name('settings.update');
          });
      });

        // ---------------------- PIKET (Operasional & Jadwal) ----------------------
        Route::prefix('piket')->name('piket.')->middleware(['auth'])->group(function () {
            // Manage roster (admin_sekolah|kurikulum|kesiswaan)
            Route::middleware('role_or_permission:admin_sekolah|kurikulum|kesiswaan')->group(function () {
                Route::get('/roster',           [PicketRosterController::class,'index'])->name('roster.index');
                Route::post('/roster',          [PicketRosterController::class,'store'])->name('roster.store');
                Route::delete('/roster/{id}',   [PicketRosterController::class,'destroy'])->name('roster.destroy');
            });

            // Operasional (lihat)
            Route::middleware('role_or_permission:guru_piket|kesiswaan|admin_sekolah|kepala_sekolah')->group(function () {
                Route::get('/',                 [PiketController::class,'dashboard'])->name('dashboard');
                Route::get('/kehadiran',        [PiketController::class,'studentsPage'])->name('students');
                Route::get('/kehadiran/data',   [PiketController::class,'studentsData'])->name('students.data');
                Route::get('/geofence',         [PiketController::class,'geofencePage'])->name('geofence');
                 Route::get('/geofence/data',    [PiketController::class,'geofenceData'])->name('geofence.data');
                Route::get('/students/download',[PiketController::class,'downloadMonthPdf'])->name('students.downloadPdf');
                Route::get('/students/download-6m', [PiketController::class,'downloadSixMonthRecapPdf'])->name('students.download6mPdf');
                Route::get('students/download-search-pdf', [PiketController::class, 'downloadSearchPdf'])->name('students.downloadSearchPdf');
                Route::get('/today',            [PiketController::class,'todayPage'])->name('today');
                Route::get('/today/data',       [PiketController::class,'todayData'])->name('today.data');
                Route::post('/today/bulk', [PiketController::class, 'todayBulkUpdate'])->name('today.bulk');
                Route::get('/geofence/harian',      [PiketController::class,'geofenceDailyPage'])->name('geofence.daily');
                Route::get('/geofence/harian/data', [PiketController::class,'geofenceDailyData'])->name('geofence.daily.data');
                Route::get('/leaves',        [PicketLeaveController::class,'index'])->name('leaves');
                Route::get('/leaves/data',   [PicketLeaveController::class,'data'])->name('leaves.data');
                Route::get('/leaves/file/{id}', [PicketLeaveController::class,'file'])->name('leaves.file');
                Route::post('/leaves/{id}/approve', [PicketLeaveController::class,'approve'])->name('leaves.approve');
                 Route::post('/leaves/{id}/reject',  [PicketLeaveController::class,'reject'])->name('leaves.reject');
            });

            // Operasional (tulis)
            Route::middleware('role_or_permission:guru_piket|kesiswaan|admin_sekolah')->group(function () {
                Route::post('/today/update',    [PiketController::class,'todayUpdate'])->name('today.update');
                Route::post('/manual',          [ManualAttendanceController::class,'store'])->name('manual.store');
            });
        });

        // ---------------------- Kehadiran: Dashboard petugas ----------------------
        Route::middleware('role:guru_piket|kesiswaan|admin_sekolah|kepala_sekolah|tas|guru')
            ->prefix('attendance')->name('attendance.')->group(function(){
                Route::post('/manual', [ManualAttendanceController::class,'store'])->name('manual.store');
                Route::get('/dashboard',       [AttendanceDashboardController::class,'index'])->name('dashboard');
                Route::get('/dashboard/data',  [AttendanceDashboardController::class,'data'])->name('dashboard.data');
            });

        // ---------------------- Kesiswaan: Catatan Kasus Siswa ----------------------
        Route::middleware(['auth', 'role:kesiswaan', 'sync_roles', 'employee_readonly'])
            ->prefix('kesiswaan')->name('kesiswaan.')->group(function () {
                Route::get('/kasus-siswa', [\App\Http\Controllers\WaliKelas\StudentCaseController::class, 'index'])
                    ->name('cases.index');
                Route::get('/kasus-siswa/{student}', [\App\Http\Controllers\WaliKelas\StudentCaseController::class, 'show'])
                    ->name('cases.show');
                Route::post('/kasus-siswa/{student}', [\App\Http\Controllers\WaliKelas\StudentCaseController::class, 'store'])
                    ->name('cases.store');
                Route::get('/kasus-siswa/edit/{case}', [\App\Http\Controllers\WaliKelas\StudentCaseController::class, 'edit'])
                    ->name('cases.edit');
                Route::put('/kasus-siswa/{case}', [\App\Http\Controllers\WaliKelas\StudentCaseController::class, 'update'])
                    ->name('cases.update');
                Route::delete('/kasus-siswa/{case}', [\App\Http\Controllers\WaliKelas\StudentCaseController::class, 'destroy'])
                    ->name('cases.destroy');
                Route::get('/kasus-siswa/download-agreement/{caseId}', [\App\Http\Controllers\WaliKelas\StudentCaseController::class, 'downloadAgreement'])
                    ->name('cases.download.agreement');
            });

        // ---------------------- Bendahara ----------------------
        Route::middleware('role:bendahara_sekolah')->prefix('bendahara')->name('bendahara.')->group(function () {
            Route::get('dashboard', [BendaharaDashboard::class, 'index'])->name('dashboard');

            Route::get('fee-types/create-for-student', [FeeTypeController::class, 'createForStudent'])->name('fee-types.create-for-student');
            Route::post('fee-types/store-for-student', [FeeTypeController::class, 'storeForStudent'])->name('fee-types.store-for-student');
            Route::resource('fee-types', FeeTypeController::class);

            // Historical payments
        Route::prefix('historical-payments')->name('historical-payments.')->group(function () {
            
            // Halaman Utama
            Route::get('/', [HistoricalPaymentController::class, 'index'])->name('index');
            
            // Impor / Ekspor Template
            Route::get('/download-template', [HistoricalPaymentController::class, 'downloadTemplate'])->name('download-template');
            Route::post('/import', [HistoricalPaymentController::class, 'import'])->name('import');
            
            // AJAX untuk data
            Route::get('/get-classes/{yearId}', [HistoricalPaymentController::class, 'getClassesByYear'])->name('get-classes');
            Route::get('/get-fee-types/{yearId}', [HistoricalPaymentController::class, 'getFeeTypesByYear'])->name('get-fee-types');
            
            // AJAX untuk pencarian siswa (INI YANG 404)
            Route::get('/get-students-by-grades/{yearId}', [HistoricalPaymentController::class, 'getStudentsByGrades'])->name('get-students-by-grades');
            Route::get('/search-students/{yearId}', [HistoricalPaymentController::class, 'searchStudents'])->name('search-students');

            // CRUD Jenis Biaya
            Route::get('/fee-types/create', [HistoricalPaymentController::class, 'createFeeTypeForm'])->name('fee-types.create');
            Route::post('/fee-types', [HistoricalPaymentController::class, 'storeFeeType'])->name('fee-types.store');
            Route::get('/fee-types/{feeType}/edit', [HistoricalPaymentController::class, 'editFeeTypeForm'])->name('fee-types.edit');
            Route::put('/fee-types/{feeType}', [HistoricalPaymentController::class, 'updateFeeType'])->name('fee-types.update');
            Route::delete('/fee-types/{feeType}', [HistoricalPaymentController::class, 'destroyFeeType'])->name('fee-types.destroy');
        });

            // PPDB refunds
            Route::prefix('ppdb')->name('ppdb.')->group(function () {
                Route::get('/', [BendPpdb::class, 'index'])->name('index');
                Route::get('/refunds', [Refunds::class, 'index'])->name('refunds.index');
                Route::get('/refunds/payment-details/{student}', [Refunds::class, 'getPaymentDetails'])->name('refunds.payment-details');
                Route::post('/refunds/{student}', [Refunds::class, 'process'])->name('refunds.process');
                Route::get('/refunds/receipt/{id}', [Refunds::class, 'downloadReceipt'])->name('refunds.receipt');
            });
        });

        // ---------------------- Pembebasan (Exemptions) ----------------------
        Route::middleware(['auth','verified'])->prefix('exemptions')->name('exemptions.')->group(function () {
            Route::get('/', [ArrearsExemptionController::class, 'index'])
                ->name('index')
                ->middleware('role:bendahara_sekolah|admin_sekolah');

            Route::resource('specific', SpecificExemptionController::class)->except('show')
                ->middleware('role:bendahara_sekolah|admin_sekolah');
            Route::get('specific/search-student', [SpecificExemptionController::class, 'searchStudent'])->name('specific.searchStudent');
            Route::get('specific/student/{student}/fee-types', [SpecificExemptionController::class, 'getFeeTypesForStudent'])->name('specific.feeTypesForStudent');
            Route::get('specific/student/{student}/spp-bills', [SpecificExemptionController::class, 'getSppBillsForStudent'])->name('specific.sppBillsForStudent');
            Route::get('specific/{exemption}/print', [SpecificExemptionController::class, 'printBeritaAcara'])->name('specific.print');
            Route::get('specific/{exemption}/preview', [SpecificExemptionController::class, 'previewBeritaAcara'])->name('specific.preview');

            Route::get('arrears/search', [ArrearsExemptionController::class, 'search'])->name('arrears.search');
            Route::post('arrears/{enrollment}/toggle', [ArrearsExemptionController::class, 'toggle'])
                ->name('arrears.toggle')
                ->middleware('role:bendahara_sekolah|admin_sekolah');
        });


        // ---------------------- Dispensasi (Kepsek & Admin) ----------------------
        Route::middleware('role:kepala_sekolah|admin_sekolah')->prefix('principal/eligibility')->name('principal.eligibility.')->group(function () {
            Route::get('/', [EligibilityController::class, 'index'])->name('index');
            Route::get('/{exam}/students', [EligibilityController::class, 'showStudents'])->name('students');
            Route::post('/{exam}/override/{student}', [EligibilityController::class, 'storeOverride'])->name('override.store');
        });

        // ---------------------- Panitia Ujian ----------------------
        Route::middleware('role:panitia_ujian|admin_sekolah')->prefix('exam-committee')->name('exam-committee.')->group(function () {
            Route::get('/', [ExamCommitteeController::class, 'index'])->name('index');
            Route::get('/{exam}/students', [ExamCommitteeController::class, 'showStudents'])->name('students');
            Route::get('/{exam}/check/{student}', [ExamCommitteeController::class, 'checkStudent'])->name('check');
            Route::post('/{exam}/check/{student}', [ExamCommitteeController::class, 'storeCheck'])->name('check.store');
            Route::get('/{exam}/agreements', [ExamCommitteeController::class, 'agreements'])->name('agreements');
            Route::post('/{exam}/agreement/{student}', [ExamCommitteeController::class, 'storeAgreement'])->name('agreement.store');
            Route::post('/{exam}/refer/{student}', [ExamCommitteeController::class, 'referToPrincipal'])->name('refer.store');
            Route::post('/{exam}/refer/{student}/cancel', [ExamCommitteeController::class, 'cancelReferral'])->name('refer.cancel');
            Route::get('/{exam}/monitoring', [ExamController::class, 'monitoring'])->name('monitoring');
        });

        // ---------------------- Pembayaran (staf keu & bendahara) ----------------------
        Route::middleware('role:staf_keuangan|bendahara_sekolah')->group(function () {
            Route::get('payments/lock', [PaymentLockController::class, 'show'])->name('payments.lock');
            Route::post('payments/unlock', [PaymentLockController::class, 'unlock'])->name('payments.unlock');
            Route::post('payments/pin', [PaymentLockController::class, 'setPin'])->name('payments.pin.set');
            Route::post('payments/pin-reset', [PaymentLockController::class, 'requestReset'])->name('payments.pin.reset.request');

            Route::middleware('payment.lock')->group(function () {
                Route::get('payments/search-student', [PaymentController::class, 'searchStudent'])->name('payments.search');
                Route::get('payments/create/{student}',[PaymentController::class, 'create'])->name('payments.create');
                Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
                Route::get('/payments/receipt/{receiptNumber}/preview', [PaymentController::class, 'previewReceipt'])->name('payments.receipt.preview');
                Route::get('payments/receipt/{receiptNumber}', [PaymentController::class, 'showReceipt'])->name('payments.receipt');
                Route::get('payments/daily-report/pdf', [PaymentController::class, 'downloadDailyReport'])->name('payments.daily-report.pdf');
                Route::get('payments/history', [PaymentController::class, 'history'])->name('payments.history');
                Route::get('/payments/report/historical/{date}', [PaymentController::class, 'downloadHistoricalReport'])->name('payments.historicalReport')->where('date', '\d{4}-\d{2}-\d{2}');
                Route::get('payments/receipt/{receiptNumber}/chrome', [PaymentReceiptChromeController::class, 'download'])->name('payments.receipt.chrome');
            });
        });

        // ---------------------- Kurikulum (read & impor jadwal) ----------------------
        Route::middleware('role:kurikulum|admin_sekolah')->prefix('curriculum')->name('curriculum.')->group(function () {
            Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
            Route::get('/exams/{exam}/schedule', [ExamController::class, 'schedule'])->name('exams.schedule');
            Route::get('/exams/{exam}/schedule/filter', [ExamController::class, 'filterSchedule'])->name('exams.schedule.filter');
            Route::post('/exams/{exam}/schedule/import', [ExamController::class, 'importSchedule'])->name('exams.schedule.import');
            Route::get('/exams/{exam}/schedule/export', [ExamController::class, 'exportScheduleTemplate'])->name('exams.schedule.export');

            // read-only siswa & pernyataan
            Route::get('/exams/{exam}/students', [ExamCommitteeController::class, 'showStudentsRo'])->name('exams.students.ro');
            Route::get('/exams/{exam}/agreements', [ExamCommitteeController::class, 'agreements'])->name('exams.agreements.ro');
             Route::get('/exams/{exam}/check/{student}', [ExamCommitteeController::class, 'checkStudent'])->name('exams.check.ro');

            Route::get('/exams/{exam}/monitoring', [ExamController::class, 'monitoring'])->name('exams.monitoring');
        });

        // ---------------------- KALENDER PENDIDIKAN (admin_sekolah & kurikulum) ----------------------
        Route::prefix('kalender')->name('calendar.')->middleware(['auth','role_or_permission:admin_sekolah|kurikulum|staf_kurikulum|kepala_sekolah'])->group(function () {
            Route::get('/',                    [CalendarController::class,'index'])->name('index');
            Route::get('/month',               [CalendarController::class,'monthData'])->name('monthData');
            Route::post('/range',              [CalendarController::class,'storeRange'])->name('storeRange');
            Route::delete('/day/{id}',         [CalendarController::class,'destroyDay'])->name('destroyDay');
            Route::post('/generate-weekends',  [CalendarController::class,'generateWeekends'])->name('generateWeekends');
            Route::post('/generate-weekdays',  [CalendarController::class,'generateWeekdays'])->name('generateWeekdays');
            Route::post('/settings',           [CalendarController::class,'updateSettings'])->name('updateSettings');
            Route::post('/create-next-year',   [CalendarController::class,'createNextYearCalendar'])->name('createNextYear');
            Route::post('/copy-from-previous', [CalendarController::class,'copyFromPrevious'])->name('copyFromPrevious');
            Route::get('/download',            [CalendarController::class,'downloadMonthPdf'])->name('downloadMonthPdf');
            Route::post('/destroy-selected', [CalendarController::class,'destroySelected'])->name('destroySelected');
            Route::post('/review',             [CalendarController::class,'review'])->name('review');
            Route::post('/approve',            [CalendarController::class,'approve'])->name('approve');
            Route::post('/publish',            [CalendarController::class,'publish'])->name('publish');
            Route::post('/change-requests/{changeRequest}/approve', [CalendarController::class,'approveChangeRequest'])->name('change-requests.approve');
            Route::post('/change-requests/{changeRequest}/reject', [CalendarController::class,'rejectChangeRequest'])->name('change-requests.reject');
        });
 

        // ---------------------- ADMIN > ATTENDANCE (tampilan rekap) ----------------------
        Route::prefix('admin/attendance')->name('admin.attendance.')->middleware(['auth','role_or_permission:admin_sekolah|kurikulum|kepala_sekolah'])->group(function () {
            Route::get('/', fn() => redirect()->route('admin.attendance.dashboard'))->name('root');

            // Halaman rekap kehadiran (view statis)
            Route::view('/policy',    'admin.attendance.policy')->name('policy.edit');

            // ====== DUTY ROSTERS (Manajemen Jadwal Piket) ======
            // Halaman utama (Blade) — memuat daftar & modal via AJAX
            Route::get('/duty-rosters', [PicketRosterController::class, 'index'])->name('duty-rosters.index');

            // API/AJAX: daftar versi di TA aktif
            Route::get('/duty-rosters/versions', [PicketRosterController::class, 'versions'])->name('duty-rosters.versions');

            // API/AJAX: buat versi baru (tanpa detail)
            Route::post('/duty-rosters', [PicketRosterController::class, 'store'])->name('duty-rosters.store');

            // API/AJAX: update start_date versi (hanya jika belum ada detail)
            Route::put('/duty-rosters/{version}', [PicketRosterController::class, 'update'])->name('duty-rosters.update');

            // API/AJAX: hapus versi (hanya jika belum ada detail; harus versi terbaru)
            Route::delete('/duty-rosters/{version}', [PicketRosterController::class, 'destroy'])->name('duty-rosters.destroy');

            // API/AJAX: get detail petugas untuk 1 versi (teachers, map hari, maxPerDay)
            Route::get('/duty-rosters/{version}/details', [PicketRosterController::class, 'details'])->name('duty-rosters.details');

            // API/AJAX: simpan petugas untuk 1 versi (tutup ERA lama, buka ERA baru, sync spatie)
            Route::post('/duty-rosters/{version}/details', [PicketRosterController::class, 'saveDetails'])->name('duty-rosters.details.save');
            Route::get('/duty-rosters/teacher-search', [PicketRosterController::class, 'teacherSearch'])->name('duty-rosters.teacher-search');
            Route::get('/employee-settings', [EmployeeAttendanceSettingController::class, 'index'])->name('employee-settings.index');
            Route::post('/employee-settings', [EmployeeAttendanceSettingController::class, 'update'])->name('employee-settings.update');
            Route::post('/employee-settings/bulk', [EmployeeAttendanceSettingController::class, 'applyBulk'])->name('employee-settings.bulk');
            Route::get('/employee-settings/{employee}', [EmployeeAttendanceSettingController::class, 'show'])->name('employee-settings.show');
            Route::post('/employee-settings/{employee}', [EmployeeAttendanceSettingController::class, 'updateDays'])->name('employee-settings.days.update');
            Route::get('/employees', [AdminEmployeeAttendanceController::class, 'index'])->name('employees.index');
            Route::post('/employees/{employee}/manual', [AdminEmployeeAttendanceController::class, 'storeManual'])->name('employees.manual.store');
            Route::delete('/employees/{employee}/manual', [AdminEmployeeAttendanceController::class, 'destroyManual'])->name('employees.manual.destroy');
            Route::get('/requests', [EmployeeAttendanceRequestController::class, 'index'])->name('requests.index');
            Route::post('/requests/{attendanceRequest}/approve', [EmployeeAttendanceRequestController::class, 'approve'])->name('requests.approve');
            Route::post('/requests/{attendanceRequest}/reject', [EmployeeAttendanceRequestController::class, 'reject'])->name('requests.reject');
            Route::get('/recap/gtk', [EmployeeAttendanceRequestController::class, 'recapPage'])->name('requests.recap');
            Route::get('/recap/gtk/data', [EmployeeAttendanceRequestController::class, 'recapData'])->name('requests.recap.data');
            // Catatan: JANGAN daftarkan calendar.index di sini (sudah ada di /kalender)
        });

        Route::middleware('role:kurikulum|kepala_sekolah')->prefix('admin/lesson-plans')->name('lesson-plans.approval.')->group(function () {
            Route::get('/', [LessonPlanApprovalController::class, 'index'])->name('index');
            Route::get('/{lessonPlan}/preview', [LessonPlanApprovalController::class, 'preview'])->name('preview');
            Route::get('/{lessonPlan}/pdf', [LessonPlanApprovalController::class, 'pdf'])->name('pdf');
            Route::post('/{lessonPlan}/approve', [LessonPlanApprovalController::class, 'approve'])->name('approve');
            Route::post('/{lessonPlan}/reject', [LessonPlanApprovalController::class, 'reject'])->name('reject');
        });

        Route::middleware('role:kurikulum|staf_kurikulum|admin_sekolah')->prefix('curriculum/lesson-plans')->name('curriculum.lesson-plans.')->group(function () {
            Route::get('/', [CurriculumLessonPlanController::class, 'index'])->name('index');
            Route::get('/{lessonPlan}', [CurriculumLessonPlanController::class, 'show'])->name('show');
            Route::get('/materials/{material}/review', [LessonPlanMaterialController::class, 'editor'])->name('materials.review');
        });

        Route::middleware('role:kepala_sekolah')->prefix('kepsek/lesson-plans')->name('kepsek.lesson-plans.')->group(function () {
            Route::get('/', [KepsekLessonPlanController::class, 'index'])->name('index');
            Route::get('/{lessonPlan}', [KepsekLessonPlanController::class, 'show'])->name('show');
            Route::post('/{lessonPlan}/approve', [KepsekLessonPlanController::class, 'approve'])->name('approve');
            Route::post('/{lessonPlan}/notes', [KepsekLessonPlanController::class, 'storeNote'])->name('notes.store');
            Route::get('/materials/{material}/review', [LessonPlanMaterialController::class, 'editor'])->name('materials.review');
            Route::post('/materials/{material}/approve', [LessonPlanMaterialController::class, 'approveByHeadmaster'])->name('materials.approve');
        });

        // ---------------------- Laporan (gabungan akses) ----------------------
        Route::middleware('role:yayasan|admin_sekolah|kepala_sekolah|bendahara_sekolah|staf_keuangan')->group(function () {
            Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

            Route::get('arrears', [ArrearsController::class, 'index'])->name('arrears.index');
            Route::get('arrears/details/{student}', [ArrearsController::class, 'showDetails'])->name('arrears.details');
            Route::get('arrears/class-details/{class}', [ArrearsController::class, 'showClassDetails'])->name('arrears.class.details');
            Route::get('arrears/inactive', [ArrearsController::class, 'inactiveIndex'])->name('arrears.inactive');

            Route::get('/laporan/jenis-biaya', [FeeTypeStatsController::class, 'index'])->name('reports.fee-types.index');
            Route::get('/laporan/jenis-biaya/export', [FeeTypeStatsController::class, 'exportExcel'])->name('reports.fee-types.export');

            Route::get('/laporan/pemasukan', [ReportController::class, 'paymentSummary'])->name('reports.payments.summary');
            Route::get('/laporan/pemasukan-harian', [ReportController::class, 'dailyIncomeSummary'])->name('reports.daily_income');

            Route::get('/ajax/reports/summary', [ReportController::class, 'ajaxSummary'])->name('ajax.reports.summary');
            Route::get('/ajax/reports/transactions', [ReportController::class, 'ajaxTransactions'])->name('ajax.reports.transactions');

            Route::get('/reports/recapitulation/vertical', [ReportController::class, 'previewVerticalRecapitulation'])->name('reports.recapitulation.vertical.preview');
        });

        Route::middleware(['role:bendahara_sekolah|staf_keuangan|admin_sekolah'])->group(function () {
            Route::get('reports/recapitulation/pdf', [ReportController::class, 'downloadRecapitulationPdf'])->name('reports.recapitulation.pdf');
            Route::get('arrears/letter/{student}', [ArrearsController::class, 'generateLetter'])->name('arrears.letter');
            Route::get('arrears/class-letter/{class}', [ArrearsController::class, 'generateClassLetter'])->name('arrears.class.letter');
            Route::get('/reports/recapitulation/vertical/pdf', [ReportController::class, 'downloadVerticalRecapitulationPdf'])->name('reports.recapitulation.vertical.pdf');
        });
    });
    /*
|--------------------------------------------------------------------------
| PANEL WALI KELAS (role: wali_kelas)
|--------------------------------------------------------------------------

    Route::middleware(['auth', 'role:wali_kelas', 'sync_roles', 'employee_readonly'])
        ->prefix('walikelas')
        ->name('walikelas.')
        ->group(function () {
            
            // Dashboard bisa diarahkan ke data siswa
            Route::get('/', function() {
                return redirect()->route('walikelas.students.index');
            })->name('dashboard');

            // 1. Manajemen Siswa (Read-Only)
            Route::prefix('siswa')->name('students.')->group(function() {
                // Menampilkan daftar siswa di kelasnya
                Route::get('/', [WaliKelas\StudentController::class, 'index'])->name('index');
                // Menampilkan detail satu siswa
                Route::get('/{student}', [WaliKelas\StudentController::class, 'show'])->name('show');
            });
            
            // 2. Monitoring Keuangan (Read-Only)
            //Route::prefix('keuangan')->name('reports.')->group(function() {
              //  Route::get('/laporan', [WaliKelas\ReportController::class, 'index'])->name('index');
                //Route::get('/pemasukan', [WaliKelas\ReportController::class, 'paymentSummary'])->name('payments.summary');
                //Route::get('/tunggakan', [WaliKelas\ReportController::class, 'arrears'])->name('arrears.index');
                //Route::get('/jenis-biaya', [WaliKelas\ReportController::class, 'feeTypeStats'])->name('fee-types.index');
            //});
            
            // 3. Program Indonesia Pintar (PIP) (Read-Only)
            //Route::get('/pip', [WaliKelas\PipController::class, 'index'])->name('pip.index');
            
            // 4. Kehadiran (Read-Only)
            //Route::prefix('kehadiran')->name('attendance.')->group(function() {
              //  Route::get('/rekap', [WaliKelas\AttendanceController::class, 'report'])->name('report');
               // Route::get('/izin-sakit', [WaliKelas\LeaveController::class, 'index'])->name('leaves.index');
               // Route::get('/geofencing', [WaliKelas\GeofenceController::class, 'index'])->name('geofence.index');
           // });
    }); */
    //require __DIR__ . '/walikelas.php';


});
Route::get('/debug-gemini-models', function () {
    $school = \App\Models\School::first();
    
    if (!$school || empty($school->ai_api_key)) {
        return response()->json(['error' => 'No API Key found in DB'], 400);
    }

    try {
        $apiKey = \Illuminate\Support\Facades\Crypt::decryptString($school->ai_api_key);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to decrypt key'], 500);
    }

    // Ask Google: "What models can I use with this key?"
    $response = \Illuminate\Support\Facades\Http::get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
    
    return $response->json();
});

// Auth scaffolding (Fortify/Breeze/Jetstream dsb.)
require __DIR__ . '/auth.php';
