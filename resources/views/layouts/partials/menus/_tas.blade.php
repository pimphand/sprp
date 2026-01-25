<h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">TENAGA ADMINISTRASI</h3>
<hr class="my-4 border-gray-200">
<x-nav-link :href="route('tas.dashboard')" :active="request()->routeIs('tas.dashboard')">Dashboard</x-nav-link>
<hr class="my-4 border-gray-200">

{{-- ▼ Grup Menu: Manajemen Siswa --}}
<div x-data="{ open: {{ $manajemenSiswaActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.122-1.28-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.122-1.28.356-1.857m0 0a5.002 5.002 0 019.288 0M12 14a4 4 0 100-8 4 4 0 000 8z" />
        </svg>
        <span>Manajemen Siswa</span>
        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" x-cloak :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.*')">Data Siswa</x-nav-link>
            <x-nav-link :href="route('admin.student-accounts.index')" :active="request()->routeIs('admin.student-accounts.*')">Akun Siswa</x-nav-link>
            <x-nav-link :href="route('admin.attendance.reports')" :active="request()->routeIs('admin.attendance.reports')">Laporan Absensi</x-nav-link>
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">

{{-- ▼ Manajemen GTK --}}
<div x-data="{ open: {{ $tasGtkActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
        </svg>
        <span>Manajemen GTK</span>
        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div class="pl-8" {!! xcloakIfClosed($tasGtkActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <x-nav-link :href="route('admin.employees.index')" :active="request()->routeIs('admin.employees.*')">Data GTK</x-nav-link>
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">

<x-nav-link :href="route('admin.pip.nominations.index')" :active="$adminPipActive">
    Program Indonesia Pintar (PIP)
</x-nav-link>
<hr class="my-4 border-gray-200">

