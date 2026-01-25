@php
    $manajemenSiswaWkOpen = isRouteOn('walikelas.students.*');
    $monitoringKeuanganWkOpen = isRouteOn('walikelas.reports.*');
    $pipWkOpen = isRouteOn('walikelas.pip.*');
    $rekapWkOpen = isRouteOn('walikelas.teaching-journal.recap');
    $rekapKehadiranWkOpen = isRouteOn('walikelas.attendance.report', 'walikelas.attendance.data');
    $izinSakitWkOpen = isRouteOn('walikelas.attendance.leaves.*');
    $kasusSiswaWkOpen = isRouteOn('walikelas.cases.*');
@endphp

<div class="border-t border-gray-200 py-2">
    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-500">
        Wali Kelas
    </p>
</div>

<x-nav-link :href="route('walikelas.students.index')" :active="$manajemenSiswaWkOpen">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.122-1.28.356-1.857m0 0a5.002 5.002 0 019.288 0M12 14a4 4 0 100-8 4 4 0 000 8z"/>
    </svg>
    <span>Data Siswa</span>
</x-nav-link>

<x-nav-link :href="route('walikelas.teaching-journal.recap')" :active="$rekapWkOpen">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2zm0 0V3h6v2m-4 8l2 2 4-4"/>
    </svg>
    <span>Rekap Presensi & Penilaian</span>
</x-nav-link>

<div x-data="{ open: {{ $monitoringKeuanganWkOpen ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m4-9v9m4-13v13"/>
        </svg>
        <span>Monitoring Keuangan</span>
        <svg @class([
                'ml-auto h-4 w-4 transition-transform',
                'rotate-180' => $monitoringKeuanganWkOpen
            ])
            :class="{'rotate-180': open}"
             viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div class="pl-8" {!! xcloakIfClosed($monitoringKeuanganWkOpen) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('walikelas.reports.payments.summary')" :active="isRouteOn('walikelas.reports.payments.summary')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a4 4 0 00-8 0v2M5 11h14a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2v-7a2 2 0 012-2z"/>
                </svg>
                <span>Laporan Pemasukan</span>
            </x-nav-link>
            <x-nav-link :href="route('walikelas.reports.arrears.index')" :active="isRouteOn('walikelas.reports.arrears.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m4-9v9m4-13v13"/>
                </svg>
                <span>Tunggakan</span>
            </x-nav-link>
        </div>
    </div>
</div>

<x-nav-link :href="route('walikelas.pip.index')" :active="$pipWkOpen">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 7.292M5.05 17.9A7 7 0 0119 17.9M12 12v7"/>
    </svg>
    <span>Program Indonesia Pintar (PIP)</span>
</x-nav-link>

<x-nav-link :href="route('walikelas.attendance.report')" :active="$rekapKehadiranWkOpen">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
    </svg>
    <span>Rekap Kehadiran Siswa</span>
</x-nav-link>

<x-nav-link :href="route('walikelas.attendance.leaves.index')" :active="$izinSakitWkOpen">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m-7 5h14a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v11a2 2 0 002 2z"/>
    </svg>
    <span>Pengajuan Izin/Sakit Siswa</span>
</x-nav-link>

<x-nav-link :href="route('walikelas.cases.index')" :active="$kasusSiswaWkOpen">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2z"/>
    </svg>
    <span>Catatan Kasus Siswa</span>
</x-nav-link>
