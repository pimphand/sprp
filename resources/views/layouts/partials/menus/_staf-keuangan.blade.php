<h3 class="px-3 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Staf Keuangan</h3>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('payments.search')" :active="request()->routeIs('payments.*')">
    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 7h20v10H2V7m4 2h4v6H6V9m8 0h4v6h-4V9m-4 2a2 2 0 100 4 2 2 0 000-4z"/>
    </svg>
    <span>Pembayaran</span>
</x-nav-link>
<hr class="my-4 border-gray-200">
@include('layouts.partials.menus._monitoring-keuangan')
<hr class="my-4 border-gray-200">
