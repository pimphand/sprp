<h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Kurikulum</h3>
<div class="space-y-1 rounded-lg">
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
<hr class="my-4 border-gray-200">
