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

                @if (session('error') || !empty($apiError))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                        {{ session('error') ?? $apiError }}
                    </div>
                @endif

                <form method="GET" action="{{ route('yayasan.monitoring.recap') }}" id="filterForm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">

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

                        <div>
                            <label for="class_id" class="block text-sm font-medium text-gray-700">2. Pilih Kelas</label>
                            <select name="class_id" id="class_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm" @if(!$selectedSchool) disabled @endif>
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

        {{-- STATUS KONEKSI + INFO CACHE --}}
        @if($selectedSchool && $selectedClass)
            <div class="flex items-center justify-between text-xs px-1">
                <div class="space-x-2">
                    @if($statusCode === 200)
                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 font-semibold text-green-800">
                            Status koneksi: OK (HTTP 200)
                        </span>
                        @if(!is_null($fromCache))
                            <span class="inline-flex items-center rounded-full px-3 py-1 font-semibold {{ $fromCache ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                Sumber data: {{ $fromCache ? 'CACHE (disimpan di sekolah)' : 'HITUNG ULANG TERBARU' }}
                            </span>
                        @endif
                    @elseif($statusCode)
                        <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 font-semibold text-red-800">
                            Status koneksi: Error (HTTP {{ $statusCode }})
                        </span>
                    @endif
                </div>

                <div>
                    @if($statusCode === 200)
                        <a href="{{ route('yayasan.monitoring.recap', array_merge(request()->query(), ['refresh_cache' => 1])) }}"
                           class="inline-flex items-center gap-1 rounded-md border border-indigo-600 px-3 py-1.5 text-xs font-semibold text-indigo-700 bg-white hover:bg-indigo-50">
                            🔄 Segarkan Data (Clear Cache)
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @if($reportData && $selectedClass)
            @php
                $existingData = $reportData['existingData'] ?? null;
                $transferData = $reportData['transferData'] ?? null;
                $returningData = $reportData['returningData'] ?? null;
                $p3keData = $reportData['p3keData'] ?? null;
            @endphp
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg" x-data="{ loading: false }" x-cloak>
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">
                            Preview Laporan Kelas: {{ $selectedClass->name }}
                        </h3>

                        <div class="inline-flex rounded-md shadow-sm">
                            <span class="inline-flex items-center px-4 py-2 border border-indigo-600 bg-indigo-600 text-sm font-medium text-white rounded-l-md">
                                Tampilan Lebar (A3)
                            </span>
                            <a href="{{ route('yayasan.monitoring.recap-vertical', request()->query()) }}" class="inline-flex items-center px-4 py-2 -ml-px border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-r-md">
                                Tampilan Vertikal (A4)
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto border rounded-lg space-y-6">

                        @if($existingData)
                        @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Aktif, Lulus & Keluar (Tunggakan TA Lalu)', 
                            'data' => $existingData, 
                            'row_highlight_class' => '',
                            'spp_headers' => collect($existingData['arrears_spp_headers']),
                            'other_headers' => collect($existingData['arrears_other_headers']),
                            'total_paid_key' => 'arrears_total_paid',
                            'total_arrears_key' => 'arrears_total_arrears'
                        ])
                        @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Aktif, Lulus & Keluar (Laporan TA Ini)', 
                            'data' => $existingData, 
                            'row_highlight_class' => '',
                            'spp_headers' => collect($existingData['main_spp_headers']),
                            'other_headers' => collect($existingData['main_other_headers']),
                            'total_paid_key' => 'main_total_paid',
                            'total_arrears_key' => 'main_total_arrears'
                        ])
                        @endif

                        @if($transferData)
                        @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Pindahan (Tunggakan TA Lalu)', 
                            'data' => $transferData, 
                            'row_highlight_class' => 'bg-yellow-100',
                            'spp_headers' => collect($transferData['arrears_spp_headers']),
                            'other_headers' => collect($transferData['arrears_other_headers']),
                            'total_paid_key' => 'arrears_total_paid',
                            'total_arrears_key' => 'arrears_total_arrears'
                        ])
                         @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Pindahan (Laporan TA Ini)', 
                            'data' => $transferData, 
                            'row_highlight_class' => 'bg-yellow-100',
                            'spp_headers' => collect($transferData['main_spp_headers']),
                            'other_headers' => collect($transferData['main_other_headers']),
                            'total_paid_key' => 'main_total_paid',
                            'total_arrears_key' => 'main_total_arrears'
                        ])
                        @endif

                        @if($returningData)
                        @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Kembali (Tunggakan TA Lalu)', 
                            'data' => $returningData, 
                            'row_highlight_class' => 'bg-yellow-100',
                            'spp_headers' => collect($returningData['arrears_spp_headers']),
                            'other_headers' => collect($returningData['arrears_other_headers']),
                            'total_paid_key' => 'arrears_total_paid',
                            'total_arrears_key' => 'arrears_total_arrears'
                        ])
                        @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Kembali (Laporan TA Ini)', 
                            'data' => $returningData, 
                            'row_highlight_class' => 'bg-yellow-100',
                            'spp_headers' => collect($returningData['main_spp_headers']),
                            'other_headers' => collect($returningData['main_other_headers']),
                            'total_paid_key' => 'main_total_paid',
                            'total_arrears_key' => 'main_total_arrears'
                        ])
                        @endif

                        @if($p3keData)
                        @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Titipan (P3KE) (Tunggakan TA Lalu)', 
                            'data' => $p3keData, 
                            'row_highlight_class' => '',
                            'spp_headers' => collect($p3keData['arrears_spp_headers']),
                            'other_headers' => collect($p3keData['arrears_other_headers']),
                            'total_paid_key' => 'arrears_total_paid',
                            'total_arrears_key' => 'arrears_total_arrears'
                        ])
                         @include('yayasan.monitoring.partials._report_table', [
                            'title' => 'Siswa Titipan (P3KE) (Laporan TA Ini)', 
                            'data' => $p3keData, 
                            'row_highlight_class' => '',
                            'spp_headers' => collect($p3keData['main_spp_headers']),
                            'other_headers' => collect($p3keData['main_other_headers']),
                            'total_paid_key' => 'main_total_paid',
                            'total_arrears_key' => 'main_total_arrears'
                        ])
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
