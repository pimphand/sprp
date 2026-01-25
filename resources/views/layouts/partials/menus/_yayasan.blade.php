<h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">
    Yayasan
</h3>

{{-- Dashboard: semua role yayasan --}}
@hasanyrole('yayasan|yayasan_keuangan|yayasan_viewer')
    @php $active = request()->routeIs('yayasan.dashboard'); @endphp
    <a href="{{ route('yayasan.dashboard') }}"
       class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
        </svg>
        <span>Dashboard</span>
    </a>
@endhasanyrole

<hr class="my-4 border-gray-200">

{{-- Tahun Ajaran: hanya super admin yayasan --}}
@role('yayasan')
    @php $active = request()->routeIs('yayasan.academic-years.*'); @endphp
    <a href="{{ route('yayasan.academic-years.index') }}"
       class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25m10.5-2.25v2.25M6 1.875h12a1.875 1.875 0 011.875 1.875v16.5A1.875 1.875 0 0118 22.125H6A1.875 1.875 0 014.125 20.25V3.75A1.875 1.875 0 016 1.875zM4.125 9h15.75" />
        </svg>
        <span>Tahun Ajaran</span>
    </a>

    <hr class="my-4 border-gray-200">

    @php $active = request()->routeIs('yayasan.schools.*'); @endphp
    <a href="{{ route('yayasan.schools.index') }}"
       class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6.75h1.5m-1.5 3h1.5m-1.5 3h1.5M9 21v-2.25c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
        </svg>
        <span>Kelola Sekolah</span>
    </a>

    <hr class="my-4 border-gray-200">

    @php $active = request()->routeIs('yayasan.users.*'); @endphp
    <a href="{{ route('yayasan.users.index') }}"
       class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003c0 1.113.285 2.16.786 3.07M15 19.128c-1.113 0-2.16-.285-3.07-.786M7.5 14.25c0-1.113-.285-2.16-.786-3.07M7.5 14.25v.003c0 1.113.285 2.16.786 3.07M7.5 14.25c-1.113 0-2.16-.285-3.07-.786m0 0A4.125 4.125 0 013.375 12c0-1.113.285-2.16.786-3.07m0 0A4.125 4.125 0 017.5 7.875c1.113 0 2.16.285 3.07.786M7.5 14.25c1.113 0 2.16.285 3.07.786m0 0A4.125 4.125 0 0014.625 12c0-1.113-.285-2.16-.786-3.07M14.625 12a4.125 4.125 0 01-3.07-.786" />
        </svg>
        <span>Kelola User Yayasan</span>
    </a>

    <hr class="my-4 border-gray-200">
@endrole

{{-- ▼ Monitoring Keuangan (Yayasan) --}}
@hasanyrole('yayasan|yayasan_keuangan|yayasan_viewer')
@php
    $monitoringYayasanActive = request()->routeIs('yayasan.monitoring.*')|| request()->routeIs('yayasan.arrears.*');
@endphp

<div x-data="{ open: {{ $monitoringYayasanActive ? 'true' : 'false' }} }" class="w-full">
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $monitoringYayasanActive ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
        </svg>
        <span>Monitoring Keuangan</span>
        
        {{-- PERBAIKAN: Menggunakan @class dari Blade untuk anti-flicker --}}
        <svg 
            @class([
                'ml-auto h-4 w-4 transition-transform duration-200',
                'rotate-180' => $monitoringYayasanActive
            ])
            :class="{'rotate-180': open}"
             viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div class="pl-5" {!! xcloakIfClosed($monitoringYayasanActive) !!} :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">

            @php $active = request()->routeIs('yayasan.monitoring.daily_income'); @endphp
            <a href="{{ route('yayasan.monitoring.daily_income') }}"
               class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25M3.75 4.5A.75.75 0 014.5 3.75h1.5a.75.75 0 01.75.75v.75m0 0v.75a.75.75 0 00.75.75h3a.75.75 0 00.75-.75V5.25m0 0A.75.75 0 0112 4.5h1.5a.75.75 0 01.75.75v.75m0 0v.75a.75.75 0 00.75.75h3a.75.75 0 00.75-.75V5.25m0 0A.75.75 0 0118 4.5h1.5a.75.75 0 01.75.75v.75M2.25 12l1.5-1.5 1.5 1.5M2.25 15l1.5-1.5 1.5 1.5M2.25 18l1.5-1.5 1.5 1.5M21.75 12l-1.5-1.5-1.5 1.5M21.75 15l-1.5-1.5-1.5 1.5M21.75 18l-1.5-1.5-1.5 1.5m-16.5-5.25h.008v.008H5.25v-.008zM9.75 12h.008v.008H9.75v-.008zM14.25 12h.008v.008H14.25v-.008zM18.75 12h.008v.008H18.75v-.008zM9.75 15h.008v.008H9.75v-.008zM14.25 15h.008v.008H14.25v-.008zM18.75 15h.008v.008H18.75v-.008zM9.75 18h.008v.008H9.75v-.008zM14.25 18h.008v.008H14.25v-.008zM18.75 18h.008v.008H18.75v-.008z" />
                </svg>
                <span>Laporan Pemasukan</span>
            </a>

            @php $active = request()->routeIs('yayasan.arrears.*'); @endphp
            <a href="{{ route('yayasan.arrears.index') }}"
               class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                <span>Tunggakan</span>
            </a>

            @php $active = request()->routeIs('yayasan.monitoring.fee_types'); @endphp
            <a href="{{ route('yayasan.monitoring.fee_types') }}"
               class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75c0-.231-.035-.454-.1-.664M6.75 7.5H4.875c-1.105 0-2.018.895-2.018 2.018v.001M6.75 7.5V4.875c0-1.105 2.018-2.018 4.5-2.018h4.5c2.482 0 4.5 1.11 4.5 2.018v2.625" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5H3.75v11.25A2.25 2.25 0 006 21h6a2.25 2.25 0 002.25-2.25V7.5H9.75" />
                </svg>
                <span>Laporan Jenis Biaya</span>
            </a>

            @php $active = request()->routeIs('yayasan.monitoring.recap') || request()->routeIs('yayasan.monitoring.recap-vertical'); @endphp
            <a href="{{ route('yayasan.monitoring.recap') }}"
               class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm {{ $active ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} focus:outline-none">
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h15.75c.621 0 1.125.504 1.125 1.125v6.75c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 013 19.875v-6.75zM19.5 12v-2.625c0-.621-.504-1.125-1.125-1.125H16.5v2.25c0 .621-.504 1.125-1.125 1.125H8.625c-.621 0-1.125-.504-1.125-1.125V8.25H4.125A1.125 1.125 0 003 9.375V12M12 15v4.5" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3v1.5h4.5V3M12 3c-1.657 0-3 1.343-3 3v.75h6V6c0-1.657-1.343-3-3-3z" />
                </svg>
                <span>Laporan</span>
            </a>
        </div>
    </div>
</div>
<hr class="my-4 border-gray-200">
@endhasanyrole