<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lengkapi Data Historis (Tahap 2): Impor Jurusan & Kelas untuk T.A. {{ $historicalYear->name }}
        </h2>
    </x-slot>

    <div class="space-y-2">
            @if(!$is_active_year)
            <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
              <span class="font-medium">Mode Hanya Lihat!</span> Anda harus berada di tahun ajaran aktif untuk bisa mengubah data historis.
            </div>
            @endif

            {{-- Menampilkan Pesan Sukses atau Error untuk setiap form --}}
            @if(session('success_majors')) <div class="bg-green-100 border-green-400 text-green-700 p-4 rounded-md">{{ session('success_majors') }}</div> @endif
            @if(session('error_majors')) <div class="bg-red-100 border-red-400 text-red-700 p-4 rounded-md">{{ session('error_majors') }}</div> @endif
            @if(session('success_classes')) <div class="bg-green-100 border-green-400 text-green-700 p-4 rounded-md">{{ session('success_classes') }}</div> @endif
            @if(session('error_classes')) <div class="bg-red-100 border-red-400 text-red-700 p-4 rounded-md">{{ session('error_classes') }}</div> @endif
            
            <div class="flex justify-between items-center">
                 <a href="{{ route('admin.historical-data.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg text-sm">&larr; Kembali ke Tahap 1</a>
                 <a href="{{ route('admin.historical-data.register.show', ['academic_year_id' => $historicalYear->id]) }}" 
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm @if(!$hasClassData) opacity-50 cursor-not-allowed @endif"
                    @if(!$hasClassData) onclick="alert('Anda harus mengimpor data kelas terlebih dahulu.'); return false;" @endif>
                    Lanjutkan ke Tahap 3 &rarr;
                </a>
            </div>

<div class="grid grid-cols-1 @if($usesMajors) md:grid-cols-2 @endif gap-8">
            {{-- ▲▲▲ JADIKAN 1 KOLOM JIKA TIDAK PAKAI JURUSAN ▲▲▲ --}}

                {{-- BAGIAN 2.A: Impor Jurusan --}}
                {{-- ▼▼▼ TAMBAHKAN KONDISI @if INI ▼▼▼ --}}
                @if($usesMajors)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold border-b pb-2 mb-4">Langkah 2.A: Impor Jurusan (Opsional)</h3>
                        <p class="text-sm text-gray-600 mb-4">Unggah file Excel berisi daftar jurusan. Langkah ini bisa dilewati jika daftar jurusan sama seperti yang sudah ada di sistem.</p>
                        
                        <div class="mb-4 text-xs text-gray-600 bg-gray-50 p-3 rounded-md border">
                            <p class="font-semibold mb-1">Header Wajib di file Excel:</p>
                            <ul class="list-disc list-inside pl-2">
                                <li><code>nama_jurusan</code> (contoh: Teknik Kendaraan Ringan)</li>
                                <li><code>singkatan</code> (contoh: TKR)</li>
                            </ul>
                        </div>
                        
                        <form action="{{ route('admin.historical-data.setup.import-majors') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="academic_year_id" value="{{ $historicalYear->id }}">
                            <div class="mb-4">
                                <label for="file_majors" class="block text-sm font-medium text-gray-700">File Excel Jurusan</label>
                                <input type="file" name="file" id="file_majors" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100" required @if(!$is_active_year) disabled @endif>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg" @if(!$is_active_year) disabled @endif>Impor Jurusan</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif
                {{-- ▲▲▲ AKHIR KONDISI @if ▲▲▲ --}}


                {{-- BAGIAN 2.B: Impor Kelas --}}
                {{-- ▼▼▼ BUAT KOLOM INI PENUH JIKA TIDAK PAKAI JURUSAN ▼▼▼ --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg @if(!$usesMajors) md:col-span-2 @endif">
                {{-- ▲▲▲ AKHIR PERUBAHAN ▲▲▲ --}}
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold border-b pb-2 mb-4">Langkah 2.B: Impor Kelas (Wajib)</h3>
                        <p class="text-sm text-gray-600 mb-4">Unggah file Excel berisi daftar kelas. Anda harus menyelesaikan langkah ini untuk bisa meregistrasikan siswa.</p>

                        {{-- Keterangan format file --}}
                        <div class="mb-4 text-xs text-gray-600 bg-gray-50 p-3 rounded-md border">
                            <p class="font-semibold mb-1">Header Wajib di file Excel:</p>
                            {{-- ▼▼▼ INSTRUKSI DINAMIS UNTUK SEMUA JENJANG ▼▼▼ --}}
                            <ul class="list-disc list-inside pl-2">
                                <li><code>nama_kelas</code> (contoh: X TKR 1, atau VII A, atau I A)</li>
                                
                                @switch($levelCode)
                                    @case('SD')
                                    @case('MI')
                                        <li><code>tingkat</code> (nilai: 1, 2, 3, 4, 5, atau 6)</li>
                                        @break
                                    @case('SMP')
                                    @case('MTS')
                                        <li><code>tingkat</code> (nilai: 7, 8, atau 9)</li>
                                        @break
                                    @default 
                                        {{-- Asumsi SMA/SMK/MA/MAK --}}
                                        <li><code>tingkat</code> (nilai: 10, 11, 12, atau 13)</li>
                                @endswitch
                                
                                @if($usesMajors)
                                <li><code>jurusan</code> (Wajib diisi jika kelas punya jurusan. Harus sama persis dengan data jurusan di sistem. Kosongkan jika kelas umum).</li>
                                @endif
                            </ul>
                            {{-- ▲▲▲ AKHIR INSTRUKSI DINAMIS ▲▲▲ --}}
                        </div>
                        
                        <form action="{{ route('admin.historical-data.setup.import-classes') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="academic_year_id" value="{{ $historicalYear->id }}">
                            <div class="mb-4">
                                <label for="file_classes" class="block text-sm font-medium text-gray-700">File Excel Kelas</label>
                                <input type="file" name="file" id="file_classes" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" required @if(!$is_active_year) disabled @endif>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg" @if(!$is_active_year) disabled @endif>Impor Kelas</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>