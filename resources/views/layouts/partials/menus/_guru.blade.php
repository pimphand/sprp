@php
    $showGuruDashboard = $showGuruDashboard ?? true;
@endphp

<h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Guru</h3>

@if($showGuruDashboard)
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
