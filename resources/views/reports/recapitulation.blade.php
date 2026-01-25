<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Generate Laporan Keuangan
        </h2>
    </x-slot>

    <div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Pilih Kriteria Laporan</h3>

                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="GET" action="{{ route('reports.index') }}" id="filterForm">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                            @if(Auth::user()->role == 'yayasan')
                            <div>
                                <label for="school_id" class="block text-sm font-medium text-gray-700">1. Pilih Sekolah</label>
                                <select name="school_id" id="school_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm">
                                    <option value="">-- Pilih Sekolah --</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->id }}" {{ $selectedSchool && $selectedSchool->id == $school->id ? 'selected' : '' }}>
                                            {{ $school->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div>
                                <label for="class_id" class="block text-sm font-medium text-gray-700">{{ Auth::user()->role == 'yayasan' ? '2. Pilih Kelas' : 'Pilih Kelas' }}</label>
                                <select name="class_id" id="class_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm" @if(Auth::user()->role == 'yayasan' && !$selectedSchool) disabled @endif>
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ $selectedClass && $selectedClass->id == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if($selectedClass)
                {{-- ========================================================== --}}
                {{-- START PERUBAHAN: Tambahkan x-data untuk loading state      --}}
                {{-- ========================================================== --}}
                <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg" x-data="{ loading: false }" x-cloak>
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-xl font-semibold text-gray-900">
                                Preview Laporan Kelas: {{ $selectedClass->name }}
                            </h3>
                            
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('reports.recapitulation.vertical.preview', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                    Tampilan Vertikal (A4)
                                </a>

                                @php $user = auth()->user(); @endphp
                                @if($user->hasAnyRole(['bendahara_sekolah', 'staf_keuangan', 'admin_sekolah']))
                                {{-- ========================================================== --}}
                                {{-- START PERUBAHAN: Logika Tombol Loading                   --}}
                                {{-- ========================================================== --}}
                                <a href="{{ route('reports.recapitulation.pdf', request()->query()) }}" 
                                   download 
                                   @click="loading = true; setTimeout(() => { loading = false }, 10000)"
                                   :class="{ 'opacity-50 cursor-not-allowed': loading }"
                                   :disabled="loading"
                                   class="inline-flex items-center justify-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 disabled:opacity-50">
                                    
                                    {{-- Spinner SVG --}}
                                    <svg x-show="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    
                                    <span x-show="!loading">Cetak PDF (A3 Landscape)</span>
                                    <span x-show="loading">Memproses...</span>
                                </a>
                                {{-- ========================================================== --}}
                                {{-- END PERUBAHAN                                            --}}
                                {{-- ========================================================== --}}
                                @endif
                            </div>

                        </div>

                        <div class="overflow-x-auto border rounded-lg space-y-6">
                            
                            {{-- GRUP SISWA AKTIF, LULUS, KELUAR --}}
                            @include('reports._report_table', [
                                'title' => 'Siswa Aktif, Lulus & Keluar (Tunggakan TA Lalu)', 
                                'data' => $existingData, 
                                'row_highlight_class' => '',
                                'spp_headers' => $existingData['arrears_spp_headers'],
                                'other_headers' => $existingData['arrears_other_headers'],
                                'total_paid_key' => 'arrears_total_paid',
                                'total_arrears_key' => 'arrears_total_arrears'
                            ])
                            @include('reports._report_table', [
                                'title' => 'Siswa Aktif, Lulus & Keluar (Laporan TA Ini)', 
                                'data' => $existingData, 
                                'row_highlight_class' => '',
                                'spp_headers' => $existingData['main_spp_headers'],
                                'other_headers' => $existingData['main_other_headers'],
                                'total_paid_key' => 'main_total_paid',
                                'total_arrears_key' => 'main_total_arrears'
                            ])

                            {{-- GRUP SISWA PINDAHAN --}}
                            @include('reports._report_table', [
                                'title' => 'Siswa Pindahan (Tunggakan TA Lalu)', 
                                'data' => $transferData, 
                                'row_highlight_class' => 'bg-yellow-100',
                                'spp_headers' => $transferData['arrears_spp_headers'],
                                'other_headers' => $transferData['arrears_other_headers'],
                                'total_paid_key' => 'arrears_total_paid',
                                'total_arrears_key' => 'arrears_total_arrears'
                            ])
                             @include('reports._report_table', [
                                'title' => 'Siswa Pindahan (Laporan TA Ini)', 
                                'data' => $transferData, 
                                'row_highlight_class' => 'bg-yellow-100',
                                'spp_headers' => $transferData['main_spp_headers'],
                                'other_headers' => $transferData['main_other_headers'],
                                'total_paid_key' => 'main_total_paid',
                                'total_arrears_key' => 'main_total_arrears'
                            ])

                            {{-- GRUP SISWA KEMBALI --}}
                            @include('reports._report_table', [
                                'title' => 'Siswa Kembali (Tunggakan TA Lalu)', 
                                'data' => $returningData, 
                                'row_highlight_class' => 'bg-yellow-100',
                                'spp_headers' => $returningData['arrears_spp_headers'],
                                'other_headers' => $returningData['arrears_other_headers'],
                                'total_paid_key' => 'arrears_total_paid',
                                'total_arrears_key' => 'arrears_total_arrears'
                            ])
                            @include('reports._report_table', [
                                'title' => 'Siswa Kembali (Laporan TA Ini)', 
                                'data' => $returningData, 
                                'row_highlight_class' => 'bg-yellow-100',
                                'spp_headers' => $returningData['main_spp_headers'],
                                'other_headers' => $returningData['main_other_headers'],
                                'total_paid_key' => 'main_total_paid',
                                'total_arrears_key' => 'main_total_arrears'
                            ])

                            {{-- GRUP SISWA P3KE --}}
                            @include('reports._report_table', [
                                'title' => 'Siswa Titipan (P3KE) (Tunggakan TA Lalu)', 
                                'data' => $p3keData, 
                                'row_highlight_class' => '',
                                'spp_headers' => $p3keData['arrears_spp_headers'],
                                'other_headers' => $p3keData['arrears_other_headers'],
                                'total_paid_key' => 'arrears_total_paid',
                                'total_arrears_key' => 'arrears_total_arrears'
                            ])
                             @include('reports._report_table', [
                                'title' => 'Siswa Titipan (P3KE) (Laporan TA Ini)', 
                                'data' => $p3keData, 
                                'row_highlight_class' => '',
                                'spp_headers' => $p3keData['main_spp_headers'],
                                'other_headers' => $p3keData['main_other_headers'],
                                'total_paid_key' => 'main_total_paid',
                                'total_arrears_key' => 'main_total_arrears'
                            ])
                        </div>
                    </div>
                </div>
            @endif
    </div>
</x-app-layout>