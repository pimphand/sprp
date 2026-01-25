<h3 class="px-3 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Portal Pendaftaran</h3>
<x-nav-link :href="route('ppdb.portal.dashboard')" :active="request()->routeIs('ppdb.portal.dashboard')">Dashboard</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('ppdb.portal.form')" :active="request()->routeIs('ppdb.portal.form')">Biodata & Formulir</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('ppdb.portal.payments')" :active="request()->routeIs('ppdb.portal.payments')">Daftar Pembayaran</x-nav-link>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('ppdb.portal.test.show')" :active="request()->routeIs('ppdb.portal.test.*')">Tes Kompetensi</x-nav-link>
<hr class="my-4 border-gray-200">