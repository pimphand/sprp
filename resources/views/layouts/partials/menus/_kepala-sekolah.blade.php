@php
    $kepsekPipActive         = request()->routeIs('kepsek.pip.*', 'kepsek.pip.nominations.*');
    $kepsekEligibilityActive = request()->routeIs('kepsek.eligibility.*');
    $kepsekStudentsActive    = request()->routeIs('kepsek.students.*');

    $kepsekMonitoringActive    = request()->routeIs('kepsek.monitoring.*');
    $kepsekDailyIncomeActive   = request()->routeIs('kepsek.monitoring.pemasukan');
    $kepsekFeeTypeReportActive = request()->routeIs('kepsek.monitoring.fee_type');
    $kepsekRekapActive         = request()->routeIs('kepsek.monitoring.rekap', 'kepsek.monitoring.rekap_vertical.preview');
    $kepsekTunggakanActive     = request()->routeIs('kepsek.monitoring.tunggakan', 'kepsek.monitoring.tunggakan.*');

    $kepsekCurriculumActive =
        request()->routeIs('calendar.*') ||
        request()->routeIs('admin.lesson-schedules.*') ||
        request()->routeIs('kepsek.lesson-plans.*') ||
        request()->routeIs('teaching-journal.recap');

    $kepsekGtkActive =
        request()->routeIs('admin.attendance.requests.*') ||
        request()->routeIs('admin.attendance.requests.recap*');

    $kepsekEmployeeId  = auth()->user()?->employee?->id;
    $kepsekHasTeaching = $kepsekEmployeeId
        ? \App\Models\ClassSubject::where('teacher_id', $kepsekEmployeeId)->exists()
        : false;
@endphp

@if($kepsekHasTeaching)
    <h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">
        Guru
    </h3>
    @if(auth()->user()?->hasRole('guru'))
        <x-nav-link :href="route('guru.dashboard')" :active="request()->routeIs('guru.dashboard')">
            <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H11v7a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>
            <span>Dashboard</span>
        </x-nav-link>
    @endif
    <x-nav-link :href="route('lesson-plans.index')" :active="request()->routeIs('lesson-plans.*')">
        <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h5a2 2 0 002-2m0-12h7a2 2 0 012 2v12a2 2 0 01-2 2h-7m0-16v16"/>
        </svg>
        <span>Modul Ajar</span>
    </x-nav-link>
    <x-nav-link :href="route('teaching-journal.index')" :active="request()->routeIs('teaching-journal.*') && !request()->routeIs('teaching-journal.recap')">
        <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2zm0 0V3h6v2"/>
        </svg>
        <span>Jurnal Presensi & Penilaian</span>
    </x-nav-link>
    <x-nav-link :href="route('teaching-journal.recap', ['scope' => 'teacher'])" :active="request()->routeIs('teaching-journal.recap') && request('scope') === 'teacher'">
        <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2zm0 0V3h6v2m-4 8l2 2 4-4"/>
        </svg>
        <span>Rekap Presensi & Penilaian (Guru)</span>
    </x-nav-link>
    <hr class="my-4 border-gray-200">
@endif

<h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">
    Kepala Sekolah
</h3>

<x-nav-link :href="route('kepsek.dashboard')" :active="request()->routeIs('kepsek.dashboard')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H11v7a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
    </svg>
    <span>Dashboard</span>
</x-nav-link>
<hr class="my-4 border-gray-200">

{{-- Menu Kurikulum --}}
<div x-data="{ open: {{ $kepsekCurriculumActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
        </svg>
        <span>Menu Kurikulum</span>
        <svg @class(['ml-auto h-4 w-4 transition-transform duration-300','rotate-180' => $kepsekCurriculumActive]) :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($kepsekCurriculumActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('calendar.index')" :active="request()->routeIs('calendar.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Kalender Pendidikan</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.lesson-schedules.index')" :active="request()->routeIs('admin.lesson-schedules.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h7v7H4V6m9 0h7v7h-7V6M4 15h7v7H4v-7m9 0h7v7h-7v-7"/>
                </svg>
                <span>Jadwal Pelajaran</span>
            </x-nav-link>
            <x-nav-link :href="route('kepsek.lesson-plans.index')" :active="request()->routeIs('kepsek.lesson-plans.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h5a2 2 0 002-2m0-12h7a2 2 0 012 2v12a2 2 0 01-2 2h-7m0-16v16"/>
                </svg>
                <span>Modul Ajar Guru</span>
            </x-nav-link>
            <x-nav-link :href="route('teaching-journal.recap')" :active="request()->routeIs('teaching-journal.recap') && request('scope') !== 'teacher'">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2zm0 0V3h6v2m-4 8l2 2 4-4"/>
                </svg>
                <span>Rekap Presensi & Penilaian</span>
            </x-nav-link>
        </div>
    </div>
</div>

<hr class="my-4 border-gray-200">

{{-- Manajemen GTK --}}
<div x-data="{ open: {{ $kepsekGtkActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
        </svg>
        <span>Manajemen GTK</span>
        <svg @class(['ml-auto h-4 w-4 transition-transform duration-300','rotate-180' => $kepsekGtkActive]) :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($kepsekGtkActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('admin.attendance.requests.index')" :active="request()->routeIs('admin.attendance.requests.index')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2zm2 8h6m-6 4h6"/>
                </svg>
                <span>Permohonan Izin/Sakit GTK</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.attendance.requests.recap')" :active="request()->routeIs('admin.attendance.requests.recap*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m4-9v9m4-13v13"/>
                </svg>
                <span>Rekap Kehadiran GTK</span>
            </x-nav-link>
        </div>
    </div>
</div>

<hr class="my-4 border-gray-200">

{{-- Monitoring Keuangan --}}
<div x-data="{ open: {{ $kepsekMonitoringActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="mt-2 flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
        </svg>
        <span>Monitoring Keuangan</span>
        <svg
            @class(['ml-auto h-4 w-4 transition-transform duration-300','rotate-180' => $kepsekMonitoringActive])
            :class="{'rotate-180': open}"
            viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div class="pl-8" {!! xcloakIfClosed($kepsekMonitoringActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('kepsek.monitoring.pemasukan')" :active="$kepsekDailyIncomeActive">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 7h20v10H2V7m4 2h4v6H6V9m8 0h4v6h-4V9m-4 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <span>Laporan Pemasukan</span>
            </x-nav-link>
            <x-nav-link :href="route('kepsek.monitoring.tunggakan')" :active="$kepsekTunggakanActive">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                </svg>
                <span>Tunggakan</span>
            </x-nav-link>
            <x-nav-link :href="route('kepsek.monitoring.fee_type')" :active="$kepsekFeeTypeReportActive">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h8l5 5-8 8-5-5V7zm0 0V3h4"/>
                </svg>
                <span>Laporan Jenis Biaya</span>
            </x-nav-link>
            <x-nav-link :href="route('kepsek.monitoring.rekap')" :active="$kepsekRekapActive">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2zm2 8h6m-6 4h6m-6-8h6"/>
                </svg>
                <span>Laporan</span>
            </x-nav-link>
        </div>
    </div>
</div>

<hr class="my-4 border-gray-200">

<x-nav-link :href="route('kepsek.students.index')" :active="$kepsekStudentsActive">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m4-9v9m4-13v13"/>
    </svg>
    <span>Rekap Kehadiran Siswa</span>
</x-nav-link>

<hr class="my-4 border-gray-200">

<x-nav-link :href="route('kepsek.pip.nominations.index')" :active="$kepsekPipActive">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4l2.5 5 5.5.8-4 3.9.9 5.6-4.9-2.6-4.9 2.6.9-5.6-4-3.9 5.5-.8L12 4z"/>
    </svg>
    <span>Program Indonesia Pintar (PIP)</span>
</x-nav-link>

<hr class="my-4 border-gray-200">

<x-nav-link :href="route('kepsek.eligibility.index')" :active="$kepsekEligibilityActive">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-1a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <span>Dispensasi Ujian</span>
</x-nav-link>

<hr class="my-4 border-gray-200">

<x-nav-link :href="route('kepsek.surat.index')" :active="request()->routeIs('kepsek.surat.index', 'surat.index')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l11-11m0 0l-6 6m6-6L10 14m-6 2l6-2-6-2V6l6 8"/>
    </svg>
    <span>Daftar Surat Keluar</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
