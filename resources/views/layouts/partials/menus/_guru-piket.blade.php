@php
    $piketActive = $piketActive ?? request()->routeIs('piket.*');
    $isKesiswaanMenu = auth()->user()?->hasRole('kesiswaan');
    $menuLabel = $menuLabel ?? ($isKesiswaanMenu ? 'Kesiswaan' : 'Guru Piket');
    $isStaticGroup = strtolower($menuLabel) === 'kesiswaan';
@endphp

@if($isStaticGroup)
    <h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">{{ $menuLabel }}</h3>
    <div class="space-y-1">
        <x-nav-link :href="route('piket.today')" :active="request()->routeIs('piket.today*')">
            <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Input Kehadiran (Hari Ini)</span>
        </x-nav-link>
        <x-nav-link :href="route('piket.students')" :active="request()->routeIs('piket.students*')">
            <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m4-9v9m4-13v13"/>
            </svg>
            <span>Rekap Kehadiran Siswa</span>
        </x-nav-link>
        <x-nav-link :href="route('piket.geofence')" :active="request()->routeIs('piket.geofence*')">
            <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a3 3 0 110-6 3 3 0 010 6zm0 0v9m-7 0h14"/>
            </svg>
            <span>Kehadiran Geofencing (In/Out)</span>
        </x-nav-link>
        <x-nav-link :href="route('piket.roster.index')" :active="request()->routeIs('piket.roster.*')">
            <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Jadwal Piket</span>
        </x-nav-link>
        <x-nav-link :href="route('kesiswaan.cases.index')" :active="request()->routeIs('kesiswaan.cases.*')">
            <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2z"/>
            </svg>
            <span>Catatan Kasus Siswa</span>
        </x-nav-link>
        <x-nav-link :href="route('piket.leaves')" :active="request()->routeIs('piket.leaves*')">
            <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m-7 5h14a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v11a2 2 0 002 2z"/>
            </svg>
            <span>Pengajuan Izin / Sakit</span>
        </x-nav-link>
    </div>
@else
    <div x-data="{ open: {{ $piketActive ? 'true' : 'false' }} }" class="w-full">
        <button type="button" @click="open = !open"
                class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
            <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2v-7H3v7a2 2 0 002 2z"/>
            </svg>
            <span>{{ $menuLabel }}</span>
            <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div class="pl-8" x-cloak :class="open ? 'block' : 'hidden'">
            <div class="mt-1 space-y-1 rounded-lg">
                <x-nav-link :href="route('piket.today')" :active="request()->routeIs('piket.today*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Input Kehadiran (Hari Ini)</span>
                </x-nav-link>
                <x-nav-link :href="route('piket.students')" :active="request()->routeIs('piket.students*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m4-9v9m4-13v13"/>
                    </svg>
                    <span>Rekap Kehadiran Siswa</span>
                </x-nav-link>
                <x-nav-link :href="route('piket.geofence')" :active="request()->routeIs('piket.geofence*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a3 3 0 110-6 3 3 0 010 6zm0 0v9m-7 0h14"/>
                    </svg>
                    <span>Kehadiran Geofencing (In/Out)</span>
                </x-nav-link>
                @if($isKesiswaanMenu)
                    <x-nav-link :href="route('piket.roster.index')" :active="request()->routeIs('piket.roster.*')">
                        <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Jadwal Piket</span>
                    </x-nav-link>
                    <x-nav-link :href="route('kesiswaan.cases.index')" :active="request()->routeIs('kesiswaan.cases.*')">
                        <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2z"/>
                        </svg>
                        <span>Catatan Kasus Siswa</span>
                    </x-nav-link>
                @endif
                <x-nav-link :href="route('piket.leaves')" :active="request()->routeIs('piket.leaves*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m-7 5h14a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v11a2 2 0 002 2z"/>
                    </svg>
                    <span>Pengajuan Izin / Sakit</span>
                </x-nav-link>
            </div>
        </div>
    </div>
@endif
<hr class="my-4 border-gray-200">
