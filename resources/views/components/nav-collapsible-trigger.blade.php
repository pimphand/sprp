@props(['active' => false])

{{-- 
    Komponen ini adalah tombol pemicu untuk submenu.
    Ia menerima atribut dari parent, termasuk event @click dari Alpine.js.
    Ikon panah akan berputar otomatis berdasarkan variabel 'open' dari Alpine.js di parent-nya.
--}}

<button {{ $attributes->merge([
    'class' => 'flex w-full items-center justify-between rounded-lg p-2 text-left text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-800 focus:outline-none'
]) }}>
    <span class="inline-flex items-center gap-2">
        {{-- Di sinilah teks seperti "Manajemen Siswa" akan ditampilkan --}}
        {{ $slot }}
    </span>

    <svg class="h-5 w-5 shrink-0 text-gray-500 transition-transform duration-200"
         :class="{ 'rotate-180': open }"
         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
    </svg>
</button>