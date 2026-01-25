<div x-data="{ open: {{ $monitoringCommonActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="mt-2 flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
    <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
    </svg>
    <span>Monitoring Keuangan</span>
        {{-- ✅ Versi anti-flicker --}}
        <svg
            @class([
                'ml-auto h-4 w-4 transition-transform duration-300',
                'rotate-180' => $monitoringCommonActive
            ])
            :class="{'rotate-180': open}"
            viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($monitoringCommonActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('reports.daily_income')" :active="$reportsDailyIncomeActive">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 7h20v10H2V7m4 2h4v6H6V9m8 0h4v6h-4V9m-4 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <span>{{ __('Laporan Pemasukan') }}</span>
            </x-nav-link>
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
