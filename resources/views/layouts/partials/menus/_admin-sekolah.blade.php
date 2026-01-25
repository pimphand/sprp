{{-- resources/views/layouts/partials/menus/_admin-sekolah.blade.php --}}
<h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Admin Sekolah</h3>

<x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H11v7a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
    </svg>
    <span>Dashboard</span>
</x-nav-link>
<x-nav-link :href="route('admin.academic-years.index')" :active="request()->routeIs('admin.academic-years.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
    </svg>
    <span>Tahun Ajaran</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('admin.school-profile.edit')" :active="request()->routeIs('admin.school-profile.edit')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7a2 2 0 012-2h10a2 2 0 012 2v14M9 21V9h6v12"/>
    </svg>
    <span>Profil Sekolah</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('admin.school-settings.edit')" :active="request()->routeIs('admin.school-settings.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16M10 6a2 2 0 11-4 0 2 2 0 014 0m8 6a2 2 0 11-4 0 2 2 0 014 0m8 6a2 2 0 11-4 0 2 2 0 014 0"/>
    </svg>
    <span>Pengaturan AI & Kurikulum</span>
</x-nav-link>
<x-nav-link :href="route('admin.backups.index')" :active="request()->routeIs('admin.backups.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v4H4V4m2 4v10a2 2 0 002 2h8a2 2 0 002-2V8M10 12h4"/>
    </svg>
    <span>Backup & Restore Data</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
@php
    $menuKelasActive =
        request()->routeIs([
            'admin.classes.*',
            'admin.classes.subjects',
            'admin.class-subjects.*',
            'admin.school-subjects*',
            'admin.school-subjects.*',
            'admin.subject-groups.*',
        ])
        || request()->is('admin/classes/*/subjects*')
        || request()->is('admin/class-subjects*')
        || request()->is('admin/school-subjects*');
    $employeeAccountsActive = request()->routeIs('admin.employee-accounts.*')
        && !request()->routeIs('admin.employee-accounts.payment-lock*');
@endphp
<x-nav-link :href="route('admin.yayasan_api_key.show')" :active="request()->routeIs('admin.yayasan_api_key.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 13a5 5 0 007.07 0l1.41-1.41a5 5 0 00-7.07-7.07L10 5m4 6a5 5 0 01-7.07 0L5.52 9.59a5 5 0 017.07-7.07L14 3"/>
    </svg>
    <span>Integrasi Yayasan</span>
</x-nav-link>
<x-nav-link :href="route('admin.classes.index')" :active="$menuKelasActive">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2m14 0v8a2 2 0 01-2 2H7a2 2 0 01-2-2v-8m4 4h6"/>
    </svg>
    <span>Manajemen Kelas</span>
</x-nav-link>

<hr class="my-4 border-gray-200">

{{-- Manajemen GTK --}}
<div x-data="{ open: {{ $adminGtkActive ? 'true' : 'false' }} }" class="w-full">
  <button type="button" @click="open = !open"
          class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
      <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
      </svg>
      <span>Manajemen GTK</span>
      <svg @class(['ml-auto h-4 w-4 transition-transform duration-300','rotate-180' => $adminGtkActive]) :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
      </svg>
  </button>

  <div class="pl-8" {!! xcloakIfClosed($adminGtkActive) !!} :class="open ? 'block' : 'hidden'">
      <div class="mt-1 space-y-1 rounded-lg">
          <x-nav-link :href="route('admin.employees.index')" :active="request()->routeIs('admin.employees.*')">
              <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
              </svg>
              <span>Data GTK</span>
          </x-nav-link>
          <x-nav-link :href="route('admin.employee-accounts.index')" :active="$employeeAccountsActive">
              <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12a4 4 0 100-8 4 4 0 000 8zM6 20a6 6 0 0112 0"/>
              </svg>
              <span>Akun & Employment GTK</span>
          </x-nav-link>
          <x-nav-link :href="route('admin.employee-accounts.payment-lock')" :active="request()->routeIs('admin.employee-accounts.payment-lock*')">
              <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0v4M6 11h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2z"/>
              </svg>
              <span>Kunci Menu Pembayaran</span>
          </x-nav-link>
          <x-nav-link :href="route('admin.attendance.employee-settings.index')" :active="request()->routeIs('admin.attendance.employee-settings.*')">
              <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span>Setting Jam GTK</span>
          </x-nav-link>
          <x-nav-link :href="route('admin.attendance.employees.index')" :active="request()->routeIs('admin.attendance.employees.*')">
              <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-1a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span>Absensi GTK</span>
          </x-nav-link>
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
          <x-nav-link :href="route('admin.attendance.duty-rosters.index')" :active="request()->routeIs('admin.attendance.duty-rosters.*')">
              <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l8 4v5c0 5-3.5 9.5-8 11-4.5-1.5-8-6-8-11V7l8-4zm-3 9l2 2 4-4"/>
              </svg>
              <span>Petugas Piket</span>
          </x-nav-link>
      </div>
  </div>
</div>
<hr class="my-4 border-gray-200">

{{-- MENU KURIKULUM --}}
<div x-data="{ open: {{ $curriculumMenuOpen ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
        <span>Menu Kurikulum</span>
        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" @if($curriculumMenuOpen) style="transform: rotate(180deg);" @endif viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($curriculumMenuOpen) !!} :class="open ? 'block' : 'hidden'">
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
            <x-nav-link :href="route('curriculum.lesson-plans.index')" :active="request()->routeIs('curriculum.lesson-plans.*')">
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

{{-- PPDB --}}
<div x-data="{ open: {{ $adminPpdbActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9.5a1 1 0 00-1-1H12l-2-2H4a1 1 0 00-1 1z"/></svg>
        <span>PPDB</span>
        <svg @class(['ml-auto h-4 w-4 transition-transform duration-300','rotate-180' => $adminPpdbActive]) :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div class="pl-8" {!! xcloakIfClosed($adminPpdbActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('admin.ppdb.infos.index')" :active="request()->routeIs('admin.ppdb.infos.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                </svg>
                <span>Informasi PPDB</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.prospective-student-accounts.index')" :active="request()->routeIs('admin.prospective-student-accounts.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12a4 4 0 100-8 4 4 0 000 8zm6 8v-1a4 4 0 00-4-4H10a4 4 0 00-4 4v1m12-8h4m-2-2v4"/>
                </svg>
                <span>Akun Calon Siswa</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.ppdb.management')" :active="request()->routeIs('admin.ppdb.management')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
                <span>Manajemen Siswa</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.ppdb.placement.form')" :active="request()->routeIs('admin.ppdb.placement.form')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10l-3-3m3 3l-3 3M17 17H7l3 3m-3-3l3-3"/>
                </svg>
                <span>Penempatan Kelas</span>
            </x-nav-link>
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">

{{-- Manajemen Siswa --}}
<div x-data="{ open: {{ $manajemenSiswaActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.122-1.28-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.122-1.28.356-1.857m0 0a5.002 5.002 0 019.288 0M12 14a4 4 0 100-8 4 4 0 000 8z" /></svg>
        <span>Manajemen Siswa</span>
        <svg @class(['ml-auto h-4 w-4 transition-transform duration-300','rotate-180' => $manajemenSiswaActive]) :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($manajemenSiswaActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
                <span>Data Siswa</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.student-accounts.index')" :active="request()->routeIs('admin.student-accounts.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a4 4 0 11-8 0 4 4 0 018 0zm4 12h-4l-2 2h-2v-2l2-2h2l2-2"/>
                </svg>
                <span>Akun Siswa</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.historical-data.index')" :active="request()->routeIs('admin.historical-data.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h16v4H4V4m2 4v10a2 2 0 002 2h8a2 2 0 002-2V8M10 12h4"/>
                </svg>
                <span>Data Historis</span>
            </x-nav-link>
            <x-nav-link :href="route('admin.attendance.historical.index')" :active="request()->routeIs('admin.attendance.historical.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0l-4 4m4-4l4 4"/>
                </svg>
                <span>Impor Kehadiran Historis</span>
            </x-nav-link>
            <x-nav-link :href="route('piket.today')" :active="request()->routeIs('piket.today*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4h9v9M4 20l5-1 10-10-4-4L5 15l-1 5z"/>
                </svg>
                <span>Input Kehadiran (Hari Ini)</span>
            </x-nav-link>
            <x-nav-link :href="route('piket.students')" :active="request()->routeIs('piket.students*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m4-9v9m4-13v13"/>
                </svg>
                <span>Rekap Kehadiran Siswa</span>
            </x-nav-link>
            <x-nav-link :href="route('piket.leaves')" :active="request()->routeIs('piket.leaves*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2zm2 8h6m-6 4h6"/>
                </svg>
                <span>Pengajuan Izin / Sakit Siswa</span>
            </x-nav-link>
            <x-nav-link :href="route('piket.geofence')" :active="request()->routeIs('piket.geofence*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-4.35 7-10a7 7 0 10-14 0c0 5.65 7 10 7 10zm0-8a2 2 0 110-4 2 2 0 010 4z"/>
                </svg>
                <span>Kehadiran Geofencing Siswa</span>
            </x-nav-link>
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">

{{-- Monitoring Keuangan --}}
@include('layouts.partials.menus._monitoring-keuangan')
<hr class="my-4 border-gray-200">

{{-- Manajemen Ujian --}}
<x-nav-link :href="route('admin.exams.index')" :active="$adminExamsActive">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l9 5-9 5-9-5 9-5zM3 10v6a2 2 0 002 2h14a2 2 0 002-2v-6"/>
    </svg>
    <span>Manajemen Ujian</span>
</x-nav-link>
<hr class="my-4 border-gray-200">

{{-- Program Indonesia Pintar (PIP) --}}
<x-nav-link :href="route('admin.pip.nominations.index')" :active="$adminPipActive">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4l2.5 5 5.5.8-4 3.9.9 5.6-4.9-2.6-4.9 2.6.9-5.6-4-3.9 5.5-.8L12 4z"/>
    </svg>
    <span>Program Indonesia Pintar (PIP)</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
