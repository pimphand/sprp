@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();

    // --- Helper lebih dulu (dipakai di variabel2 di bawah) ---
    if (!function_exists('isRouteOn')) {
        function isRouteOn(...$patterns) {
            foreach ($patterns as $p) { if (request()->routeIs($p)) return true; }
            return false;
        }
    }
    if (!function_exists('xcloakIfClosed')) {
        function xcloakIfClosed($isOpen) { return $isOpen ? '' : 'x-cloak'; }
    }

    // --- Flags Peran ---
    $isYayasan       = $user?->hasRole('yayasan');
    $isAdminSekolah  = $user?->hasRole('admin_sekolah');
    $isKepalaSekolah = $user?->hasRole('kepala_sekolah');
    $isBendahara     = $user?->hasRole('bendahara_sekolah');
    $isStafKeuangan  = $user?->hasRole('staf_keuangan');
    $isPanitiaUjian  = $user?->hasRole('panitia_ujian');
    $isCalonSiswa    = $user?->hasRole('calon_siswa');
    $isSiswa         = $user?->hasRole('siswa');
    $isKesiswaan     = $user?->hasRole('kesiswaan');
    $isKurikulum     = $user?->hasRole('kurikulum');
    $isStafKurikulum = $user?->hasRole('staf_kurikulum');
    $isTas           = $user?->hasRole('tas');
    $isGuru          = $user?->hasRole('guru');
    $isWaliKelas     = $user?->hasRole('wali_kelas');
    $employeeId      = $user?->employee?->id;
    $hasTeachingAssignment = $employeeId
        ? \App\Models\ClassSubject::where('teacher_id', $employeeId)->exists()
        : false;

    $employeeAttendanceRoles = [
        'admin_sekolah',
        'kepala_sekolah',
        'guru',
        'guru_piket',
        'wali_kelas',
        'kurikulum',
        'staf_kurikulum',
        'kesiswaan',
        'tas',
        'bendahara_sekolah',
        'staf_keuangan',
        'panitia_ujian',
    ];
    $showEmployeeAttendanceMenu = $user
        && ($user->hasAnyRole($employeeAttendanceRoles) || $user->employee);
    $activityLogRoles = [
        'admin_sekolah',
        'kepala_sekolah',
        'kurikulum',
        'staf_kurikulum',
        'guru',
        'tas',
        'bendahara_sekolah',
        'staf_keuangan',
        'wali_kelas',
        'kesiswaan',
        'guru_piket',
        'panitia_ujian',
        'siswa',
    ];
    $showActivityLogMenu = $user && $user->hasAnyRole($activityLogRoles);

    // --- Active states tambahan ---
    $adminPipActive  = isRouteOn('admin.pip.nominations.*', 'admin.pip.disbursements.*', 'admin.pip.requirement-schemas.*', 'admin.pip.pemberian.*');
    $portalPipActive = isRouteOn('portal.pip.*');

    // ▼▼▼ PERBAIKAN DI SINI ▼▼▼
    $adminAttendanceOpen =
        request()->routeIs('admin.attendance.duty-rosters.*') ||
        request()->routeIs('admin.attendance.historical.*') ||
        request()->routeIs('admin.attendance.employee-settings.*') ||
        request()->routeIs('admin.attendance.employees.*') ||
        request()->routeIs('admin.attendance.requests.*') ||
        request()->routeIs('employee.attendance') ||
        request()->routeIs('employee.attendance.*') ||
        request()->routeIs('piket.students*') ||
        request()->routeIs('piket.geofence*') || // Ditambahkan
        request()->routeIs('piket.leaves*');     // Ditambahkan
    // ▲▲▲ AKHIR PERBAIKAN ▲▲▲

    $isGuruPiket = $user?->hasRole('guru_piket') || $user?->can('piket.manage');

    $curriculumMenuOpen =
        request()->routeIs('calendar.*') ||
        request()->routeIs('admin.lesson-schedules.*') ||
        request()->routeIs('admin.attendance.policy.*') ||
        request()->routeIs('teaching-journal.recap') ||
        request()->routeIs('curriculum.*');

    $piketActive = request()->routeIs('piket.*');

    // --- Flags untuk State Aktif Menu (PENTING) ---
    $openUserPanel            = request()->routeIs('profile.*');
    $reportsFeeTypeActive     = request()->routeIs('reports.fee-types.*');
    $tasGtkActive             = request()->routeIs('admin.employees.*');
    $guruMenuOpen             = request()->routeIs('guru.*');
    $reportsOnlyActive        = request()->routeIs('reports.index');
    $reportsDailyIncomeActive = request()->routeIs('reports.daily_income');

    // Buka submenu Keuangan siswa juga saat berada di halaman PIP
    $keuanganSiswaActive = request()->routeIs('portal.finance.*') || request()->routeIs('portal.pip.*');

    // Active states untuk Admin
    $adminPpdbActive       = request()->routeIs('admin.ppdb.*') || request()->routeIs('admin.prospective-student-accounts.*');
    $adminGtkActive        = request()->routeIs('admin.employees.*')
        || request()->routeIs('admin.employee-accounts.*')

        || request()->routeIs('admin.attendance.employee-settings.*')
        || request()->routeIs('admin.attendance.employees.*')
        || request()->routeIs('admin.attendance.requests.*')
        || request()->routeIs('admin.attendance.requests.recap*')
        || request()->routeIs('admin.attendance.duty-rosters.*');
    $manajemenSiswaActive  = request()->routeIs('admin.students.*')
        || request()->routeIs('admin.student-accounts.*')
        || request()->routeIs('admin.historical-data.*')
        || request()->routeIs('admin.attendance.historical.*')
        || request()->routeIs('piket.today*')
        || request()->routeIs('piket.students*')
        || request()->routeIs('piket.leaves*')
        || request()->routeIs('piket.geofence*');
    $adminExamsActive      = request()->routeIs('admin.exams.*');

    // Active states untuk Bendahara
    $bendaharaPpdbActive   = request()->routeIs('bendahara.ppdb.*');

    // Active states untuk Panitia & Kepsek
    $committeeActive            = request()->routeIs('exam-committee.*');
    $principalEligibilityActive = request()->routeIs('principal.eligibility.*');

    // Active states untuk Monitoring (dipakai bersama)
    $monitoringCommonActive  = request()->routeIs('arrears.*') || request()->routeIs('reports.*') || request()->routeIs('reports.fee-types.*');
    $monitoringYayasanActive = request()->routeIs('yayasan.reports.*') || $monitoringCommonActive;

    $kurikulumExamsActive = request()->routeIs('curriculum.exams.*');

    // Variabel opsional
    $selectedAcademicYear = $selectedAcademicYear ?? null;
    $allAcademicYears     = $allAcademicYears ?? [];

    // Cek visibilitas PIP di Portal Siswa (hanya untuk siswa yang terdaftar PIP pada TA aktif)
    $activeYearId = session('selected_academic_year_id') ?: \App\Models\AcademicYear::where('is_active', true)->value('id');
    $portalPipVisible = false;
    if ($isSiswa && optional($user)->student) {
        $stu = $user->student;

        // coba batasi ke sekolah aktif siswa bila ada
        $schoolId = $stu->enrollments()->latest('id')->value('school_id') ?? $user->school_id;

        $nisnNoZero = $stu->nisn ? ltrim($stu->nisn, '0') : null;

        $portalPipVisible = \App\Models\PipNomination::query()
            ->when($schoolId, fn ($q) => $q->where('school_id', $schoolId))
            ->where(function ($q) use ($stu, $nisnNoZero) {
                $q->where('student_id', $stu->id);
                if ($nisnNoZero) {
                    // toleransi NISN dengan leading zero
                    $q->orWhereRaw("regexp_replace(nisn, '^0+', '') = ?", [$nisnNoZero]);
                }
            })
            ->exists();
    }
@endphp

<aside class="w-72 shrink-0 border-r bg-white">
    {{-- HEADER LOGO --}}
    <div class="flex h-16 items-center justify-center border-b">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2">
            <img src="{{ asset('images/logo SPR.png') }}" alt="Logo SPR"
                 class="block h-9 w-auto" width="160" height="40"
                 loading="eager" fetchpriority="high" decoding="sync">
        </a>
    </div>

    <div class="h-[calc(100vh-4rem)] overflow-y-auto">
        <nav class="space-y-2 p-2">

            {{-- ============ PANEL PENGGUNA ============ --}}
            <div x-data="{ open: {{ $openUserPanel ? 'true' : 'false' }} }" class="space-y-1">
                <button type="button" @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg bg-gray-100 p-3 text-left text-sm hover:bg-gray-200 focus:outline-none">
                    <span class="truncate">
                        <span class="block font-semibold text-gray-900">{{ $user?->name ?? 'Pengguna' }}</span>
                        <span class="block text-xs text-gray-500">
                            TA: {{ $selectedAcademicYear?->name ?? 'Pilih Tahun' }}
                        </span>
                    </span>
                    <svg class="h-5 w-5 text-gray-500 transition-transform" :class="{'rotate-180': open}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div class="rounded-b-lg border bg-white"
                     {!! xcloakIfClosed($openUserPanel) !!} :class="open ? 'block' : 'hidden'">
                    <div class="space-y-4 p-3">
                        @if(!$isSiswa && !$isCalonSiswa)
                            <form method="POST" action="{{ route('academic-year.set') }}" class="w-full">
                                @csrf
                                <label class="mb-2 block text-xs font-semibold text-gray-600">Ganti Tahun Ajaran</label>
                                <select name="academic_year_id" onchange="this.form.submit()"
                                        class="w-full rounded-md border border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach($allAcademicYears as $year)
                                        <option value="{{ $year->id }}" @selected($selectedAcademicYear?->id == $year->id)>
                                            TA: {{ $year->name }} @if(!empty($year->is_active)) (Aktif) @endif
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @endif

                        <div class="flex items-center justify-around border-t border-gray-200 pt-2">
                            <a href="{{ route('profile.edit') }}"
                               class="rounded-md px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-800">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-md px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-800">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4 border-gray-200">

            <x-nav-link :href="route('attendance.home')" :active="request()->routeIs('attendance.home')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Beranda Kehadiran</span>
            </x-nav-link>

            @if($isSiswa)
                <x-nav-link :href="route('portal.attendance')" :active="request()->routeIs('portal.attendance') || request()->routeIs('portal.attendance.*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a3 3 0 110-6 3 3 0 010 6zm0 0v9m-7 0h14"/>
                    </svg>
                    <span>Presensi Geofence</span>
                </x-nav-link>
            @endif

            @if($showEmployeeAttendanceMenu)
                <x-nav-link :href="route('employee.attendance')" :active="request()->routeIs('employee.attendance*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-1a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Presensi Geofence</span>
                </x-nav-link>
            @endif

            @if($showActivityLogMenu)
                <x-nav-link :href="route('admin.activity-logs.index')" :active="request()->routeIs('admin.activity-logs.*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Log Aktivitas</span>
                </x-nav-link>
            @endif

            @include('layouts.partials.menu-surat')

            <hr class="my-4 border-gray-200">

            {{-- ===================== MENU PER ROLE ===================== --}}
            
            @if($isGuru && !$isKepalaSekolah)
                @include('layouts.partials.menus._guru', ['showGuruDashboard' => !($isTas || $isBendahara || $isStafKeuangan)])
            @endif

            @if($isTas && $hasTeachingAssignment && !$isGuru)
                @include('layouts.partials.menus._guru', ['showGuruDashboard' => false])
            @endif

            @if($isTas)
                @include('layouts.partials.menus._tas')
            @endif

            @if($isBendahara && $hasTeachingAssignment && !$isGuru)
                @include('layouts.partials.menus._guru', ['showGuruDashboard' => false])
            @endif

            @if($isYayasan)
                @include('layouts.partials.menus._yayasan')
            @endif

            @if($isKepalaSekolah)
                @include('layouts.partials.menus._kepala-sekolah')
            @endif
            
            @if($isAdminSekolah)
                @include('layouts.partials.menus._admin-sekolah')
            @endif

            @if($isCalonSiswa)
                @include('layouts.partials.menus._calon-siswa')
            @endif

            @if($isSiswa)
                @include('layouts.partials.menus._siswa')
            @endif

            @if($isBendahara)
                @include('layouts.partials.menus._bendahara-sekolah')
            @endif
            
            @if($isStafKeuangan && !$isBendahara) {{-- Hanya tampil jika dia staf keuangan TAPI BUKAN bendahara --}}
                @if($hasTeachingAssignment && !$isGuru)
                    @include('layouts.partials.menus._guru', ['showGuruDashboard' => false])
                @endif
                @include('layouts.partials.menus._staf-keuangan')
            @endif

            @if($isKurikulum || $isStafKurikulum)
                @include('layouts.partials.menus._kurikulum')
            @endif

            @if ($isKesiswaan)
                @include('layouts.partials.menus._guru-piket', ['menuLabel' => 'Kesiswaan'])
            @elseif ($isGuruPiket)
                @include('layouts.partials.menus._guru-piket', ['menuLabel' => 'Guru Piket'])
            @endif

            @if ($isWaliKelas && !$isAdminSekolah)
                @include('layouts.partials.menus._wali-kelas')
            @endif

            @if($isPanitiaUjian)
                @include('layouts.partials.menus._panitia-ujian')
            @endif

        </nav>
    </div>
</aside>
