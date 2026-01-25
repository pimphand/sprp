@php
    // --- PERUBAHAN LOGIKA DI SINI ---
    // Sekarang menu akan tampil jika user adalah admin_sekolah ATAU punya izin surat.
    $canRead = auth()->user()->hasRole('admin_sekolah') || auth()->user()->can('surat.read') || auth()->user()->can('surat.full');
    
    // admin_sekolah secara otomatis dianggap sebagai admin surat.
    $canAdmin = auth()->user()->hasRole('admin_sekolah') || auth()->user()->can('surat.full');

    // Variabel untuk menentukan apakah menu harus terbuka (aktif)
    // Wildcard admin.surat.* otomatis menangkap route settings, divisions, sequences, dll.
    $suratMenuActive = request()->routeIs('surat.*') || request()->routeIs('admin.surat.*');
@endphp

@if($canRead)
<div x-data="{ open: {{ $suratMenuActive ? 'true' : 'false' }} }" class="w-full">
    {{-- Tombol Utama Menu --}}
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        
        {{-- Ikon Surat --}}
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
        
        <span>Pengelolaan Surat</span>
        
        {{-- Ikon Panah Lipat --}}
        <svg
            @class([
                'ml-auto h-4 w-4 transition-transform duration-300',
                'rotate-180' => $suratMenuActive
            ])
            :class="{'rotate-180': open}"
            viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- Daftar Sub-Menu --}}
    <div class="pl-8" x-cloak :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            
            <x-nav-link :href="route('surat.index')" :active="request()->routeIs('surat.index','surat.create', 'surat.edit', 'surat.preview')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l11-11m0 0l-6 6m6-6L10 14m-6 2l6-2-6-2V6l6 8"/>
                </svg>
                <span>Daftar Surat Keluar</span>
            </x-nav-link>

            @php
                // Tentukan URL tujuan berdasarkan izin (termasuk role admin_sekolah)
                $incomingLetterUrl = $canAdmin
                    ? route('admin.surat.incoming') 
                    : route('surat.masuk.index');
            @endphp
            <x-nav-link :href="$incomingLetterUrl" :active="request()->routeIs('admin.surat.incoming', 'surat.masuk.index')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0l-4 4H8l-4-4m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5"/>
                </svg>
                <span>Daftar Surat Masuk</span>
            </x-nav-link>

            <x-nav-link :href="route('surat.book.form')" :active="request()->routeIs('surat.book.form')">
                <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
                <span>Cek Nomor Surat</span>
            </x-nav-link>

            @if($canAdmin)
                {{-- ▼▼▼ BAGIAN YANG DIUBAH ▼▼▼ --}}
                
                {{-- Menu baru gabungan --}}
                {{-- Kita tambahkan 'admin.surat.divisions.users' agar menu tetap aktif saat sedang edit anggota --}}
                <x-nav-link :href="route('admin.surat.settings')" :active="request()->routeIs('admin.surat.settings', 'admin.surat.divisions.users')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6a6 6 0 100 12 6 6 0 000-12zM19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z"/>
                    </svg>
                    <span>Pengaturan</span>
                </x-nav-link>

                <x-nav-link :href="route('admin.surat.reports')" :active="request()->routeIs('admin.surat.reports*')">
                    <svg class="mr-2 h-4 w-4 text-current" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4h10l4 4v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2zm2 8h6m-6 4h6m-6-8h6"/>
                    </svg>
                    <span>Laporan</span>
                </x-nav-link>
                
                {{-- ▲▲▲ SELESAI PERUBAHAN ▲▲▲ --}}
            @endif
        </div>
    </div>
</div>
@endif
