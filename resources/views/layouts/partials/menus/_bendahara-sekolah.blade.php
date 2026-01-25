<h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Bendahara</h3>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('bendahara.dashboard')" :active="request()->routeIs('bendahara.dashboard')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H11v7a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
    </svg>
    <span>Dashboard</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('bendahara.fee-types.index')" :active="request()->routeIs('bendahara.fee-types.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h8l5 5-8 8-5-5V7zm0 0V3h4"/>
    </svg>
    <span>Jenis Biaya</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('bendahara.historical-payments.index')" :active="request()->routeIs('bendahara.historical-payments.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l-4-4m4 4l4-4M4 21h16"/>
    </svg>
    <span>Impor Historis</span>
</x-nav-link>
<hr class="my-4 border-gray-200">

{{-- ▼ PPDB --}}
<div x-data="{ open: {{ $bendaharaPpdbActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9.414a1 1 0 00-.293-.707L14.293 3.293A1 1 0 0013.586 3H5a2 2 0 00-2 2z"/>
        </svg>
        <span>PPDB</span>
        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
             viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($bendaharaPpdbActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('bendahara.ppdb.index')" :active="request()->routeIs('bendahara.ppdb.index')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 20h14a2 2 0 002-2V7a2 2 0 00-2-2H9L7 3H5a2 2 0 00-2 2v13a2 2 0 002 2z"/>
                </svg>
                <span>Data Pendaftar</span>
            </x-nav-link>
            <x-nav-link :href="route('bendahara.ppdb.refunds.index')" :active="request()->routeIs('bendahara.ppdb.refunds.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M5 19a9 9 0 0014-7M19 5a9 9 0 00-14 7"/>
                </svg>
                <span>Refund</span>
            </x-nav-link>
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">

<x-nav-link :href="route('payments.search')" :active="request()->routeIs('payments.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 7h20v10H2V7m4 2h4v6H6V9m8 0h4v6h-4V9m-4 2a2 2 0 100 4 2 2 0 000-4z"/>
    </svg>
    <span>Pembayaran</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('exemptions.index')" :active="request()->routeIs('exemptions.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4a8 8 0 018 8m-8-8a8 8 0 00-8 8m16 0a8 8 0 01-8 8m8-8H4"/>
    </svg>
    <span>Pembebasan Biaya</span>
</x-nav-link>
<hr class="my-4 border-gray-200">

<x-nav-link :href="route('admin.pip.nominations.index')" :active="$adminPipActive">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 7.292M5.05 17.9A7 7 0 0119 17.9M12 12v7"/>
    </svg>
    <span>Program Indonesia Pintar (PIP)</span>
</x-nav-link>
<hr class="my-4 border-gray-200">

<div x-data="{ open: {{ $monitoringCommonActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="mt-2 flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
    <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
    </svg>
    <span>Monitoring Keuangan</span>
    <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
        viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
    </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($monitoringCommonActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('arrears.index')" :active="request()->routeIs('arrears.*')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                </svg>
                <span>Tunggakan</span>
            </x-nav-link>
            <x-nav-link :href="route('reports.fee-types.index')" :active="$reportsFeeTypeActive">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h8l5 5-8 8-5-5V7zm0 0V3h4"/>
                </svg>
                <span>Laporan Jenis Biaya</span>
            </x-nav-link>
            <x-nav-link :href="route('reports.index')" :active="$reportsOnlyActive">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2zm2 8h6m-6 4h6m-6-8h6"/>
                </svg>
                <span>Laporan</span>
            </x-nav-link>
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">
