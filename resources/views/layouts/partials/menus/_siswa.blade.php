<h3 class="px-3 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
    Portal Siswa
</h3>

<x-nav-link :href="route('portal.home')" :active="request()->routeIs('portal.home')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H11v7a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
    </svg>
    <span>Beranda</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('portal.biodata')" :active="request()->routeIs('portal.biodata')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12a4 4 0 100-8 4 4 0 000 8zm6 8v-1a4 4 0 00-4-4H10a4 4 0 00-4 4v1"/>
    </svg>
    <span>Biodata</span>
</x-nav-link>
<hr class="my-4 border-gray-200">

{{-- ▼ Menu Keuangan Bertingkat --}}
<div x-data="{ open: {{ $keuanganSiswaActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
        </svg>
        <span>Keuangan</span>
        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
             viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div class="pl-8" {!! xcloakIfClosed($keuanganSiswaActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('portal.finance.bills')" :active="request()->routeIs('portal.finance.bills')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2zm2 8h6m-6 4h6"/>
                </svg>
                <span>Tagihan</span>
            </x-nav-link>
            <x-nav-link :href="route('portal.finance.payments')" :active="request()->routeIs('portal.finance.payments')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Pembayaran</span>
            </x-nav-link>
            <x-nav-link :href="route('portal.finance.arrears')" :active="request()->routeIs('portal.finance.arrears')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M5.07 19a9 9 0 1113.86 0H5.07z"/>
                </svg>
                <span>Tunggakan</span>
            </x-nav-link>
            @if($portalPipVisible)
            <x-nav-link :href="route('portal.pip.list')"
                        :active="request()->routeIs('portal.pip.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4l2.5 5 5.5.8-4 3.9.9 5.6-4.9-2.6-4.9 2.6.9-5.6-4-3.9 5.5-.8L12 4z"/>
                </svg>
                <span>PIP</span>
            </x-nav-link>
            @endif
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">

<x-nav-link :href="route('portal.learning-recap')" :active="request()->routeIs('portal.learning-recap')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v1h2a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V10a2 2 0 012-2h2V7a2 2 0 012-2zm0 0V3h6v2m-4 8l2 2 4-4"/>
    </svg>
    <span>Rekap Presensi & Penilaian</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('portal.exam.card')" :active="request()->routeIs('portal.exam.card')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l9 5-9 5-9-5 9-5zM3 10v6a2 2 0 002 2h14a2 2 0 002-2v-6"/>
    </svg>
    <span>Daftar Ujian</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
